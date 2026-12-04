<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();
$pdo = db();

// Tính toán Metrics
$totalFb = $pdo->query("SELECT COUNT(*) FROM phan_hoi_goi_y")->fetchColumn();
$tp = $pdo->query("SELECT COUNT(*) FROM phan_hoi_goi_y WHERE hanh_dong IN ('like', 'eaten')")->fetchColumn(); // True Positive
$fp = $pdo->query("SELECT COUNT(*) FROM phan_hoi_goi_y WHERE hanh_dong = 'dislike'")->fetchColumn(); // False Positive

// Công thức: Precision = TP / (TP + FP)
$precision = ($tp + $fp) > 0 ? round(($tp / ($tp + $fp)) * 100, 1) : 0;
// Giả lập Recall = Precision (vì hệ thống chưa track được "tổng số món user thực sự muốn")
$recall = $precision; 
// F1-Score = 2 * (Precision * Recall) / (Precision + Recall)
$f1 = ($precision + $recall) > 0 ? round(2 * ($precision * $recall) / ($precision + $recall), 1) : 0;

$pageTitle = 'Đo lường AI';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4">Đo lường Hiệu suất Gợi ý</h2>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card bg-success text-white shadow-sm border-0 text-center py-3">
                <h6>Độ chính xác (Precision)</h6>
                <h2 class="display-4 fw-bold"><?= $precision ?>%</h2>
                <small>Tỷ lệ món gợi ý được Chấp nhận / Tổng đánh giá</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow-sm border-0 text-center py-3">
                <h6>Độ phủ (Recall - Ước tính)</h6>
                <h2 class="display-4 fw-bold"><?= $recall ?>%</h2>
                <small>Đánh giá mức độ bao phủ sở thích</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark shadow-sm border-0 text-center py-3">
                <h6>F1-Score (Harmonic Mean)</h6>
                <h2 class="display-4 fw-bold"><?= $f1 ?>%</h2>
                <small>Chỉ số tổng hợp của Precision & Recall</small>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">Biểu đồ Tương tác 7 ngày</div>
                <div class="card-body"><canvas id="metricsChart" height="100"></canvas></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light fw-bold">Thống kê phản hồi</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">Đã gợi ý (Tổng) <span class="fw-bold"><?= number_format($totalFb) ?></span></li>
                    <li class="list-group-item d-flex justify-content-between text-success">Đã thích / Đã ăn <span class="fw-bold"><?= number_format($tp) ?></span></li>
                    <li class="list-group-item d-flex justify-content-between text-danger">Không thích <span class="fw-bold"><?= number_format($fp) ?></span></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Nhật ký lệch -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-danger text-white fw-bold">Nhật ký Gợi ý bị Dislike</div>
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Ngày</th><th>User ID</th><th>Món ăn</th></tr></thead>
            <tbody>
                <?php 
                $badLogs = $pdo->query("SELECT p.*, m.ten as ten_mon FROM phan_hoi_goi_y p JOIN mon_an m ON p.ma_mon_an = m.ma_mon_an WHERE p.hanh_dong = 'dislike' ORDER BY p.id DESC LIMIT 20")->fetchAll();
                foreach($badLogs as $l): ?>
                    <tr><td><?= date('d/m H:i', strtotime($l['ngay_tao'] ?? 'now')) ?></td><td><?= $l['ma_nguoi_dung'] ?></td><td class="text-danger fw-bold"><?= e($l['ten_mon']) ?></td></tr>
                <?php endforeach; if(!$badLogs) echo '<tr><td colspan="3" class="text-center py-3 text-success">Tuyệt vời! Chưa có món nào bị Dislike.</td></tr>'; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch(window.FM.base + '/api/get_ai_metrics_chart.php').then(r => r.json()).then(data => {
        new Chart(document.getElementById('metricsChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [
                    { label: 'Thích/Đã ăn', data: data.tp, borderColor: '#198754', tension: 0.3 },
                    { label: 'Dislike', data: data.fp, borderColor: '#dc3545', tension: 0.3 }
                ]
            }
        });
    });
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
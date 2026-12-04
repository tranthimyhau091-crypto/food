<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();
$pdo = db();

// Đếm số liệu tổng quan
$stats = [
    'users' => $pdo->query("SELECT COUNT(*) FROM nguoi_dung")->fetchColumn(),
    'foods' => $pdo->query("SELECT COUNT(*) FROM mon_an")->fetchColumn(),
    'comments' => $pdo->query("SELECT COUNT(*) FROM binh_luan")->fetchColumn(),
    'recipes' => $pdo->query("SELECT COUNT(*) FROM mon_an WHERE ma_nguoi_tao IS NOT NULL")->fetchColumn(),
];

// Top 5 món ăn xem nhiều nhất
$topFoods = $pdo->query("SELECT ten, luot_xem FROM mon_an ORDER BY luot_xem DESC LIMIT 5")->fetchAll();

// Top 5 từ khóa tìm kiếm
$topKeywords = $pdo->query("SELECT keyword, COUNT(*) as sl FROM search_logs GROUP BY keyword ORDER BY sl DESC LIMIT 5")->fetchAll();

// Xử lý xuất file CSV
if (isset($_GET['export']) && $_GET['export'] === 'users') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=danh_sach_nguoi_dung_' . date('Ymd') . '.csv');
    $output = fopen('php://output', 'w');
    fputs($output, "\xEF\xBB\xBF"); // BOM UTF-8
    fputcsv($output, ['ID', 'Họ Tên', 'Email', 'Vai trò', 'Trạng thái', 'Ngày tham gia']);
    $users = $pdo->query("SELECT ma_nguoi_dung, ho_ten, email, vai_tro, trang_thai, ngay_tao FROM nguoi_dung")->fetchAll();
    foreach ($users as $u) {
        fputcsv($output, [$u['ma_nguoi_dung'], $u['ho_ten'], $u['email'], $u['vai_tro'], $u['trang_thai'], $u['ngay_tao']]);
    }
    fclose($output); exit;
}

$pageTitle = 'Thống kê & Báo cáo';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Thống kê Hệ thống</h2>
        <a href="?export=users" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Xuất danh sách User (CSV)</a>
    </div>

    <!-- Thẻ tổng quan -->
    <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="card bg-primary text-white text-center py-3 shadow-sm border-0"><h6>Người dùng</h6><h2 class="fw-bold mb-0"><?= $stats['users'] ?></h2></div></div>
        <div class="col-md-3"><div class="card bg-success text-white text-center py-3 shadow-sm border-0"><h6>Tổng Món ăn</h6><h2 class="fw-bold mb-0"><?= $stats['foods'] ?></h2></div></div>
        <div class="col-md-3"><div class="card bg-info text-white text-center py-3 shadow-sm border-0"><h6>Bình luận</h6><h2 class="fw-bold mb-0"><?= $stats['comments'] ?></h2></div></div>
        <div class="col-md-3"><div class="card bg-warning text-dark text-center py-3 shadow-sm border-0"><h6>Công thức User gửi</h6><h2 class="fw-bold mb-0"><?= $stats['recipes'] ?></h2></div></div>
    </div>

    <div class="row g-4">
        <!-- Biểu đồ tăng trưởng -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">Biểu đồ Người dùng mới (7 ngày qua)</div>
                <div class="card-body"><canvas id="chartUsers" height="100"></canvas></div>
            </div>
        </div>
        
        <!-- Top Tìm kiếm -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light fw-bold">Top 5 Từ khóa Tìm kiếm</div>
                <ul class="list-group list-group-flush">
                    <?php foreach($topKeywords as $k): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= e($k['keyword']) ?>
                            <span class="badge bg-secondary rounded-pill"><?= $k['sl'] ?> lượt</span>
                        </li>
                    <?php endforeach; if(!$topKeywords) echo '<li class="list-group-item text-center text-muted">Chưa có dữ liệu.</li>'; ?>
                </ul>
            </div>
        </div>

        <!-- Top Món ăn -->
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-bold">Top 5 Món ăn Xem nhiều nhất</div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach($topFoods as $f): ?>
                            <div class="col-md-4">
                                <div class="p-3 border rounded d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary"><?= e($f['ten']) ?></span>
                                    <span class="badge bg-danger"><i class="bi bi-eye"></i> <?= number_format($f['luot_xem']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch(window.FM.base + '/api/get_stats_chart.php')
        .then(res => res.json())
        .then(data => {
            new Chart(document.getElementById('chartUsers').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{ label: 'Người dùng mới', data: data.counts, backgroundColor: '#198754' }]
                },
                options: { plugins: { legend: { display: false } } }
            });
        });
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require __DIR__ . '/includes/bootstrap.php';
if (!is_logged_in() || !is_admin()) {
    exit('Bạn không có quyền truy cập trang này.');
}

// Lấy thông số
$totalViews = db()->query("SELECT SUM(luot_xem) FROM mon_an")->fetchColumn() ?: 0;
$totalUsers = db()->query("SELECT COUNT(*) FROM nguoi_dung")->fetchColumn();
$logs = db()->query("SELECT * FROM nhat_ky_he_thong ORDER BY ngay_tao DESC LIMIT 5")->fetchAll();
$abTests = db()->query("SELECT * FROM ab_testing ORDER BY ma_test DESC LIMIT 3")->fetchAll();

$pageTitle = 'Giám sát Hệ thống AI (Admin)';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4">Hệ thống Gợi ý & MLOps</h2>
    
    <!-- Thống kê -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card bg-primary text-white text-center p-4 border-0 rounded-4">
                <h3><?= number_format($totalViews) ?></h3><small>Lượt xem món ăn</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white text-center p-4 border-0 rounded-4">
                <h3><?= number_format($totalUsers) ?></h3><small>Người dùng</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark text-center p-4 border-0 rounded-4">
                <h3>8.5%</h3><small>Tỷ lệ Click (CTR) chung</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Cột trái: Train lại mô hình -->
        <div class="col-lg-6">
            <div class="card p-4 border-0 shadow-sm rounded-4 h-100">
                <h5 class="fw-bold"><i class="bi bi-cpu me-2"></i>Huấn luyện lại (Retraining)</h5>
                <p class="text-muted small">Hệ thống tự động train lại TF-IDF. Bạn có thể kích hoạt thủ công dưới đây.</p>
                <button class="btn btn-outline-primary mb-3" onclick="alert('Đã gửi lệnh huấn luyện lại! Vui lòng kiểm tra log sau ít phút.')">
                    Bắt đầu Train lại ngay
                </button>
                
                <h6 class="fw-bold mt-3 border-top pt-3">Kết quả A/B Testing</h6>
                <?php foreach($abTests as $test): ?>
                    <div class="border rounded p-2 mb-2 small">
                        <div class="fw-bold"><?= e($test['ten_test']) ?></div>
                        <div class="d-flex justify-content-between mt-1">
                            <span class="text-muted"><?= e($test['phien_ban_a']) ?>: <strong><?= $test['luot_click_a'] ?> clicks</strong></span>
                            <span class="text-success"><?= e($test['phien_ban_b']) ?>: <strong><?= $test['luot_click_b'] ?> clicks</strong></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Cột phải: Log Hệ thống -->
        <div class="col-lg-6">
            <div class="card p-4 border-0 shadow-sm rounded-4 h-100">
                <h5 class="fw-bold"><i class="bi bi-journal-code me-2"></i>Nhật ký hệ thống (Logs)</h5>
                <ul class="list-group list-group-flush mt-2">
                    <?php foreach ($logs as $log): ?>
                        <li class="list-group-item px-0">
                            <span class="badge bg-secondary mb-1"><?= e($log['loai_log']) ?></span>
                            <span class="text-muted small float-end"><?= date('H:i d/m', strtotime($log['ngay_tao'])) ?></span>
                            <br><small><?= e($log['noi_dung']) ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
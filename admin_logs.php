<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();
$pdo = db();

// Lấy danh sách logs
$logs = $pdo->query("
    SELECT l.*, n.ho_ten, n.email 
    FROM admin_logs l 
    LEFT JOIN nguoi_dung n ON l.ma_admin = n.ma_nguoi_dung 
    ORDER BY l.ngay_tao DESC LIMIT 100
")->fetchAll();

$pageTitle = 'Nhật ký Hoạt động';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Nhật ký Hoạt động Admin</h2>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Thời gian</th>
                        <th>Quản trị viên</th>
                        <th>Hành động</th>
                        <th>Đối tượng</th>
                        <th>Mã ĐT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($logs as $l): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i:s', strtotime($l['ngay_tao'] ?? 'now')) ?></td>
                            <td>
                                <span class="fw-bold"><?= e($l['ho_ten'] ?? 'System') ?></span><br>
                                <small class="text-muted"><?= e($l['email'] ?? '') ?></small>
                            </td>
                            <td class="text-primary fw-bold"><?= e($l['hanh_dong']) ?></td>
                            <td><span class="badge bg-secondary"><?= e($l['doi_tuong']) ?></span></td>
                            <td><?= e($l['ma_doi_tuong'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; if(!$logs) echo '<tr><td colspan="5" class="text-center py-4">Chưa có lịch sử hoạt động.</td></tr>'; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
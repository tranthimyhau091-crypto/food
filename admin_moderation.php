<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();
$pdo = db();
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $action = $_POST['action'] ?? '';
    
    // 1. Duyệt / Từ chối công thức
    if ($action === 'mod_recipe') {
        $foodId = (int)$_POST['food_id'];
        $status = $_POST['status'] === 'approve' ? 'da_duyet' : 'tu_choi';
        $lyDo = trim($_POST['ly_do'] ?? '');
        
        $pdo->prepare("UPDATE mon_an SET trang_thai = ?, ly_do_tu_choi = ? WHERE ma_mon_an = ?")
            ->execute([$status, $lyDo, $foodId]);
        
        $stmt = $pdo->prepare("SELECT ma_nguoi_tao, ten FROM mon_an WHERE ma_mon_an = ?");
        $stmt->execute([$foodId]);
        $food = $stmt->fetch();
        
        if ($food && $food['ma_nguoi_tao']) {
            if ($status === 'da_duyet') {
                send_notification($food['ma_nguoi_tao'], "Công thức đã được duyệt", "Món '{$food['ten']}' của bạn đã được đăng tải.", url("food_detail.php?id=$foodId"));
            } else {
                send_notification($food['ma_nguoi_tao'], "Công thức bị từ chối", "Món '{$food['ten']}' bị từ chối. Lý do: $lyDo");
            }
        }
        $success = "Đã xử lý duyệt công thức!";
    }
    
    // 2. Xử lý báo cáo vi phạm (ẩn nội dung bị báo cáo)
    if ($action === 'handle_report') {
        $reportId = (int)$_POST['report_id'];
        $status = $_POST['status'] === 'approve' ? 'da_xu_ly' : 'bo_qua';
        
        $stmt = $pdo->prepare("SELECT loai_doi_tuong, ma_doi_tuong FROM bao_cao_vi_pham WHERE ma_bao_cao = ?");
        $stmt->execute([$reportId]);
        $report = $stmt->fetch();
        
        if ($status === 'da_xu_ly' && $report) {
            if ($report['loai_doi_tuong'] === 'bai_viet') {
                $pdo->prepare("UPDATE bai_viet SET trang_thai = 'an' WHERE ma_bai_viet = ?")->execute([$report['ma_doi_tuong']]);
            } elseif ($report['loai_doi_tuong'] === 'binh_luan') {
                $pdo->prepare("UPDATE binh_luan SET noi_dung = '[Bình luận đã bị ẩn do vi phạm]' WHERE ma_binh_luan = ?")->execute([$report['ma_doi_tuong']]);
            }
        }
        $pdo->prepare("UPDATE bao_cao_vi_pham SET trang_thai = ? WHERE ma_bao_cao = ?")->execute([$status, $reportId]);
        $success = "Đã xử lý báo cáo!";
    }

    // 3. Ẩn đánh giá rác
    if ($action === 'hide_review') {
        $reviewId = (int)$_POST['review_id'];
        $pdo->prepare("UPDATE danh_gia SET noi_dung = '[Bình luận đã bị ẩn do vi phạm]', so_sao = 1 WHERE ma_danh_gia = ?")->execute([$reviewId]);
        $success = "Đã ẩn đánh giá!";
    }
}

$pendingRecipes = $pdo->query("SELECT m.*, n.ho_ten FROM mon_an m JOIN nguoi_dung n ON m.ma_nguoi_tao = n.ma_nguoi_dung WHERE m.trang_thai = 'cho_duyet' ORDER BY m.ma_mon_an DESC")->fetchAll();
$reports = $pdo->query("SELECT b.*, n.ho_ten FROM bao_cao_vi_pham b JOIN nguoi_dung n ON b.ma_nguoi_dung = n.ma_nguoi_dung WHERE b.trang_thai = 'cho_xu_ly' ORDER BY b.ma_bao_cao DESC")->fetchAll();
$badReviews = $pdo->query("SELECT d.*, n.ho_ten, m.ten as ten_mon FROM danh_gia d JOIN nguoi_dung n ON d.ma_nguoi_dung = n.ma_nguoi_dung JOIN mon_an m ON d.ma_mon_an = m.ma_mon_an WHERE d.so_sao <= 2 AND d.noi_dung != '[Bình luận đã bị ẩn do vi phạm]' ORDER BY d.ma_danh_gia DESC LIMIT 20")->fetchAll();

$pageTitle = 'Trung tâm Kiểm duyệt';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4">Trung tâm Kiểm duyệt</h2>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-recipes">Duyệt Công thức (<?= count($pendingRecipes) ?>)</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-reports">Báo cáo vi phạm (<?= count($reports) ?>)</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-reviews">Đánh giá rác</button></li>
    </ul>

    <div class="tab-content">
        <!-- TAB 1 -->
        <div class="tab-pane fade show active" id="tab-recipes">
            <?php foreach($pendingRecipes as $r): ?>
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="fw-bold"><?= e($r['ten']) ?></h5>
                        <p class="text-muted small">Người gửi: <?= e($r['ho_ten']) ?></p>
                        <p><?= nl2br(e($r['mo_ta'])) ?></p>
                        <form method="POST" class="d-flex gap-2">
                            <?= csrf_field() ?><input type="hidden" name="action" value="mod_recipe">
                            <input type="hidden" name="food_id" value="<?= $r['ma_mon_an'] ?>">
                            <button type="submit" name="status" value="approve" class="btn btn-success btn-sm">Duyệt</button>
                            <input type="text" name="ly_do" class="form-control form-control-sm w-50" placeholder="Lý do từ chối...">
                            <button type="submit" name="status" value="reject" class="btn btn-danger btn-sm">Từ chối</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; if(!$pendingRecipes) echo '<p>Không có công thức nào chờ duyệt.</p>'; ?>
        </div>

        <!-- TAB 2 -->
        <div class="tab-pane fade" id="tab-reports">
            <?php foreach($reports as $rp): ?>
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="fw-bold text-danger">Báo cáo ID: <?= $rp['ma_bao_cao'] ?></h6>
                        <p>Đối tượng: <strong><?= e($rp['loai_doi_tuong']) ?></strong> (Mã: <?= $rp['ma_doi_tuong'] ?>)</p>
                        <p>Lý do: <?= e($rp['ly_do']) ?></p>
                        <p class="small text-muted">Người báo cáo: <?= e($rp['ho_ten']) ?></p>
                        <form method="POST" class="d-flex gap-2">
                            <?= csrf_field() ?><input type="hidden" name="action" value="handle_report">
                            <input type="hidden" name="report_id" value="<?= $rp['ma_bao_cao'] ?>">
                            <button type="submit" name="status" value="approve" class="btn btn-danger btn-sm">Ẩn nội dung vi phạm</button>
                            <button type="submit" name="status" value="reject" class="btn btn-secondary btn-sm">Bỏ qua</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; if(!$reports) echo '<p>Không có báo cáo nào.</p>'; ?>
        </div>

        <!-- TAB 3 -->
        <div class="tab-pane fade" id="tab-reviews">
            <?php foreach($badReviews as $rv): ?>
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <p><strong><?= e($rv['ho_ten']) ?></strong> đánh giá <strong><?= e($rv['ten_mon']) ?></strong> (<?= $rv['so_sao'] ?> sao)</p>
                        <p class="fst-italic">"<?= e($rv['noi_dung']) ?>"</p>
                        <form method="POST">
                            <?= csrf_field() ?><input type="hidden" name="action" value="hide_review">
                            <input type="hidden" name="review_id" value="<?= $rv['ma_danh_gia'] ?>">
                            <button class="btn btn-warning btn-sm">Ẩn bình luận (Spam/Toxic)</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; if(!$badReviews) echo '<p>Không có đánh giá rác.</p>'; ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require __DIR__ . '/includes/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);

// SỬA: Lấy bài đã hiển thị, kiểm tra quyền riêng tư
$stmt = db()->prepare("SELECT * FROM bai_viet WHERE ma_bai_viet = ? AND trang_thai = 'hien'");
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) exit('Không tìm thấy bài viết.');

// SỬA: Nếu là bài riêng tư, chỉ chủ bài viết hoặc admin mới xem được
if (($article['quyen_hien_thi'] ?? 'cong_khai') === 'rieng_tu') {
    $uid = is_logged_in() ? current_user_id() : 0;
    $isOwner = $uid && (int)$article['ma_nguoi_dung'] === (int)$uid;
    $isAdmin = ($_SESSION['role'] ?? '') === 'admin';
    if (!$isOwner && !$isAdmin) {
        http_response_code(404);
        exit('Bài viết không tồn tại hoặc bạn không có quyền xem.');
    }
}

// Tăng lượt xem SAU khi đã xác nhận được quyền xem
db()->prepare("UPDATE bai_viet SET luot_xem = luot_xem + 1 WHERE ma_bai_viet = ?")->execute([$id]);
$article['luot_xem'] = (int)$article['luot_xem'] + 1;

// Bình luận
$stmt = db()->prepare("
    SELECT bl.*, nd.ho_ten
    FROM binh_luan bl
    JOIN nguoi_dung nd ON bl.ma_nguoi_dung = nd.ma_nguoi_dung
    WHERE bl.loai_doi_tuong = 'bai_viet' AND bl.ma_bai_dang = ?
    ORDER BY bl.ngay_tao ASC
");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();

$pageTitle = $article['tieu_de'] ?: 'Bài viết';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="fw-bold mb-3"><?= e($article['tieu_de'] ?: 'Bài viết cộng đồng') ?></h1>
            <p class="text-muted mb-4">
                <i class="bi bi-tag-fill"></i> <?= e($article['chu_de'] ?: 'Chung') ?> ·
                <i class="bi bi-eye-fill"></i> <?= (int)$article['luot_xem'] ?> lượt xem
                <?php if (($article['quyen_hien_thi'] ?? '') === 'rieng_tu'): ?>
                    <span class="badge bg-warning text-dark ms-2"><i class="bi bi-lock"></i> Riêng tư</span>
                <?php endif; ?>
            </p>
            <?php if (!empty($article['hinh_anh'])): ?>
                <!-- SỬA: dùng hinh_anh -->
                <img src="<?= e(food_image($article['hinh_anh'], (int)$article['ma_bai_viet'])) ?>"
                     class="img-fluid rounded mb-4 w-100" style="max-height: 500px; object-fit: cover;">
            <?php endif; ?>

            <div class="fs-5" style="line-height: 1.8;">
                <?= nl2br(e($article['noi_dung'] ?? '')) ?>
            </div>

            <hr class="my-5">
            <h4 class="mb-4">Bình luận (<?= count($comments) ?>)</h4>

            <?php if (is_logged_in()): ?>
                <form id="comment-form" class="mb-4">
                    <input type="hidden" id="article-id" value="<?= $id ?>">
                    <textarea id="comment-text" class="form-control mb-2" rows="3" placeholder="Chia sẻ cảm nghĩ của bạn..." required></textarea>
                    <button type="submit" class="btn btn-primary">Gửi bình luận</button>
                </form>
            <?php else: ?>
                <div class="alert alert-warning">
                    Vui lòng <a href="<?= url('login.php') ?>" class="fw-bold">đăng nhập</a> để bình luận.
                </div>
            <?php endif; ?>

            <div id="comments-list">
                <?php foreach ($comments as $c): ?>
                    <div class="d-flex mb-3 p-3 bg-light rounded">
                        <div class="me-3"><i class="bi bi-person-circle fs-2 text-secondary"></i></div>
                        <div>
                            <strong><?= e($c['ho_ten']) ?></strong>
                            <small class="text-muted ms-2"><?= date('d/m/Y H:i', strtotime($c['ngay_tao'])) ?></small>
                            <p class="mb-0 mt-1"><?= nl2br(e($c['noi_dung'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('comment-form')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const text = document.getElementById('comment-text').value.trim();
    const id   = document.getElementById('article-id').value;
    if (!text) return alert('Vui lòng nhập nội dung bình luận.');
    const btn  = this.querySelector('button');
    const originalText = btn.innerText;
    btn.disabled = true;
    btn.innerText = 'Đang gửi...';

    try {
        const res = await fetch(window.FM.base + '/api/post_comment.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify({ ma_bai_viet: id, noi_dung: text })
        });
        const data = await res.json();
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Không thể gửi bình luận.');
        }
    } catch (error) {
        console.error('Lỗi:', error);
        alert('Không kết nối được với máy chủ.');
    } finally {
        btn.disabled = false;
        btn.innerText = originalText;
    }
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
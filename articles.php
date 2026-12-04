<?php
require __DIR__ . '/includes/bootstrap.php';

$search = trim($_GET['q'] ?? '');
// SỬA: Luôn lọc bài đã hiển thị, chỉ tìm trong tiêu đề/tóm tắt
$where  = "trang_thai = 'hien'";
$params = [];
if ($search) {
    $where .= " AND (tieu_de LIKE ? OR tom_tat LIKE ?)";
    $params = ["%$search%", "%$search%"];
}

$stmt = db()->prepare("SELECT * FROM bai_viet WHERE $where ORDER BY ngay_tao DESC");
$stmt->execute($params);
$articles = $stmt->fetchAll();

$pageTitle = 'Bài viết & Mẹo ẩm thực - FoodMatch';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="section-title mb-0">Cẩm nang ẩm thực</h2>
        </div>
        <div class="col-md-6">
            <form method="GET" class="d-flex">
                <input type="text" name="q" class="form-control me-2" placeholder="Tìm bài viết, chủ đề..." value="<?= e($search) ?>">
                <button class="btn btn-primary">Tìm</button>
            </form>
        </div>
    </div>

    <?php if (!$articles): ?>
        <div class="alert alert-info text-center">Chưa có bài viết nào.</div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($articles as $a): ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
                    <!-- SỬA: dùng hinh_anh thay vì anh_dai_dien -->
                    <img src="<?= e(food_image($a['hinh_anh'] ?? null, (int)($a['ma_bai_viet'] ?? 0))) ?>"
                         class="card-img-top" style="height:200px; object-fit:cover;"
                         onerror="this.src='assets/images/default.jpg'">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2"><?= e($a['chu_de'] ?: 'Chung') ?></span>
                        <h5 class="card-title fw-bold"><?= e($a['tieu_de'] ?: 'Bài viết cộng đồng') ?></h5>
                        <p class="card-text text-muted small"><?= e($a['tom_tat'] ?? '') ?></p>
                        <a href="article_detail.php?id=<?= (int)$a['ma_bai_viet'] ?>" class="btn btn-outline-success w-100 mt-3">Đọc tiếp</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
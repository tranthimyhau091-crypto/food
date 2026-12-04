<?php
require __DIR__ . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);

try {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM mon_an WHERE ma_mon_an = ?');
    $stmt->execute([$id]);
    $selected = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$selected) exit('Không tìm thấy món ăn.');

    $stmt = $pdo->prepare('
        SELECT * FROM mon_an
        WHERE ma_loai_mon = ? AND ma_mon_an != ? AND trang_thai = "da_duyet"
        ORDER BY RAND() LIMIT 5
    ');
    $stmt->execute([$selected['ma_loai_mon'], $id]);
    $recommended = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $error) {
    error_log('Lỗi recommendations: ' . $error->getMessage());
    exit('Không thể tải gợi ý.');
}

$pageTitle = 'Món ăn được AI gợi ý - FoodMatch';
$active    = 'foods';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <span class="foods-label">GỢI Ý BẰNG AI</span>
    <h2 class="section-title">Món ăn được AI gợi ý</h2>
    <div class="alert alert-info mt-3">
        Món ăn bạn đã chọn: <strong><?= e($selected['ten']) ?></strong>
    </div>
    <h4 class="mb-4">Các món ăn phù hợp</h4>
    <div class="row g-4">
        <?php foreach ($recommended as $food): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <!-- SỬA: dùng helper food_image() thay vì build path thủ công -->
                    <img src="<?= e(food_image($food['anh_dai_dien'] ?? null, (int)$food['ma_mon_an'])) ?>"
                         class="card-img-top" style="height: 200px; object-fit: cover;"
                         onerror="this.src='assets/images/default.jpg'">
                    <div class="card-body">
                        <h5 class="card-title"><?= e($food['ten']) ?></h5>
                        <a href="food_detail.php?id=<?= (int)$food['ma_mon_an'] ?>" class="btn btn-sm btn-primary w-100">Xem chi tiết</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (!$recommended): ?>
            <div class="col-12"><div class="alert alert-warning">Chưa tìm được món ăn phù hợp.</div></div>
        <?php endif; ?>
    </div>
    <a href="<?= e(url('food_detail.php?id=' . $id)) ?>" class="btn btn-secondary mt-4">Quay lại món ăn</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
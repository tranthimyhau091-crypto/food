<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

try {
    $foods = db()->query(
        "SELECT * FROM mon_an WHERE trang_thai = 'da_duyet' ORDER BY ma_mon_an DESC LIMIT 8"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $error) {
    error_log('Lỗi tải trang chủ: ' . $error->getMessage());
    http_response_code(500);
    exit('Không thể tải danh sách món ăn. Lỗi chi tiết: ' . $error->getMessage());
}

$pageTitle = 'FoodMatch - Khám phá món ngon của bạn';
$active    = 'home';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="foods-label"><i class="bi bi-stars me-2"></i>KHÁM PHÁ HƯƠNG VỊ CỦA BẠN</span>
                <h1 class="mt-3">Tìm món ngon.<br><span style="color: #bd8052;">Đúng gu của bạn.</span></h1>
                <p class="mt-4 mb-4">Khám phá thế giới ẩm thực và tìm những món ăn phù hợp với sở thích của bạn.</p>
                <form action="<?= e(url('foods.php')) ?>" method="GET" class="search-box">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control border-0" placeholder="Bạn muốn ăn món gì hôm nay?">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">Khám phá ngay <i class="bi bi-arrow-right ms-1"></i></button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="hero-visual">
                    <div class="hero-visual-inner">
                        <div class="hero-food-icon"><i class="bi bi-egg-fried"></i></div>
                        <span class="hero-small-label">YOUR FOOD JOURNEY</span>
                        <h3>Ăn ngon hơn mỗi ngày</h3>
                        <p>Khám phá món ăn mới phù hợp với khẩu vị của bạn.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="food-section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="foods-label">GỢI Ý DÀNH CHO BẠN</span>
                <h2 class="section-title">Khám phá món ăn</h2>
            </div>
            <a href="<?= e(url('foods.php')) ?>" class="btn btn-outline-success mt-3">Tất cả món ăn <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($foods as $food): ?>
                <?php
                $foodId = (int) ($food['ma_mon_an'] ?? $food['id'] ?? 0);
                $anh    = food_image($food['anh_dai_dien'] ?? null, $foodId);
                ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 shadow-sm" style="border-radius: 10px; overflow: hidden;">
                        <img src="<?= e($anh) ?>" class="card-img-top" alt="<?= e($food['ten'] ?? 'Món ăn') ?>" style="height: 180px; object-fit: cover;" loading="lazy">
                        <div class="card-body">
                            <h5 class="card-title" style="font-size:1.1rem;"><?= e($food['ten'] ?? '') ?></h5>
                            <a href="<?= e(url('food_detail.php?id=' . $foodId)) ?>" class="btn btn-sm btn-outline-primary mt-2 w-100">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
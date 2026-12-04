<?php
require __DIR__ . '/includes/bootstrap.php';

// Lấy danh mục để hiển thị bộ lọc
$vungMien = db()->query("SELECT ma_vung_mien, ten FROM vung_mien WHERE trang_thai = 'hien'")->fetchAll();
$loaiMon  = db()->query("SELECT ma_loai_mon, ten FROM loai_mon WHERE trang_thai = 'hien'")->fetchAll();

$pageTitle = 'Danh sách món ăn - FoodMatch';
$active    = 'foods';
$extraScripts = ['foods.js']; // Gọi file JS ở trên
require __DIR__ . '/includes/header.php';
?>

<section class="foods-hero pb-4">
    <div class="container">
        <div class="foods-label"><i class="bi bi-stars"></i> KHÁM PHÁ THẾ GIỚI ẨM THỰC</div>
        <h1>Tìm món ngon, <span style="color:#bd8052;">đúng khẩu vị</span> của bạn.</h1>
    </div>
</section>

<main class="container py-4">
    <div class="row g-4">
        <!-- CỘT TRÁI: BỘ LỌC -->
        <div class="col-lg-3">
            <div class="filter-card sticky-top" style="top: 100px; z-index: 10;">
                <h5 class="mb-3">Bộ lọc</h5>

                <div class="mb-3">
                    <label class="form-label">Vùng miền</label>
                    <select id="filter-vung-mien" class="form-select">
                        <option value="0">Tất cả</option>
                        <?php foreach ($vungMien as $vm): ?>
                            <option value="<?= (int) $vm['ma_vung_mien'] ?>"><?= e($vm['ten']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Loại món</label>
                    <select id="filter-loai-mon" class="form-select">
                        <option value="0">Tất cả</option>
                        <?php foreach ($loaiMon as $lm): ?>
                            <option value="<?= (int) $lm['ma_loai_mon'] ?>"><?= e($lm['ten']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Độ khó</label>
                    <select id="filter-do-kho" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="de">Dễ</option>
                        <option value="trung_binh">Trung bình</option>
                        <option value="kho">Khó</option>
                    </select>
                </div>

                <!-- Bộ lọc nâng cao -->
                <div class="mb-3">
                    <label class="form-label">Calo (kcal)</label>
                    <select id="filter-calo" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="duoi_300">Dưới 300 kcal</option>
                        <option value="300_500">300 - 500 kcal</option>
                        <option value="tren_500">Trên 500 kcal</option>
                    </select>
                </div>

                <button id="btn-save-filter" class="btn btn-outline-success w-100 mt-3 btn-sm">
                    <i class="bi bi-bookmark-star"></i> Lưu bộ lọc này
                </button>
            </div>
        </div>

        <!-- CỘT PHẢI: KẾT QUẢ -->
        <div class="col-lg-9">
            <!-- Thanh Search & Sort -->
            <div class="row g-2 mb-4">
                <div class="col-md-7 position-relative">
                    <input type="text" id="search-input" class="form-control" placeholder="Nhập tên món ăn hoặc nguyên liệu...">
                    <div id="search-suggestions" class="position-absolute w-100 shadow-sm" style="z-index:1000;"></div>
                </div>
                <div class="col-md-5 d-flex gap-2">
                    <select id="sort-select" class="form-select w-50">
                        <option value="moi_nhat">Mới nhất</option>
                        <option value="pho_bien">Xem nhiều nhất</option>
                        <option value="danh_gia">Đánh giá cao</option>
                    </select>
                    <div class="result-count d-flex align-items-center justify-content-center w-50">
                        <i class="bi bi-grid me-1"></i> <span id="result-count">0 món ăn</span>
                    </div>
                </div>
            </div>

            <!-- Nơi render danh sách -->
            <div id="food-list-container">
                <!-- JS sẽ tự động điền dữ liệu vào đây -->
            </div>

            <!-- Phân trang -->
            <div id="pagination-container" class="mt-5"></div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$pageTitle = 'Tủ sách của tôi - FoodMatch';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4"><i class="bi bi-bookmark-heart text-danger"></i> Không gian của tôi</h2>
    
    <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-fav">Món yêu thích</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-col">Bộ sưu tập</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-his">Lịch sử xem</button></li>
        <li class="nav-item"><button class="nav-link text-danger" data-bs-toggle="tab" data-bs-target="#tab-hid">Đã ẩn / Không quan tâm</button></li>
    </ul>

    <div class="tab-content">
        <!-- Tab 1: Yêu thích -->
        <div class="tab-pane fade show active" id="tab-fav">
            <div class="row g-4" id="list-fav"></div>
        </div>
        <!-- Tab 2: Bộ sưu tập -->
        <div class="tab-pane fade" id="tab-col">
            <button class="btn btn-outline-success mb-3" onclick="createCollection()"><i class="bi bi-folder-plus"></i> Tạo bộ sưu tập mới</button>
            <div class="row g-4" id="list-col"></div>
        </div>
        <!-- Tab 3: Lịch sử -->
        <div class="tab-pane fade" id="tab-his">
            <div class="row g-4" id="list-his"></div>
        </div>
        <!-- Tab 4: Đã ẩn -->
        <div class="tab-pane fade" id="tab-hid">
            <div class="row g-4" id="list-hid"></div>
        </div>
    </div>
</div>

<script>
async function loadMyData() {
    // Gọi API lấy dữ liệu (Bạn cần viết thêm 1 API get_my_data.php trả về JSON gồm 4 mảng này)
    // Code mẫu render HTML tương tự các trang trước
}
document.addEventListener('DOMContentLoaded', loadMyData);
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
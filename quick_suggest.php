<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Gợi ý nhanh - FoodMatch';
$active = 'suggest';
$extraScripts = ['suggest.js'];
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center mb-5">
            <h1 class="section-title">Bạn muốn ăn gì hôm nay?</h1>
            <p class="text-muted">Trả lời 3 câu hỏi nhanh, AI của chúng tôi sẽ chọn ra 5 món phù hợp nhất với bạn.</p>
        </div>
        
        <div class="col-lg-8">
            <div class="filter-card" id="suggest-box">
                <!-- Bước 1 -->
                <div class="step" id="step-1">
                    <h4 class="mb-4">1. Bạn đang tìm món cho bữa nào?</h4>
                    <div class="d-grid gap-3">
                        <button class="btn btn-outline-success btn-lg btn-suggest" data-key="bua" data-val="sang">Bữa sáng (Nhanh gọn)</button>
                        <button class="btn btn-outline-success btn-lg btn-suggest" data-key="bua" data-val="trua">Bữa trưa (Đầy đủ)</button>
                        <button class="btn btn-outline-success btn-lg btn-suggest" data-key="bua" data-val="toi">Bữa tối (Thịnh soạn)</button>
                    </div>
                </div>
                <!-- Bước 2 -->
                <div class="step d-none" id="step-2">
                    <h4 class="mb-4">2. Khẩu vị bạn thích?</h4>
                    <div class="d-grid gap-3">
                        <button class="btn btn-outline-success btn-lg btn-suggest" data-key="vi" data-val="chay">Thanh đạm / Chay</button>
                        <button class="btn btn-outline-success btn-lg btn-suggest" data-key="vi" data-val="man">Đậm đà / Mặn</button>
                        <button class="btn btn-outline-success btn-lg btn-suggest" data-key="vi" data-val="chua">Chua ngọt</button>
                    </div>
                </div>
                <!-- Bước 3 -->
                <div class="step d-none" id="step-3">
                    <h4 class="mb-4">3. Ngân sách của bạn?</h4>
                    <div class="d-grid gap-3">
                        <button class="btn btn-outline-success btn-lg btn-suggest" data-key="gia" data-val="thap">Dưới 50k</button>
                        <button class="btn btn-outline-success btn-lg btn-suggest" data-key="gia" data-val="vua">50k - 150k</button>
                        <button class="btn btn-outline-success btn-lg btn-suggest" data-key="gia" data-val="cao">Trên 150k</button>
                    </div>
                </div>
                <!-- Kết quả -->
                <div class="step d-none" id="step-result">
                    <h4 class="mb-4 text-success">Đây là gợi ý dành riêng cho bạn:</h4>
                    <div id="result-list" class="row g-3"></div>
                    <button class="btn btn-secondary w-100 mt-4" onclick="location.reload()">Làm lại từ đầu</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
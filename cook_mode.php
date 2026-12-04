<?php
require __DIR__ . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT ten FROM mon_an WHERE ma_mon_an = ?');
$stmt->execute([$id]);
$food = $stmt->fetch();

$stmt = db()->prepare('SELECT * FROM buoc_thuc_hien WHERE ma_mon_an = ? ORDER BY thu_tu ASC');
$stmt->execute([$id]);
$steps = $stmt->fetchAll();

// Dữ liệu mẫu phòng trường hợp chưa có bước nào
if (!$steps) {
    $steps = [
        ['thu_tu' => 1, 'noi_dung' => 'Sơ chế và rửa sạch các nguyên liệu đã chuẩn bị.', 'thoi_gian_phut' => 5],
        ['thu_tu' => 2, 'noi_dung' => 'Bắc bếp, đun nóng dầu mỡ và bắt đầu chế biến món ăn.', 'thoi_gian_phut' => 15],
        ['thu_tu' => 3, 'noi_dung' => 'Nêm nếm gia vị vừa ăn, tắt bếp và trình bày ra đĩa.', 'thoi_gian_phut' => 2]
    ];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chế độ nấu: <?= e($food['ten'] ?? 'Món ăn') ?></title>
    <!-- Nhúng Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f7f5ef; height: 100vh; overflow: hidden; }
        .cooking-container { height: 100vh; display: flex; flex-direction: column; padding: 20px; max-width: 900px; margin: 0 auto; }
        .step-content { flex-grow: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; font-size: 2.2rem; font-weight: 600; color: #244b3b; }
        .timer-box { font-size: 5rem; font-weight: 800; color: #bd8052; font-family: monospace; line-height: 1; }
        .progress { height: 12px; border-radius: 10px; margin-bottom: 20px; }
        .btn-nav { font-size: 1.2rem; padding: 12px 35px; border-radius: 50px; font-weight: bold; }
        /* Hiệu ứng chữ hiện ra mượt mà */
        .fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="cooking-container">
    <!-- Thanh Tiến trình -->
    <div class="progress shadow-sm">
        <div id="progress-bar" class="progress-bar bg-success" role="progressbar" style="width: 0%;"></div>
    </div>

    <!-- Tiêu đề & Nút thoát -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0 text-success text-truncate"><i class="bi bi-fire"></i> <?= e($food['ten'] ?? 'Đang nấu') ?></h3>
        <a href="food_detail.php?id=<?= $id ?>" class="btn btn-outline-danger rounded-pill ms-2 text-nowrap">
            <i class="bi bi-x-lg"></i> Thoát
        </a>
    </div>

    <!-- Nội dung bước -->
    <div class="step-content" id="step-container">
        <span class="badge bg-secondary mb-4 fs-5" id="step-indicator">Bước 1 / <?= count($steps) ?></span>
        <div id="step-text" class="px-3">Đang tải...</div>
    </div>

    <!-- Bộ đếm giờ -->
    <div class="text-center d-none mb-4" id="timer-container">
        <div class="timer-box" id="timer-display">00:00</div>
        <button class="btn btn-warning rounded-pill px-4 mt-2 fw-bold shadow-sm" id="btn-timer-toggle">
            <i class="bi bi-play-fill"></i> Bắt đầu đếm
        </button>
    </div>

    <!-- Nút điều hướng -->
    <div class="d-flex justify-content-between mt-auto pt-3 border-top">
        <button class="btn btn-outline-success btn-nav" id="btn-prev">
            <i class="bi bi-chevron-left"></i> Lùi
        </button>
        <button class="btn btn-primary btn-nav" id="btn-next">
            Tiếp tục <i class="bi bi-chevron-right"></i>
        </button>
    </div>
</div>

<script>
    // Truyền dữ liệu từ PHP sang JS
    const steps = <?= json_encode($steps) ?>;
</script>
<!-- Gọi file JS xử lý logic -->
<script src="<?= e(asset('js/cooking.js')) ?>"></script>
</body>
</html>
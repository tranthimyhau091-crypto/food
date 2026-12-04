<?php
require __DIR__ . '/../includes/bootstrap.php';

if (!is_logged_in()) {
    json_response(['message' => 'Chưa đăng nhập.'], 401);
}
api_require_csrf();
$data = json_input();
$ratings = $data['ratings'] ?? []; // Mảng [ {id: 1, sao: 5}, ... ]

if (empty($ratings)) {
    json_response(['success' => false, 'message' => 'Chưa có đánh giá nào.'], 400);
}

try {
    $pdo = db();
    $stmt = $pdo->prepare("INSERT INTO onboarding_danh_gia (ma_nguoi_dung, ma_mon_an, so_sao) 
                           VALUES (?, ?, ?) 
                           ON DUPLICATE KEY UPDATE so_sao = VALUES(so_sao)");
                           
    foreach ($ratings as $r) {
        $stmt->execute([current_user_id(), (int)$r['id'], (int)$r['sao']]);
    }
    
    json_response(['success' => true, 'message' => 'Đã lưu sở thích!']);
} catch (Throwable $e) {
    json_response(['success' => false, 'message' => 'Lỗi DB'], 500);
}
<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Vui lòng đăng nhập để lưu thực đơn'], 401);
api_require_csrf();
$data = json_input();
$foodId = (int)($data['food_id'] ?? 0);

try {
    db()->prepare("INSERT INTO nhat_ky_an_uong (ma_nguoi_dung, ma_mon_an, ngay_an) VALUES (?, ?, CURDATE())")
        ->execute([current_user_id(), $foodId]);
    json_response(['success'=>true, 'message'=>'Đã thêm món vào nhật ký/thực đơn hôm nay!']);
} catch(Throwable $e) {
    json_response(['success'=>false, 'message'=>'Lỗi DB']);
}
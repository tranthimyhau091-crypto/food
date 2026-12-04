<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Vui lòng đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$diem = (int)($data['diem'] ?? 0);
$yKien = trim($data['y_kien'] ?? '');

try {
    db()->prepare("INSERT INTO khao_sat_hai_long (ma_nguoi_dung, diem, y_kien) VALUES (?, ?, ?)")
        ->execute([current_user_id(), $diem, $yKien]);
    json_response(['success'=>true, 'message'=>'Cảm ơn bạn đã góp ý!']);
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>'Lỗi'], 500);
}
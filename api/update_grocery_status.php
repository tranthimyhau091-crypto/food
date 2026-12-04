<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();

$id = (int)($data['id'] ?? 0);
$daMua = (int)($data['da_mua'] ?? 0);

try {
    // Cập nhật trạng thái (Chỉ cho phép user sửa danh sách của chính mình)
    db()->prepare("UPDATE danh_sach_di_cho SET da_mua = ? WHERE ma_danh_sach = ? AND ma_nguoi_dung = ?")
        ->execute([$daMua, $id, current_user_id()]);
        
    json_response(['success'=>true]);
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>$e->getMessage()], 500);
}
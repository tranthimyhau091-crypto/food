<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();

try {
    db()->prepare("INSERT INTO tra_loi (ma_cau_hoi, ma_nguoi_dung, noi_dung) VALUES (?, ?, ?)")
        ->execute([(int)$data['ma_cau_hoi'], current_user_id(), trim($data['noi_dung'])]);
    json_response(['success'=>true, 'message'=>'Đã gửi câu trả lời!']);
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>'Lỗi'], 500); }
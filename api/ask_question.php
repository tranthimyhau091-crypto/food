<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();

try {
    db()->prepare("INSERT INTO hoi_dap (ma_nguoi_dung, tieu_de, noi_dung, chu_de) VALUES (?, ?, ?, ?)")
        ->execute([current_user_id(), trim($data['tieu_de']), trim($data['noi_dung']), trim($data['chu_de'])]);
    json_response(['success'=>true, 'message'=>'Đã đăng câu hỏi!']);
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>'Lỗi'], 500); }
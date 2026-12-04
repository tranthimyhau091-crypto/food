<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();

try {
    db()->prepare("INSERT INTO bao_cao_vi_pham (ma_nguoi_dung, loai_doi_tuong, ma_doi_tuong, ly_do) VALUES (?, ?, ?, ?)")
        ->execute([current_user_id(), $data['loai'], $data['id'], $data['ly_do']]);
    json_response(['success'=>true, 'message'=>'Đã gửi báo cáo vi phạm.']);
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>'Lỗi'], 500); }
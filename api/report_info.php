<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Vui lòng đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$maDoiTuong = (int)($data['ma_doi_tuong'] ?? 0);
$lyDo = trim($data['ly_do'] ?? '');

try {
    db()->prepare("INSERT INTO bao_cao_sai_thong_tin (ma_nguoi_dung, loai_doi_tuong, ma_doi_tuong, ly_do) VALUES (?, 'mon_an', ?, ?)")
        ->execute([current_user_id(), $maDoiTuong, $lyDo]);
    json_response(['success'=>true, 'message'=>'Đã gửi báo cáo. Quản trị viên sẽ kiểm tra sớm nhất!']);
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>'Lỗi'], 500);
}
<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Vui lòng đăng nhập'], 401);
api_require_csrf();
$data = json_input();

$postId = (int)($data['post_id'] ?? 0);
$noiDung = trim($data['noi_dung'] ?? '');
$parentId = !empty($data['parent_id']) ? (int)$data['parent_id'] : null;

if (!$postId || !$noiDung) json_response(['success'=>false, 'message'=>'Dữ liệu không hợp lệ']);

try {
    $sql = "INSERT INTO binh_luan (loai_doi_tuong, ma_bai_dang, ma_nguoi_dung, noi_dung, ma_binh_luan_cha) VALUES ('bai_viet', ?, ?, ?, ?)";
    db()->prepare($sql)->execute([$postId, current_user_id(), $noiDung, $parentId]);
    json_response(['success'=>true, 'message'=>'Đã gửi bình luận!']);
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>'Lỗi: '.$e->getMessage()], 500); }
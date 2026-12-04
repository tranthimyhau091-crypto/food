<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$postId = (int)($data['post_id'] ?? 0);

try {
    // Chỉ cho phép xóa bài của chính mình
    $stmt = db()->prepare("DELETE FROM bai_viet WHERE ma_bai_viet = ? AND ma_nguoi_dung = ?");
    $stmt->execute([$postId, current_user_id()]);
    
    if ($stmt->rowCount() > 0) {
        json_response(['success'=>true, 'message'=>'Đã xóa bài viết.']);
    } else {
        json_response(['success'=>false, 'message'=>'Không tìm thấy bài viết hoặc bạn không có quyền.']);
    }
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>'Lỗi'], 500); }
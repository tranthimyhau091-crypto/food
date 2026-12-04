<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Vui lòng đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$postId = (int)($data['post_id'] ?? 0);

try {
    $pdo = db();
    $userId = current_user_id();
    
    $stmt = $pdo->prepare("SELECT 1 FROM luot_thich_bai_viet WHERE ma_bai_viet = ? AND ma_nguoi_dung = ?");
    $stmt->execute([$postId, $userId]);
    
    if ($stmt->fetch()) {
        $pdo->prepare("DELETE FROM luot_thich_bai_viet WHERE ma_bai_viet = ? AND ma_nguoi_dung = ?")->execute([$postId, $userId]);
        json_response(['success'=>true, 'status'=>'unliked']);
    } else {
        $pdo->prepare("INSERT INTO luot_thich_bai_viet (ma_bai_viet, ma_nguoi_dung) VALUES (?, ?)")->execute([$postId, $userId]);
        json_response(['success'=>true, 'status'=>'liked']);
    }
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>'Lỗi'], 500); }
<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$targetId = (int)($data['target_id'] ?? 0);
$userId = current_user_id();

if ($targetId === $userId) json_response(['success'=>false, 'message'=>'Bạn không thể tự theo dõi mình.']);

try {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT 1 FROM theo_doi WHERE ma_nguoi_theo_doi = ? AND ma_nguoi_duoc_theo_doi = ?");
    $stmt->execute([$userId, $targetId]);
    
    if ($stmt->fetch()) {
        $pdo->prepare("DELETE FROM theo_doi WHERE ma_nguoi_theo_doi = ? AND ma_nguoi_duoc_theo_doi = ?")->execute([$userId, $targetId]);
        json_response(['success'=>true, 'status'=>'unfollowed', 'message'=>'Đã hủy theo dõi.']);
    } else {
        $pdo->prepare("INSERT INTO theo_doi (ma_nguoi_theo_doi, ma_nguoi_duoc_theo_doi) VALUES (?, ?)")->execute([$userId, $targetId]);
        json_response(['success'=>true, 'status'=>'followed', 'message'=>'Đã theo dõi người dùng này.']);
    }
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>'Lỗi'], 500); }
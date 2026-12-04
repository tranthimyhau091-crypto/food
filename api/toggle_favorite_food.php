<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$maMon = (int)($data['ma_mon_an'] ?? 0);

try {
    $pdo = db();
    $userId = current_user_id();
    
    $stmt = $pdo->prepare("SELECT 1 FROM mon_an_yeu_thich WHERE ma_nguoi_dung = ? AND ma_mon_an = ?");
    $stmt->execute([$userId, $maMon]);
    
    if ($stmt->fetch()) {
        $pdo->prepare("DELETE FROM mon_an_yeu_thich WHERE ma_nguoi_dung = ? AND ma_mon_an = ?")->execute([$userId, $maMon]);
        json_response(['success'=>true, 'status'=>'removed', 'message'=>'Đã bỏ yêu thích.']);
    } else {
        $pdo->prepare("INSERT INTO mon_an_yeu_thich (ma_nguoi_dung, ma_mon_an) VALUES (?, ?)")->execute([$userId, $maMon]);
        json_response(['success'=>true, 'status'=>'added', 'message'=>'Đã thêm vào yêu thích.']);
    }
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>$e->getMessage()], 500); }
<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$maQuan = (int)($data['ma_quan_an'] ?? 0);

try {
    $pdo = db();
    $userId = current_user_id();
    
    // Kiểm tra xem đã yêu thích chưa
    $stmt = $pdo->prepare("SELECT 1 FROM quan_an_yeu_thich WHERE ma_nguoi_dung = ? AND ma_quan_an = ?");
    $stmt->execute([$userId, $maQuan]);
    
    if ($stmt->fetch()) {
        // Nếu có rồi thì xóa (Bỏ yêu thích)
        $pdo->prepare("DELETE FROM quan_an_yeu_thich WHERE ma_nguoi_dung = ? AND ma_quan_an = ?")
            ->execute([$userId, $maQuan]);
        json_response(['success'=>true, 'status'=>'removed', 'message'=>'Đã bỏ lưu quán ăn.']);
    } else {
        // Nếu chưa có thì thêm vào
        $pdo->prepare("INSERT INTO quan_an_yeu_thich (ma_nguoi_dung, ma_quan_an) VALUES (?, ?)")
            ->execute([$userId, $maQuan]);
        json_response(['success'=>true, 'status'=>'added', 'message'=>'Đã lưu quán ăn vào danh sách yêu thích.']);
    }
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>$e->getMessage()], 500);
}
<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();

$ngay = (int)($data['ngay_so'] ?? 1);
$bua = $data['bua_an'] ?? 'sang';
$foodId = (int)($data['ma_mon_an'] ?? 0);

try {
    $pdo = db();
    // Xóa món cũ của bữa này (nếu có) để thay thế
    $pdo->prepare("DELETE FROM thuc_don_ai WHERE ma_nguoi_dung = ? AND ngay_so = ? AND bua_an = ?")
        ->execute([current_user_id(), $ngay, $bua]);
        
    // Thêm món mới
    $pdo->prepare("INSERT INTO thuc_don_ai (ma_nguoi_dung, ngay_so, bua_an, ma_mon_an) VALUES (?, ?, ?, ?)")
        ->execute([current_user_id(), $ngay, $bua, $foodId]);
        
    json_response(['success'=>true, 'message'=>'Đã cập nhật thực đơn!']);
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>$e->getMessage()], 500);
}
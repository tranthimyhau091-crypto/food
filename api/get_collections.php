<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);

try {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT * FROM bo_suu_tap WHERE ma_nguoi_dung = ? ORDER BY ngay_tao DESC");
    $stmt->execute([current_user_id()]);
    $collections = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Trả về mảng JSON trực tiếp
    json_response($collections);
} catch (Throwable $e) {
    json_response(['message'=>$e->getMessage()], 500);
}
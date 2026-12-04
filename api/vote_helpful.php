<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['success'=>false, 'message'=>'Vui lòng đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$reviewId = (int)($data['review_id'] ?? 0);

try {
    $pdo = db();
    $userId = current_user_id();

    $stmt = $pdo->prepare("SELECT 1 FROM danh_gia_huu_ich WHERE ma_danh_gia = ? AND ma_nguoi_dung = ?");
    $stmt->execute([$reviewId, $userId]);
    
    if ($stmt->fetch()) {
        json_response(['success'=>false, 'message'=>'Bạn đã bình chọn hữu ích cho đánh giá này rồi.']);
    }

    $pdo->beginTransaction();
    $pdo->prepare("INSERT INTO danh_gia_huu_ich (ma_danh_gia, ma_nguoi_dung) VALUES (?, ?)")->execute([$reviewId, $userId]);
    $pdo->prepare("UPDATE danh_gia SET so_huu_ich = so_huu_ich + 1 WHERE ma_danh_gia = ?")->execute([$reviewId]);
    $pdo->commit();

    json_response(['success'=>true, 'message'=>'Cảm ơn bạn đã bình chọn!']);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    json_response(['success'=>false, 'message'=>'Lỗi DB: '.$e->getMessage()], 500);
}
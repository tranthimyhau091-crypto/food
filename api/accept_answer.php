<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$answerId = (int)$data['answer_id'];
$questionId = (int)$data['question_id'];

try {
    $pdo = db();
    // Kiểm tra xem user có phải người tạo câu hỏi không
    $stmt = $pdo->prepare("SELECT 1 FROM hoi_dap WHERE ma_cau_hoi = ? AND ma_nguoi_dung = ?");
    $stmt->execute([$questionId, current_user_id()]);
    if (!$stmt->fetch()) json_response(['success'=>false, 'message'=>'Chỉ người hỏi mới có quyền chọn đáp án!']);

    $pdo->beginTransaction();
    // Bỏ tick hay nhất của các câu khác
    $pdo->prepare("UPDATE tra_loi SET la_cau_tra_loi_hay_nhat = 0 WHERE ma_cau_hoi = ?")->execute([$questionId]);
    // Đánh dấu câu này là hay nhất
    $pdo->prepare("UPDATE tra_loi SET la_cau_tra_loi_hay_nhat = 1 WHERE ma_tra_loi = ?")->execute([$answerId]);
    $pdo->commit();

    json_response(['success'=>true, 'message'=>'Đã chọn câu trả lời hay nhất!']);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    json_response(['success'=>false, 'message'=>'Lỗi'], 500); 
}
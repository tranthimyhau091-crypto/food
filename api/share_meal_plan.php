<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();

try {
    $pdo = db();
    $userId = current_user_id();
    
    // Tạo mã code siêu ngẫu nhiên (kết hợp uniqid, thời gian, random) để không bao giờ trùng
    $shareCode = strtoupper(substr(md5(uniqid((string)microtime(true), true)), 0, 12));
    
    // 1. Gỡ mã chia sẻ cũ của user này (nếu có) để tránh bị lỗi Duplicate
    $pdo->prepare("UPDATE thuc_don_ai SET ma_chia_se = NULL WHERE ma_nguoi_dung = ?")
        ->execute([$userId]);

    // 2. Cập nhật mã chia sẻ mới cho toàn bộ thực đơn
    $pdo->prepare("UPDATE thuc_don_ai SET ma_chia_se = ? WHERE ma_nguoi_dung = ?")
        ->execute([$shareCode, $userId]);
        
    $shareUrl = absolute_url('shared_plan.php?code=' . $shareCode);
    
    json_response(['success'=>true, 'url'=>$shareUrl, 'message'=>'Tạo link chia sẻ thành công!']);
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>$e->getMessage()], 500);
}
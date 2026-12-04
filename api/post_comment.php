<?php
require __DIR__ . '/../includes/bootstrap.php';

// 1. Kiểm tra đăng nhập
if (!is_logged_in()) {
    json_response(['success' => false, 'message' => 'Vui lòng đăng nhập để bình luận.'], 401);
}

// 2. Kiểm tra bảo mật CSRF
api_require_csrf();

$data = json_input();
$text = trim($data['noi_dung'] ?? '');
$id   = (int)($data['ma_bai_viet'] ?? 0);

if (!$text || !$id) {
    json_response(['success' => false, 'message' => 'Dữ liệu không hợp lệ.'], 400);
}

try {
    // 3. Lưu vào Database (bảng binh_luan)
    $stmt = db()->prepare("INSERT INTO binh_luan (loai_doi_tuong, ma_bai_dang, ma_nguoi_dung, noi_dung) VALUES ('bai_viet', ?, ?, ?)");
    $stmt->execute([$id, current_user_id(), $text]);
    
    json_response(['success' => true, 'message' => 'Bình luận thành công!']);
} catch (Throwable $e) {
    error_log('Lỗi gửi bình luận: ' . $e->getMessage());
    json_response(['success' => false, 'message' => 'Lỗi CSDL: ' . $e->getMessage()], 500);
}
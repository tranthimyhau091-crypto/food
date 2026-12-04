<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_admin()) json_response(['message'=>'Không có quyền'], 403);
api_require_csrf();
$data = json_input();
try {
    $pdo = db();
    $stmt = $pdo->prepare("UPDATE ai_settings SET gia_tri = ? WHERE ten_cau_hinh = ?");
    foreach (['so_luong_goi_y', 'trong_so_similarity', 'trong_so_diet'] as $key) {
        if (isset($data[$key])) $stmt->execute([(int)$data[$key], $key]);
    }
    ai_log("Cập nhật cấu hình AI", "Thay đổi trọng số gợi ý.");
    json_response(['success'=>true, 'message'=>'Đã lưu cấu hình!']);
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>'Lỗi DB'], 500); }
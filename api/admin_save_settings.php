<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_admin()) json_response(['message'=>'Không có quyền'], 403);
api_require_csrf();
$data = json_input();

try {
    $pdo = db();
    $stmt = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = ?");
    foreach (['site_banner', 'featured_foods', 'terms_of_service'] as $key) {
        if (isset($data[$key])) {
            $stmt->execute([$data[$key], $key]);
        }
    }
    admin_log("Cập nhật cấu hình hệ thống", "system_settings", 0);
    json_response(['success'=>true, 'message'=>'Đã lưu cấu hình thành công!']);
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>'Lỗi DB'], 500);
}
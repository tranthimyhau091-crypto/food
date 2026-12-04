<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_admin()) json_response(['message'=>'Không có quyền'], 403);
api_require_csrf();
$data = json_input();
$foodId = (int)($data['food_id'] ?? 0);

try {
    // Xóa mềm (đổi trạng thái thành 'an' hoặc 'da_xoa')
    db()->prepare("UPDATE mon_an SET trang_thai = 'an' WHERE ma_mon_an = ?")->execute([$foodId]);
    admin_log("Xóa mềm món ăn", 'mon_an', $foodId);
    json_response(['success'=>true, 'message'=>'Đã đưa món ăn vào thùng rác']);
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>'Lỗi'], 500); }
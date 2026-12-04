<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_admin()) json_response(['message'=>'Không có quyền'], 403);
api_require_csrf();
$data = json_input();

$userId = (int)($data['user_id'] ?? 0);
$action = $data['action'] ?? '';

try {
    $pdo = db();
    if ($action === 'toggle_status') {
        $stmt = $pdo->prepare("SELECT trang_thai, ho_ten FROM nguoi_dung WHERE ma_nguoi_dung = ?");
        $stmt->execute([$userId]);
        $u = $stmt->fetch();
        $newStatus = ($u['trang_thai'] === 'bi_khoa') ? 'hoat_dong' : 'bi_khoa';
        
        $pdo->prepare("UPDATE nguoi_dung SET trang_thai = ? WHERE ma_nguoi_dung = ?")->execute([$newStatus, $userId]);
        admin_log("Đổi trạng thái thành $newStatus", 'nguoi_dung', $userId);
        json_response(['success'=>true, 'message'=>"Đã đổi trạng thái của {$u['ho_ten']} thành $newStatus"]);
    } 
    elseif ($action === 'change_role') {
        $newRole = $data['role'] ?? 'thanh_vien';
        $pdo->prepare("UPDATE nguoi_dung SET vai_tro = ? WHERE ma_nguoi_dung = ?")->execute([$newRole, $userId]);
        admin_log("Phân quyền thành $newRole", 'nguoi_dung', $userId);
        json_response(['success'=>true, 'message'=>'Đã cập nhật quyền thành công']);
    }
} catch (Throwable $e) { json_response(['success'=>false, 'message'=>'Lỗi'], 500); }
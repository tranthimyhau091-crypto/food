<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();

$pdo = db();
$userId = current_user_id();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Lấy danh sách nguyên liệu đang bị ẩn
    $stmt = $pdo->prepare("SELECT DISTINCT nguyen_lieu_ban FROM phan_hoi_goi_y WHERE ma_nguoi_dung = ? AND hanh_dong = 'ban_ingredient' AND nguyen_lieu_ban IS NOT NULL");
    $stmt->execute([$userId]);
    $banned = $stmt->fetchAll(PDO::FETCH_COLUMN);
    json_response(['success' => true, 'banned' => $banned]);
}

if ($method === 'POST') {
    $data = json_input();
    $action = $data['action'] ?? '';
    
    if ($action === 'remove') {
        $ing = trim($data['ingredient'] ?? '');
        $pdo->prepare("DELETE FROM phan_hoi_goi_y WHERE ma_nguoi_dung = ? AND hanh_dong = 'ban_ingredient' AND nguyen_lieu_ban = ?")
            ->execute([$userId, $ing]);
        json_response(['success' => true, 'message' => "Đã bỏ ẩn nguyên liệu: $ing"]);
    } 
    elseif ($action === 'remove_all') {
        $pdo->prepare("DELETE FROM phan_hoi_goi_y WHERE ma_nguoi_dung = ? AND hanh_dong = 'ban_ingredient'")
            ->execute([$userId]);
        json_response(['success' => true, 'message' => "Đã xóa toàn bộ danh sách ẩn nguyên liệu!"]);
    }
}
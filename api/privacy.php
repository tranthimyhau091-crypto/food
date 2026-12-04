<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$action = $data['action'] ?? '';
$userId = current_user_id();

try {
    $pdo = db();
    if ($action === 'delete_account') {
        // Nhờ ON DELETE CASCADE ở DB, xóa user là xóa sạch dữ liệu liên quan
        $pdo->prepare("DELETE FROM nguoi_dung WHERE ma_nguoi_dung = ?")->execute([$userId]);
        session_destroy();
        json_response(['success'=>true, 'message'=>'Tài khoản đã bị xóa vĩnh viễn.']);
    } 
    elseif ($action === 'export_data') {
        // Thu thập toàn bộ dữ liệu
        $stmt = $pdo->prepare("SELECT ho_ten, email, so_dien_thoai, ngay_sinh, gioi_tinh FROM nguoi_dung WHERE ma_nguoi_dung = ?");
        $stmt->execute([$userId]);
        $userData = $stmt->fetch();
        
        $stmt = $pdo->prepare("SELECT * FROM ho_so_khau_vi WHERE ma_nguoi_dung = ?");
        $stmt->execute([$userId]);
        $prefData = $stmt->fetch() ?: [];

        $stmt = $pdo->prepare("SELECT ma_mon_an, so_sao FROM danh_gia WHERE ma_nguoi_dung = ?");
        $stmt->execute([$userId]);
        $ratings = $stmt->fetchAll();

        json_response([
            'success'=>true, 
            'data'=>[
                'thong_tin_ca_nhan' => $userData, 
                'ho_so_khau_vi' => $prefData,
                'lich_su_danh_gia' => $ratings
            ]
        ]);
    }
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>'Lỗi DB'], 500);
}
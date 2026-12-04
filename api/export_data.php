<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) exit('Chưa đăng nhập.');
$userId = current_user_id();

try {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT ho_ten, email, so_dien_thoai, ngay_sinh, gioi_tinh, ngay_tao FROM nguoi_dung WHERE ma_nguoi_dung = ?");
    $stmt->execute([$userId]);
    $userInfo = $stmt->fetch();

    $stmt = $pdo->prepare("SELECT ma_mon_an, so_sao, ngay_tao FROM danh_gia WHERE ma_nguoi_dung = ?");
    $stmt->execute([$userId]);
    $ratings = $stmt->fetchAll();

    $exportData = [
        'thong_tin_ca_nhan' => $userInfo,
        'lich_su_danh_gia' => $ratings,
        'ngay_xuat_du_lieu' => date('Y-m-d H:i:s')
    ];

    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="foodmatch_data_' . $userId . '.json"');
    echo json_encode($exportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
} catch (Throwable $e) {
    exit('Lỗi xuất dữ liệu.');
}
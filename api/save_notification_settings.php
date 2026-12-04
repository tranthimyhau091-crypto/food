<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();

try {
    $pdo = db();
    $sql = "INSERT INTO cai_dat_nhac_nho (ma_nguoi_dung, nhan_email, gio_nhac_sang, gio_nhac_trua, gio_nhac_toi) 
            VALUES (?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE nhan_email=VALUES(nhan_email), gio_nhac_sang=VALUES(gio_nhac_sang), gio_nhac_trua=VALUES(gio_nhac_trua), gio_nhac_toi=VALUES(gio_nhac_toi)";
            
    $pdo->prepare($sql)->execute([
        current_user_id(), 
        $data['nhan_email'] ?? 1,
        $data['sang'] ?? '07:00:00',
        $data['trua'] ?? '11:00:00',
        $data['toi'] ?? '18:00:00'
    ]);
    json_response(['success'=>true, 'message'=>'Đã lưu cài đặt nhắc nhở!']);
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>$e->getMessage()], 500);
}
<?php
require __DIR__ . '/../includes/bootstrap.php';

if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);

try {
    $stmt = db()->prepare("SELECT td.bua_an, m.ma_mon_an as id, m.ten, m.calo, m.anh_dai_dien 
                           FROM thuc_don_ai td 
                           JOIN mon_an m ON td.ma_mon_an = m.ma_mon_an 
                           WHERE td.ma_nguoi_dung = ? AND td.ngay_so = 1");
    $stmt->execute([current_user_id()]);
    $plan = $stmt->fetchAll();
    
    foreach($plan as &$p) {
        $p['image'] = food_image($p['anh_dai_dien'] ?? '', $p['id']);
    }
    json_response(['success'=>true, 'plan'=>$plan]);
} catch(Throwable $e) {
    json_response(['success'=>false, 'message'=>'Lỗi DB: '.$e->getMessage()]);
}
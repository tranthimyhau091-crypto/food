<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);

$stmt = db()->prepare("SELECT ma_mon_an, ten, anh_dai_dien, trang_thai, ly_do_tu_choi, luot_xem FROM mon_an WHERE ma_nguoi_tao = ? ORDER BY ma_mon_an DESC");
$stmt->execute([current_user_id()]);
$recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($recipes as &$r) {
    $r['image'] = food_image($r['anh_dai_dien'], $r['ma_mon_an']);
}
json_response($recipes);
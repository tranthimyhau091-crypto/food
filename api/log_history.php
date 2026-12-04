<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) exit;
$data = json_input();
$maMon = (int)($data['ma_mon_an'] ?? 0);
if ($maMon > 0) {
    db()->prepare("INSERT INTO lich_su_xem (ma_nguoi_dung, ma_mon_an) VALUES (?, ?)")->execute([current_user_id(), $maMon]);
}
<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_admin()) json_response(['message'=>'Không có quyền'], 403);

$q = trim($_GET['q'] ?? '');
$where = "1=1";
$params = [];
if ($q) { $where .= " AND ten LIKE ?"; $params[] = "%$q%"; }

$stmt = db()->prepare("SELECT ma_mon_an, ten, calo, trang_thai, anh_dai_dien FROM mon_an WHERE $where ORDER BY ma_mon_an DESC LIMIT 100");
$stmt->execute($params);
$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($foods as &$f) { $f['image'] = food_image($f['anh_dai_dien'], $f['ma_mon_an']); }
json_response($foods);
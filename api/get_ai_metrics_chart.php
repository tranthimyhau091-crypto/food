<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_admin()) json_response([]);
$pdo = db();
$labels = []; $tp = []; $fp = [];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('d/m', strtotime($date));
    
    $stmt = $pdo->prepare("SELECT 
        SUM(CASE WHEN hanh_dong IN ('like', 'eaten') THEN 1 ELSE 0 END) as true_pos,
        SUM(CASE WHEN hanh_dong = 'dislike' THEN 1 ELSE 0 END) as false_pos
        FROM phan_hoi_goi_y WHERE DATE(ngay_tao) = ?");
    $stmt->execute([$date]);
    $row = $stmt->fetch();
    
    $tp[] = (int)($row['true_pos'] ?? 0);
    $fp[] = (int)($row['false_pos'] ?? 0);
}
json_response(['labels' => $labels, 'tp' => $tp, 'fp' => $fp]);
<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_admin()) json_response([]);
$pdo = db();
$labels = []; $counts = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('d/m', strtotime($date));
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM nguoi_dung WHERE DATE(ngay_tao) = ?");
    $stmt->execute([$date]);
    $counts[] = (int)$stmt->fetchColumn();
}
json_response(['labels' => $labels, 'counts' => $counts]);
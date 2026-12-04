<?php
require __DIR__ . '/../includes/bootstrap.php';
$data = json_input();

$bua = $data['bua'] ?? '';
$vi = $data['vi'] ?? '';
$gia = $data['gia'] ?? '';

$where = "trang_thai = 'da_duyet'";
$params = [];

if ($vi === 'chay') {
    $where .= " AND ma_loai_mon = 7";
}

$stmt = db()->prepare("SELECT ma_mon_an, ten, anh_dai_dien FROM mon_an WHERE $where ORDER BY RAND() LIMIT 5");
$stmt->execute($params);
$foods = $stmt->fetchAll();

$result = [];
foreach ($foods as $f) {
    $result[] = [
        'id' => $f['ma_mon_an'],
        'ten' => $f['ten'],
        'image' => food_image($f['anh_dai_dien'], $f['ma_mon_an']),
        'ly_do' => "Phù hợp với bữa " . $bua . ", khẩu vị " . $vi . " của bạn."
    ];
}

json_response(['success' => true, 'foods' => $result]);
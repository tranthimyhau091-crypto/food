<?php
require __DIR__ . '/../includes/bootstrap.php';
$data = json_input();

$bua = $data['bua'] ?? '';
$vi  = $data['vi']  ?? '';
$gia = $data['gia'] ?? '';

$where  = "trang_thai = 'da_duyet'";
$params = [];

// SỬA: món chay = ma_loai_mon 5 (trước là 7 = món chiên)
if ($vi === 'chay') {
    $where .= " AND ma_loai_mon = 5";
}

// Lọc theo ngân sách (nếu cột chi_phi_uoc_tinh có sẵn)
if ($gia === 'thap') {
    $where .= " AND (chi_phi_uoc_tinh <= 50000 OR chi_phi_uoc_tinh IS NULL)";
} elseif ($gia === 'vua') {
    $where .= " AND (chi_phi_uoc_tinh BETWEEN 50000 AND 150000 OR chi_phi_uoc_tinh IS NULL)";
} elseif ($gia === 'cao') {
    $where .= " AND (chi_phi_uoc_tinh > 150000 OR chi_phi_uoc_tinh IS NULL)";
}

$stmt = db()->prepare("SELECT ma_mon_an, ten, anh_dai_dien, chi_phi_uoc_tinh
                       FROM mon_an WHERE $where ORDER BY RAND() LIMIT 5");
$stmt->execute($params);
$foods = $stmt->fetchAll();

$result = [];
foreach ($foods as $f) {
    $result[] = [
        'id'    => (int)$f['ma_mon_an'],
        'ten'   => $f['ten'],
        'image' => food_image($f['anh_dai_dien'] ?? null, $f['ma_mon_an']),
        'ly_do' => "Phù hợp với bữa $bua, khẩu vị $vi của bạn.",
    ];
}

json_response(['success' => true, 'foods' => $result]);
<?php
require __DIR__ . '/../includes/bootstrap.php';
api_require_csrf();
$data    = json_input();
$members = $data['members'] ?? [];

if (!is_array($members) || count($members) < 2) {
    json_response(['success' => false, 'message' => 'Cần ít nhất 2 người']);
}

try {
    $pdo = db();

    // Lấy dị ứng của nhóm
    $placeholders = implode(',', array_fill(0, count($members), '?'));
    $stmt = $pdo->prepare("SELECT di_ung FROM ho_so_khau_vi WHERE ma_nguoi_dung IN ($placeholders)");
    $stmt->execute($members);

    $allergies = [];
    while ($row = $stmt->fetch()) {
        if (!empty($row['di_ung'])) {
            $decoded = json_decode($row['di_ung'], true);
            if (is_array($decoded)) {
                $allergies = array_merge($allergies, $decoded);
            }
        }
    }
    $allergies = array_unique($allergies);

    // SỬA: mở rộng map dị ứng + dùng (mo_ta IS NULL OR NOT REGEXP)
    $allergyMap = [
        'hai_san'   => 'hải sản|tôm|cua|mực|cá|nghêu|sò|ốc|hàu',
        'dau_phong' => 'đậu phộng|lạc',
        'sua'       => 'sữa|phô mai|bơ|kem|yogurt|sữa chua',
        'gluten'    => 'bột mì|bánh mì|mì ống|mì gói|pasta|bột lúa mì',
        'trung'     => 'trứng',
        'dau_nanh'  => 'đậu nành|đậu hũ|tàu hũ|đậu phụ|nước tương',
    ];

    $where  = "trang_thai = 'da_duyet'";
    $params = [];
    foreach ($allergies as $a) {
        if (isset($allergyMap[$a])) {
            // SỬA: NULL mo_ta không bị loại oan
            $where .= " AND (mo_ta IS NULL OR mo_ta NOT REGEXP ?)";
            $params[] = $allergyMap[$a];
        }
    }

    // SỬA: bỏ điều kiện "NOT LIKE '%sốt%'" vô căn cứ
    $stmt = $pdo->prepare("SELECT ma_mon_an, ten, anh_dai_dien FROM mon_an WHERE $where ORDER BY RAND() LIMIT 4");
    $stmt->execute($params);
    $foods = $stmt->fetchAll();

    $results = [];
    foreach ($foods as $f) {
        $results[] = [
            'id'    => (int)$f['ma_mon_an'],
            'ten'   => $f['ten'],
            'image' => food_image($f['anh_dai_dien'] ?? '', $f['ma_mon_an']),
            'ly_do' => 'Món ăn an toàn cho nhóm (Không chứa dị ứng chung).',
        ];
    }

    if (!$results) {
        json_response(['success' => false, 'message' => 'Không tìm thấy món nào phù hợp với nhóm.']);
    }
    json_response(['success' => true, 'foods' => $results]);
} catch (Throwable $e) {
    // SỬA: không lộ lỗi
    error_log('Lỗi group_recommend: ' . $e->getMessage());
    json_response(['success' => false, 'message' => 'Hệ thống đang bận. Vui lòng thử lại sau.'], 500);
}
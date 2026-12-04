
<?php
require __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$search   = trim((string) ($_GET['search'] ?? ''));
$vungMien = (int) ($_GET['vung_mien'] ?? 0);
$loaiMon  = (int) ($_GET['loai_mon'] ?? 0);
$doKho    = trim((string) ($_GET['do_kho'] ?? ''));
$sort     = trim((string) ($_GET['sort'] ?? 'moi_nhat'));
$page     = max(1, (int) ($_GET['page'] ?? 1));
$perPage  = 12;

try {
    $pdo = db();

    // Hàm chuẩn hóa từ khóa tìm kiếm
    $normalizeSearch = static function ($value) {
        $value = trim((string) $value);

        if (function_exists('remove_accents')) {
            $result = remove_accents($value);

            if (is_string($result)) {
                return mb_strtolower(trim($result), 'UTF-8');
            }
        }

        $result = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);

        if ($result === false) {
            $result = $value;
        }

        return mb_strtolower(trim($result), 'UTF-8');
    };

    // Ghi lịch sử tìm kiếm
    if ($search !== '') {
        try {
            $stmtLog = $pdo->prepare(
                "INSERT INTO search_logs (keyword, user_id)
                 VALUES (?, ?)"
            );

            $stmtLog->execute([
                $search,
                is_logged_in() ? current_user_id() : null
            ]);
        } catch (Throwable $e) {
            error_log('Lỗi lưu search_logs: ' . $e->getMessage());
        }
    }

    $where = " WHERE trang_thai = 'da_duyet'";
    $params = [];

    // =====================================
    // LỌC NGUYÊN LIỆU DỊ ỨNG
    // =====================================
    if (is_logged_in()) {
        $stmtAllergy = $pdo->prepare(
            "SELECT di_ung
             FROM ho_so_khau_vi
             WHERE ma_nguoi_dung = ?
             LIMIT 1"
        );

        $stmtAllergy->execute([current_user_id()]);
        $profile = $stmtAllergy->fetch(PDO::FETCH_ASSOC);

        if ($profile && !empty($profile['di_ung'])) {
            $allergies = json_decode($profile['di_ung'], true);

            $allergyMap = [
                'hai_san'   => 'hải sản|tôm|cua|mực|cá|nghêu|sò',
                'dau_phong' => 'đậu phộng|lạc',
                'sua'       => 'sữa|phô mai|bơ',
                'trung'     => 'trứng',
                'gluten'    => 'bột mì|bánh mì|mì|nui',
                'dau_nanh'  => 'đậu nành|đậu hũ|tàu hũ',
            ];

            if (is_array($allergies)) {
                foreach ($allergies as $allergy) {
                    if (
                        is_string($allergy) &&
                        isset($allergyMap[$allergy])
                    ) {
                        $where .= " AND LOWER(mo_ta) NOT REGEXP ?";
                        $params[] = $allergyMap[$allergy];
                    }
                }
            }
        }
    }

    // =====================================
    // TÌM KIẾM NHIỀU TỪ
    // =====================================
    if ($search !== '') {

        // Chuyển từ khóa thành chữ thường
        $searchLower = mb_strtolower($search, 'UTF-8');

        // Tách từ khóa thành từng từ
        $keywords = preg_split(
            '/\s+/u',
            $searchLower,
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        // Loại bỏ từ trùng lặp
        $keywords = array_unique($keywords);

        foreach ($keywords as $keyword) {

            // Chuyển từ có dấu thành không dấu
            $keywordNoAccent = $normalizeSearch($keyword);

            // Mỗi từ phải xuất hiện trong tên có dấu
            // hoặc tên không dấu
            $where .= "
                AND (
                    LOWER(ten) LIKE ?
                    OR LOWER(ten_khong_dau) LIKE ?
                )
            ";

            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keywordNoAccent . '%';
        }
    }

    // =====================================
    // LỌC VÙNG MIỀN
    // =====================================
    if ($vungMien > 0) {
        $where .= " AND ma_vung_mien = ?";
        $params[] = $vungMien;
    }

    // =====================================
    // LỌC LOẠI MÓN
    // =====================================
    if ($loaiMon > 0) {
        $where .= " AND ma_loai_mon = ?";
        $params[] = $loaiMon;
    }

    // =====================================
    // LỌC ĐỘ KHÓ
    // =====================================
    if (in_array($doKho, ['de', 'trung_binh', 'kho'], true)) {
        $where .= " AND do_kho = ?";
        $params[] = $doKho;
    }

    // =====================================
    // SẮP XẾP
    // =====================================
    $orderBy = match ($sort) {
        'pho_bien' => 'luot_xem DESC, diem_trung_binh DESC',
        'danh_gia' => 'diem_trung_binh DESC, so_luot_danh_gia DESC',
        'moi_nhat' => 'ma_mon_an DESC',
        default    => 'ma_mon_an DESC'
    };

    // =====================================
    // ĐẾM TỔNG SỐ MÓN
    // =====================================
    $countStmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM mon_an
         $where"
    );

    $countStmt->execute($params);

    $total = (int) $countStmt->fetchColumn();

    $totalPages = max(1, (int) ceil($total / $perPage));

    $page = min($page, $totalPages);

    $offset = ($page - 1) * $perPage;

    // =====================================
    // LẤY DANH SÁCH MÓN ĂN
    // =====================================
    $sql = "
        SELECT
            ma_mon_an,
            ten,
            mo_ta,
            anh_dai_dien,
            calo,
            do_kho,
            thoi_gian_chuan_bi,
            thoi_gian_nau,
            diem_trung_binh,
            luot_xem
        FROM mon_an
        $where
        ORDER BY $orderBy
        LIMIT $perPage OFFSET $offset
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // =====================================
    // XỬ LÝ DỮ LIỆU TRẢ VỀ
    // =====================================
    foreach ($foods as &$food) {

        $food['id'] = (int) $food['ma_mon_an'];

        $food['image'] = food_image(
            $food['anh_dai_dien'],
            $food['ma_mon_an']
        );

        $food['cooking_time'] =
            (int) $food['thoi_gian_chuan_bi']
            + (int) $food['thoi_gian_nau'];

        $food['short_desc'] = mb_substr(
            $food['mo_ta'] ?? '',
            0,
            80,
            'UTF-8'
        ) . '...';

        $food['rating'] = number_format(
            (float) $food['diem_trung_binh'],
            1
        );
    }

    unset($food);

    // =====================================
    // TRẢ VỀ JSON
    // =====================================
    json_response([
        'success'    => true,
        'foods'      => $foods,
        'total'      => $total,
        'totalPages' => $totalPages,
        'page'       => $page,
    ]);

} catch (Throwable $e) {

    error_log('Lỗi lấy danh sách món: ' . $e->getMessage());

    json_response([
        'success' => false,
        'message' => 'Lỗi máy chủ'
    ], 500);
}

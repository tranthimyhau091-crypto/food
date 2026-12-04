<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message' => 'Chưa đăng nhập'], 401);
api_require_csrf();

try {
    $pdo = db();
    $userId = current_user_id();

    // 1. Lấy hồ sơ dị ứng
    $stmtP = $pdo->prepare("SELECT di_ung FROM ho_so_khau_vi WHERE ma_nguoi_dung = ?");
    $stmtP->execute([$userId]);
    $allergies = json_decode($stmtP->fetchColumn() ?: '[]', true);
    if (!is_array($allergies)) {
        $allergies = [];
    }

    $allergyKeywords = [];
    $allergyMap = [
        'hai_san'   => ['hải sản', 'tôm', 'cua', 'mực', 'cá', 'chả', 'nghêu', 'sò', 'ốc'],
        'dau_phong' => ['đậu phộng', 'lạc'],
        'sua'       => ['sữa', 'phô mai', 'bơ'],
        'trung'     => ['trứng'],
        'gluten'    => ['bột mì', 'bánh mì', 'mì', 'nui'],
        'dau_nanh'  => ['đậu nành', 'đậu hũ', 'tàu hũ']
    ];
    foreach ($allergies as $a) {
        if (is_string($a) && isset($allergyMap[$a])) {
            $allergyKeywords = array_merge($allergyKeywords, $allergyMap[$a]);
        }
    }

    // 2. Lấy mô tả món ăn từ thực đơn
    $stmt = $pdo->prepare("
        SELECT m.mo_ta
        FROM thuc_don_ai t JOIN mon_an m ON t.ma_mon_an = m.ma_mon_an
        WHERE t.ma_nguoi_dung = ?
    ");
    $stmt->execute([$userId]);
    $foods = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $ingredients = [];
    foreach ($foods as $mo_ta) {
        if (preg_match('/\[Nguyên liệu\]: (.*)/iu', (string) $mo_ta, $matches)) {
            $items = explode(',', $matches[1]);
            foreach ($items as $item) {
                $item = trim(mb_strtolower($item));
                if ($item === '') continue;

                // Bỏ qua nguyên liệu thuộc nhóm dị ứng
                $isAllergy = false;
                foreach ($allergyKeywords as $kw) {
                    if (str_contains($item, $kw)) {
                        $isAllergy = true;
                        break;
                    }
                }
                if ($isAllergy) continue;

                $ingredients[$item] = ($ingredients[$item] ?? 0) + 1;
            }
        }
    }

    // Lấy số người từ session (nếu chưa chọn thì mặc định là 1)
    $khauPhan = max(1, (int) ($_SESSION['khau_phan'] ?? 1));

    // 3. Xóa danh sách cũ & lưu danh sách mới vào DB
    $pdo->beginTransaction();
    $pdo->prepare("DELETE FROM danh_sach_di_cho WHERE ma_nguoi_dung = ?")->execute([$userId]);

    $insert = $pdo->prepare("INSERT INTO danh_sach_di_cho (ma_nguoi_dung, ten_nguyen_lieu, so_luong, ngay_tao) VALUES (?, ?, ?, CURDATE())");
    $count = 0;
    foreach ($ingredients as $name => $qty) {
        // TÍNH TOÁN LẠI SỐ LƯỢNG: Số lượng gốc * Số người
        $finalQty = $qty * $khauPhan;

        // Ghi định dạng: "x4" hoặc "x12"
        $soLuongText = "x" . $finalQty;

        $insert->execute([$userId, mb_convert_case($name, MB_CASE_TITLE, 'UTF-8'), $soLuongText]);
        $count++;
    }
    $pdo->commit();

    json_response([
        'success' => true,
        'message' => "Đã tạo danh sách đi chợ cho $khauPhan người (gồm $count nguyên liệu, đã tự động loại bỏ nguyên liệu gây dị ứng)!"
    ]);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['success' => false, 'message' => $e->getMessage()], 500);
}
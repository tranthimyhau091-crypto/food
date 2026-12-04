<?php
require __DIR__ . '/../includes/bootstrap.php';
api_require_csrf();

$userId = is_logged_in() ? current_user_id() : 0;
$data = json_input();
$tune = $data['tune'] ?? 'all';
$weather = $data['weather'] ?? 'binh_thuong'; // 'nong', 'lanh', 'mua'
$timeOfDay = (int) date('H'); // Giờ hiện tại

try {
    $pdo = db();

    // Lấy Hồ sơ
    $profile = null;
    if ($userId) {
        $stmt = $pdo->prepare("SELECT * FROM ho_so_khau_vi WHERE ma_nguoi_dung = ?");
        $stmt->execute([$userId]);
        $profile = $stmt->fetch();
    }

    // XỬ LÝ COLD-START (Người dùng mới)
    $userHasHistory = false;
    if ($userId) {
        // Kiểm tra xem người dùng đã có tương tác nào chưa
        $stmtHist = $pdo->prepare("SELECT COUNT(*) FROM onboarding_danh_gia WHERE ma_nguoi_dung = ?");
        $stmtHist->execute([$userId]);
        if ((int) $stmtHist->fetchColumn() > 0) {
            $userHasHistory = true;
        }
    }

    // Lấy món ăn
    $where = "trang_thai = 'da_duyet' AND ten NOT LIKE '%sốt%'";

    // Nếu là người dùng mới (Cold-start), ưu tiên lấy các món có lượt xem cao (Món phổ biến)
    if (!$userHasHistory) {
        $stmt = $pdo->prepare("SELECT * FROM mon_an WHERE $where ORDER BY luot_xem DESC LIMIT 20");
        $stmt->execute();
    } else {
        // Người dùng cũ: Lấy ngẫu nhiên 100 món để AI chấm điểm
        $stmt = $pdo->prepare("SELECT * FROM mon_an WHERE $where ORDER BY RAND() LIMIT 100");
        $stmt->execute();
    }
    $foods = $stmt->fetchAll();

    $results = [];
    foreach ($foods as $f) {
        $score = 50;
        $reasons = [];
        $tenMon = mb_strtolower($f['ten']);
        $moTa = mb_strtolower($f['mo_ta'] ?? '');

        // --- 1. PHÂN TÍCH NGỮ CẢNH (THỜI TIẾT & THỜI GIAN) ---
        if ($weather === 'lanh' || $weather === 'mua') {
            if (str_contains($tenMon, 'canh') || str_contains($tenMon, 'lẩu') || str_contains($tenMon, 'cháo') || str_contains($tenMon, 'súp')) {
                $score += 20;
                $reasons[] = "Thời tiết lạnh/mưa rất thích hợp ăn món nước ấm nóng.";
            }
        } elseif ($weather === 'nong') {
            if (str_contains($tenMon, 'salad') || str_contains($tenMon, 'gỏi') || str_contains($tenMon, 'chè')) {
                $score += 20;
                $reasons[] = "Thời tiết nóng bức, một món mát lạnh là lựa chọn hoàn hảo.";
            }
        }

        if ($timeOfDay >= 5 && $timeOfDay <= 10) {
            if ((int) $f['thoi_gian_nau'] <= 20) {
                $score += 15;
                $reasons[] = "Món nấu nhanh phù hợp cho buổi sáng bận rộn.";
            }
        } elseif ($timeOfDay >= 18) {
            if (str_contains($tenMon, 'kho') || str_contains($tenMon, 'nướng') || str_contains($tenMon, 'xào')) {
                $score += 15;
                $reasons[] = "Bữa tối cần nạp đủ năng lượng với món đậm đà.";
            }
        }

        // --- 2. TÍNH TOÁN DINH DƯỠNG & MỤC TIÊU ---
        if ($profile && $profile['muc_tieu_calo'] && $f['calo']) {
            if ($f['calo'] <= ($profile['muc_tieu_calo'] / 3)) {
                $score += 15;
                $reasons[] = "Lượng calo lý tưởng cho mục tiêu của bạn.";
            }
        }

        // --- 3. TINH CHỈNH (TUNING) ---
        if ($tune === 'spicy' && (str_contains($tenMon, 'cay') || str_contains($moTa, 'ớt'))) {
            $score += 25;
            $reasons[] = "Đậm vị cay nồng đúng gu của bạn.";
        }
        if ($tune === 'light' && (int) $f['calo'] <= 350) {
            $score += 25;
            $reasons[] = "Món thanh đạm, ít calo.";
        }

        $finalScore = min(99, max(10, $score + rand(-5, 5)));

        $results[] = [
            'id'    => $f['ma_mon_an'],
            'ten'   => $f['ten'],
            'image' => food_image($f['anh_dai_dien'] ?? '', $f['ma_mon_an']),
            'calo'  => $f['calo'] ?? 'N/A',
            'score' => $finalScore,
            'ly_do' => $reasons ? implode(' ', array_slice($reasons, 0, 2)) : 'Món ăn được đánh giá cao bởi cộng đồng.'
        ];
    }

    usort($results, fn($a, $b) => $b['score'] <=> $a['score']);
    json_response(['success' => true, 'foods' => array_slice($results, 0, 6)]);

} catch (Throwable $e) {
    json_response(['success' => false, 'message' => 'Lỗi AI: ' . $e->getMessage()], 500);
}
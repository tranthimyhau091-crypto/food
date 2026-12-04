<?php
require __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['reply' => 'Phương thức không được hỗ trợ.', 'foods' => []], 405);
}

api_require_csrf();

$data    = json_input();
$message = trim((string) ($data['message'] ?? ''));

if ($message === '') {
    json_response(['reply' => 'Bạn hãy nhập câu hỏi để FoodMatch hỗ trợ nhé!', 'foods' => []]);
}

$text = mb_strtolower($message);

// ============ 1. RAG BẢO QUẢN ============
if (str_contains($text, 'bảo quản')) {
    $ingredientQuery = trim(str_replace(
        ['bảo quản','cách','mẹo','làm sao','để','như thế nào','?','có','tôi'],
        '', $text
    ));
    $ingredientQuery = preg_replace('/\s+/u', ' ', $ingredientQuery);

    $advice = [
        'thịt bò' => 'Thịt bò nên chia nhỏ phần ăn, bọc kín và trữ đông 3-6 tháng. Rã đông bằng ngăn mát.',
        'thịt heo' => 'Thịt heo bọc kín trữ đông 4-6 tháng, hoặc ngăn mát 1-2 ngày. Không rửa trước khi cất ngăn đá.',
        'thịt gà'  => 'Thịt gà rửa sạch, thấm khô, chia phần bọc kín trữ đông tối đa 9 tháng.',
        'cá'       => 'Cá nên làm sạch ruột, mang, vảy, bọc kín trữ đông 3-6 tháng.',
        'tôm'      => 'Tôm rửa sạch, cắt râu, bọc kín trữ đông 3-6 tháng. Không rã đông bằng nước nóng.',
        'mực'      => 'Mực làm sạch túi mực, bọc kín trữ đông 3-4 tháng.',
        'hải sản'  => 'Hải sản tươi sống cần sơ chế sạch, bọc kín và trữ đông ngay.',
        'trứng'    => 'Trứng để ngăn mát tủ lạnh, KHÔNG rửa trước khi bảo quản.',
        'sữa'      => 'Sữa bảo quản ngăn mát. Sữa tươi mở nắp dùng trong 2-3 ngày.',
        'rau'      => 'Rau củ bọc kín hoặc cho vào túi giấy để ngăn mát. Không rửa trước khi bảo quản.',
        'cà chua'  => 'Cà chua sống để nhiệt độ phòng. Khi chín, bảo quản ngăn mát được 1 tuần.',
        'bánh mì'  => 'Bánh mì để nhiệt độ phòng 2-3 ngày. Muốn lâu hơn cho vào ngăn đá.',
        'cơm'      => 'Cơm nguội bảo quản ngăn mát, dùng trong 1-2 ngày. Không để ngoài quá 2 giờ.',
        'bún'      => 'Bún tươi bảo quản ngăn mát 1-2 ngày. Bún khô để nơi khô ráo.',
        'phở'      => 'Bánh phở tươi bọc kín ngăn mát dùng trong 2-3 ngày. Có thể trữ đông.',
    ];

    $reply = '';
    foreach ($advice as $key => $val) {
        if (($ingredientQuery !== '' && str_contains($ingredientQuery, $key)) || str_contains($text, $key)) {
            $reply = $val;
            break;
        }
    }

    if ($reply === '') {
        try {
            $nguyenLieu = false;
            if ($ingredientQuery !== '') {
                $stmt = db()->prepare("
                    SELECT n.ten, nh.ten AS nhom_ten, nh.ma_code
                    FROM nguyen_lieu n
                    JOIN nhom_nguyen_lieu nh ON n.ma_nhom_nguyen_lieu = nh.ma_nhom_nguyen_lieu
                    WHERE n.ten LIKE ? OR n.ten_khong_dau LIKE ?
                    LIMIT 1
                ");
                $stmt->execute(["%$ingredientQuery%", "%" . remove_accents($ingredientQuery) . "%"]);
                $nguyenLieu = $stmt->fetch();
            }

            if ($nguyenLieu) {
                $tenNL    = $nguyenLieu['ten'];
                $nhomTen  = $nguyenLieu['nhom_ten'];
                $nhomCode = $nguyenLieu['ma_code'];
                switch ($nhomCode) {
                    case 'thit':
                        $reply = "$tenNL thuộc nhóm Thịt. Chia nhỏ, bọc kín và trữ đông 3-6 tháng. Rã đông bằng ngăn mát.";
                        break;
                    case 'hai_san':
                    case 'ca':
                        $reply = "$tenNL thuộc nhóm Hải sản/Cá. Sơ chế sạch, bọc kín trữ đông ngay (3-6 tháng).";
                        break;
                    case 'rau_cu':
                        $reply = "$tenNL thuộc nhóm Rau củ. Bọc kín để ngăn mát. Không rửa trước khi bảo quản.";
                        break;
                    case 'tinh_bot':
                        $reply = "$tenNL thuộc nhóm Tinh bột. Bảo quản nơi khô ráo. Dạng tươi bọc kín ngăn mát 1-2 ngày.";
                        break;
                    case 'trung_sua':
                        $reply = "$tenNL thuộc nhóm Trứng/Sữa. Bảo quản ngăn mát. Trứng không nên rửa trước khi cất.";
                        break;
                    case 'trai_cay':
                        $reply = "$tenNL thuộc nhóm Trái cây. Trái chín bảo quản ngăn mát. Chuối, bơ để nhiệt độ phòng đến khi chín.";
                        break;
                    default:
                        $reply = "Để bảo quản $tenNL ($nhomTen), bọc kín và trữ ngăn mát/ngăn đông tùy loại.";
                }
            } else {
                $reply = 'Để bảo quản thực phẩm tươi sống, bạn nên sơ chế sạch, chia nhỏ khẩu phần, bọc kín và trữ đông. Rã đông bằng ngăn mát qua đêm.';
            }
        } catch (Throwable $e) {
            error_log('Lỗi tra cứu nhóm nguyên liệu: ' . $e->getMessage());
            $reply = 'Để bảo quản thực phẩm, bạn nên bọc kín và trữ trong ngăn mát hoặc ngăn đông tủ lạnh.';
        }
    }

    json_response(['reply' => $reply . "\n\n(Nguồn tham khảo: Viện Dinh dưỡng Quốc gia)", 'foods' => []]);
}

// ============ 2. NLU TÌM MÓN ============
try {
    $pdo = db();
    $where  = "trang_thai = 'da_duyet'";
    $params = [];

    // Regex giá rộng hơn: "100k", "dưới 50 nghìn", "tầm 30k"...
    if (preg_match('/(?:dưới|bé hơn|nhỏ hơn|tầm|khoảng)?\s*(\d{1,4})\s*(k|nghìn|ngàn|đ|vnd)/iu', $text, $m)) {
        $price = (int)$m[1];
        if (isset($m[2]) && in_array(mb_strtolower($m[2]), ['k','nghìn','ngàn'])) {
            $price *= 1000;
        }
        $where .= " AND (chi_phi_uoc_tinh <= ? OR chi_phi_uoc_tinh IS NULL)";
        $params[] = $price;
    }

    // SỬA: ma_loai_mon đúng theo schema loai_mon
    //   1 = Món chính, 5 = Món chay, 6 = Món nước, 7 = Món chiên, 8 = Salad/Gỏi
    if (str_contains($text, 'món nước') || str_contains($text, 'trời mưa')
        || str_contains($text, 'trời lạnh') || str_contains($text, 'canh')
        || str_contains($text, 'cháo') || str_contains($text, 'súp')) {
        $where .= " AND ma_loai_mon = 6";
    } elseif (str_contains($text, 'món mát') || str_contains($text, 'trời nóng')
        || str_contains($text, 'salad') || str_contains($text, 'gỏi')) {
        $where .= " AND (ten LIKE '%salad%' OR ten LIKE '%gỏi%' OR ma_loai_mon = 8)";
    } elseif (str_contains($text, 'món chay') || str_contains($text, 'ăn chay')) {
        $where .= " AND ma_loai_mon = 5";
    }

    // Stopwords + từ khóa
    $cleanText = preg_replace('/(?:dưới|bé hơn|nhỏ hơn|tầm|khoảng)?\s*\d{1,4}\s*(k|nghìn|ngàn|đ|vnd)/iu', '', $text);
    $stopWords = ['tôi','muốn','tìm','cho','mình','bạn','có','những','các','món','ăn','là','gì','nào','hãy','giúp','với','của','về','trời','mưa','quá','đang','lạnh','nóng','và','hoặc'];

    preg_match_all('/[0-9A-Za-zÀ-ỹ]+/u', $cleanText, $matches);
    $keywords = array_values(array_unique(array_filter(
        $matches[0],
        static fn ($w) => !in_array($w, $stopWords, true) && mb_strlen($w) > 1
    )));

    if ($keywords) {
        $conditions = [];
        foreach ($keywords as $word) {
            $conditions[] = '(ten LIKE ? OR ten_khong_dau LIKE ?)';
            $params[] = '%' . $word . '%';
            $params[] = '%' . remove_accents($word) . '%';
        }
        $where .= ' AND (' . implode(' OR ', $conditions) . ')';
    }

    $sql = "SELECT ma_mon_an, ten, anh_dai_dien, mo_ta, calo, do_kho, thoi_gian_chuan_bi, thoi_gian_nau
            FROM mon_an WHERE $where LIMIT 5";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();

    if (!$results) {
        json_response(['reply' => 'Mình chưa tìm thấy món ăn nào phù hợp với yêu cầu của bạn.', 'foods' => []]);
    }

    $foods = [];
    foreach ($results as $food) {
        $foods[] = [
            'id'           => (int)$food['ma_mon_an'],
            'name'         => $food['ten'],
            'image'        => food_image($food['anh_dai_dien'] ?? null, $food['ma_mon_an']),
            'description'  => $food['mo_ta'] ?: 'Chưa có mô tả.',
            'calo'         => $food['calo'],
            'difficulty'   => $food['do_kho'],
            'cooking_time' => (int)$food['thoi_gian_chuan_bi'] + (int)$food['thoi_gian_nau'],
        ];
    }

    json_response(['reply' => 'Dựa vào yêu cầu của bạn, mình gợi ý các món sau:', 'foods' => $foods]);
} catch (Throwable $e) {
    error_log('Lỗi Chatbot: ' . $e->getMessage());
    // SỬA: không lộ lỗi DB ra client
    json_response(['reply' => 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau.', 'foods' => []], 500);
}
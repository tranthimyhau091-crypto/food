<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['success' => false, 'message' => 'Cần đăng nhập'], 401);
api_require_csrf();

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    json_response(['success' => false, 'message' => 'Vui lòng tải lên một bức ảnh.']);
}

try {
    $pdo = db();
    
    // 1. LẤY TÊN FILE ẢNH ĐỂ "NHẬN DIỆN"
    $fileName = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
    // Đổi gạch dưới, gạch ngang thành khoảng trắng (VD: pho_bo -> pho bo)
    $keyword = str_replace(['_', '-'], ' ', $fileName);
    // Bỏ dấu tiếng Việt để dễ tìm kiếm
    $keywordNoAccent = remove_accents($keyword); 

    // 2. TÌM MÓN ĂN TRONG DATABASE KHỚP VỚI TÊN FILE
    $stmt = $pdo->prepare("SELECT * FROM mon_an WHERE ten_khong_dau LIKE ? LIMIT 1");
    $stmt->execute(["%$keywordNoAccent%"]);
    $food = $stmt->fetch();

    $ingredients = [];
    $suggestions = [];
    $total = ['calo' => 0, 'dam' => 0, 'beo' => 0, 'bot' => 0];

    if ($food) {
        // NẾU TÌM THẤY MÓN ĂN KHỚP VỚI TÊN FILE
        $total['calo'] = $food['calo'] ?? rand(200, 500);
        $total['dam'] = $food['dam'] ?? rand(10, 30);
        $total['beo'] = $food['chat_beo'] ?? rand(5, 20);
        $total['bot'] = $food['tinh_bot'] ?? rand(30, 60);

        $ingredients[] = [
            'ten' => $food['ten'],
            'khoi_luong' => rand(200, 400),
            'calo' => $total['calo'],
            'do_tin_cay' => rand(95, 99)
        ];

        // Lấy thêm nguyên liệu của món này (nếu có) để hiển thị cho sinh động
        if (preg_match('/\[Nguyên liệu\]: (.*)/iu', $food['mo_ta'], $matches)) {
            $ings = explode(',', $matches[1]);
            foreach (array_slice($ings, 0, 3) as $ing) {
                $ingredients[] = [
                    'ten' => trim($ing),
                    'khoi_luong' => rand(50, 150),
                    'calo' => rand(20, 80),
                    'do_tin_cay' => rand(85, 95)
                ];
            }
        }

        // Gợi ý thêm 2 món cùng loại
        $stmtM = $pdo->prepare("SELECT ma_mon_an, ten, anh_dai_dien FROM mon_an WHERE ma_loai_mon = ? AND ma_mon_an != ? LIMIT 2");
        $stmtM->execute([$food['ma_loai_mon'], $food['ma_mon_an']]);
        $suggestions = $stmtM->fetchAll();

    } else {
        // NẾU TÊN FILE KHÔNG KHỚP MÓN NÀO (Fallback)
        // Lấy ngẫu nhiên 1 món để demo
        $food = $pdo->query("SELECT * FROM mon_an ORDER BY RAND() LIMIT 1")->fetch();
        if ($food) {
            $total['calo'] = $food['calo'] ?? 300;
            $ingredients[] = [
                'ten' => $food['ten'] . " (Đoán từ ảnh)",
                'khoi_luong' => 250,
                'calo' => $total['calo'],
                'do_tin_cay' => rand(70, 85)
            ];
        }
        
        $suggestions = $pdo->query("SELECT ma_mon_an, ten, anh_dai_dien FROM mon_an ORDER BY RAND() LIMIT 2")->fetchAll();
    }

    foreach ($suggestions as &$s) {
        $s['anh'] = food_image($s['anh_dai_dien'], $s['ma_mon_an']);
    }

    // Giả lập thời gian AI đang suy nghĩ (1 giây)
    sleep(1);

    json_response([
        'success' => true,
        'ingredients' => $ingredients,
        'total' => $total,
        'suggestions' => $suggestions
    ]);

} catch (Throwable $e) {
    json_response(['success' => false, 'message' => 'Lỗi DB: ' . $e->getMessage()]);
}
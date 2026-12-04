<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_admin()) json_response(['message'=>'Không có quyền'], 403);
api_require_csrf();

try {
    $pdo = db();
    $startTime = microtime(true);

    // ========================================================
    // 1. THU THẬP VÀ CHUẨN BỊ DỮ LIỆU MÓN ĂN (FOOD VECTORS)
    // ========================================================
    $foods = $pdo->query("SELECT ma_mon_an, ten, mo_ta, diet_tags FROM mon_an WHERE trang_thai = 'da_duyet'")->fetchAll();
    
    $pdo->beginTransaction();
    $pdo->exec("DELETE FROM food_vectors"); // Xóa cũ làm mới
    $stmtFoodVec = $pdo->prepare("INSERT INTO food_vectors (ma_mon_an, vector_data) VALUES (?, ?)");

    $foodVectors = []; // Lưu tạm để dùng cho User Vector

    foreach ($foods as $f) {
        // Trích xuất đặc trưng: Tên (quan trọng nhất) + Mô tả + Tags
        $text = mb_strtolower($f['ten'] . ' ' . $f['ten'] . ' ' . $f['mo_ta'] . ' ' . $f['diet_tags']);
        $words = preg_split('/[^\p{L}\p{N}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        
        // Đếm tần suất từ (TF)
        $tf = array_count_values($words);
        
        // Chuẩn hóa Vector (L2 Norm) để tính Cosine
        $norm = 0;
        foreach ($tf as $w => $c) { $norm += ($c * $c); }
        $norm = sqrt($norm) ?: 1;
        
        $vector = [];
        foreach ($tf as $w => $c) {
            if (mb_strlen($w) > 1) { // Bỏ từ 1 ký tự
                $vector[$w] = round($c / $norm, 4); // Trọng số chuẩn hóa
            }
        }
        
        $jsonVec = json_encode($vector, JSON_UNESCAPED_UNICODE);
        $stmtFoodVec->execute([$f['ma_mon_an'], $jsonVec]);
        $foodVectors[$f['ma_mon_an']] = $vector;
    }

    // ========================================================
    // 2. XÂY DỰNG HỒ SƠ NGƯỜI DÙNG (USER VECTORS)
    // ========================================================
    // Chỉ lấy những user ĐỒNG Ý cá nhân hóa (cho_phep_ca_nhan_hoa = 1)
    $users = $pdo->query("SELECT ma_nguoi_dung FROM ho_so_khau_vi WHERE cho_phep_ca_nhan_hoa = 1")->fetchAll();
    $pdo->exec("DELETE FROM user_vectors");
    $stmtUserVec = $pdo->prepare("INSERT INTO user_vectors (ma_nguoi_dung, vector_data) VALUES (?, ?)");

    foreach ($users as $u) {
        $userId = $u['ma_nguoi_dung'];
        $userVector = [];

        // Tín hiệu 1: Lịch sử xem món ăn (Hành vi ngầm)
        $views = $pdo->prepare("SELECT ma_mon_an FROM lich_su_xem WHERE ma_nguoi_dung = ? LIMIT 20");
        $views->execute([$userId]);
        foreach ($views->fetchAll(PDO::FETCH_COLUMN) as $foodId) {
            if (isset($foodVectors[$foodId])) {
                foreach ($foodVectors[$foodId] as $w => $c) {
                    $userVector[$w] = ($userVector[$w] ?? 0) + ($c * 0.5); // Trọng số xem = 0.5
                }
            }
        }

        // Tín hiệu 2: Đánh giá Thích / Đã ăn (Hành vi chủ động)
        $likes = $pdo->prepare("SELECT ma_mon_an FROM phan_hoi_goi_y WHERE ma_nguoi_dung = ? AND hanh_dong IN ('like', 'eaten') LIMIT 20");
        $likes->execute([$userId]);
        foreach ($likes->fetchAll(PDO::FETCH_COLUMN) as $foodId) {
            if (isset($foodVectors[$foodId])) {
                foreach ($foodVectors[$foodId] as $w => $c) {
                    $userVector[$w] = ($userVector[$w] ?? 0) + ($c * 1.5); // Trọng số thích = 1.5
                }
            }
        }

        // Tín hiệu 3: Từ khóa tìm kiếm
        $searches = $pdo->prepare("SELECT keyword FROM search_logs WHERE user_id = ? LIMIT 10");
        $searches->execute([$userId]);
        foreach ($searches->fetchAll(PDO::FETCH_COLUMN) as $kw) {
            $kw = mb_strtolower(trim($kw));
            if ($kw) $userVector[$kw] = ($userVector[$kw] ?? 0) + 2.0; // Trọng số tìm kiếm = 2.0
        }

        // Chuẩn hóa User Vector
        if (!empty($userVector)) {
            $norm = 0;
            foreach ($userVector as $w => $c) { $norm += ($c * $c); }
            $norm = sqrt($norm) ?: 1;
            foreach ($userVector as $w => $c) {
                $userVector[$w] = round($c / $norm, 4);
            }
            $stmtUserVec->execute([$userId, json_encode($userVector, JSON_UNESCAPED_UNICODE)]);
        }
    }

    $pdo->commit();
    $execTime = round(microtime(true) - $startTime, 2);
    
    ai_log("Chạy Pipeline AI", "Đã xử lý " . count($foods) . " món ăn và " . count($users) . " user trong $execTime giây.");
    json_response(['success' => true, 'message' => "Đã chạy xong tiến trình ngầm! (Thời gian: {$execTime}s)"]);

} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log('Lỗi Pipeline: ' . $e->getMessage());
    json_response(['success' => false, 'message' => 'Lỗi chạy ngầm: ' . $e->getMessage()], 500);
}
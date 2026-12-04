<?php
require __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['message' => 'Phương thức không được hỗ trợ.'], 405);
}

if (!is_logged_in()) {
    json_response(['message' => 'Vui lòng đăng nhập để đánh giá.'], 401);
}

api_require_csrf();
$data = json_input();

if (!isset($data['food_id'], $data['rating']) || !is_numeric($data['food_id']) || !is_numeric($data['rating'])) {
    json_response(['message' => 'Dữ liệu không hợp lệ.'], 400);
}

$foodId = (int) $data['food_id'];
$rating = (int) $data['rating'];

if ($foodId <= 0 || $rating < 1 || $rating > 5) {
    json_response(['message' => 'Điểm đánh giá phải từ 1-5 sao.'], 400);
}

try {
    $pdo = db();
    
    $stmt = $pdo->prepare('SELECT ma_mon_an FROM mon_an WHERE ma_mon_an = ?');
    $stmt->execute([$foodId]);
    if (!$stmt->fetch()) {
        json_response(['message' => 'Không tìm thấy món ăn.'], 404);
    }

    $stmt = $pdo->prepare('SELECT ma_danh_gia FROM danh_gia WHERE ma_nguoi_dung = ? AND ma_mon_an = ?');
    $stmt->execute([current_user_id(), $foodId]);
    $existing = $stmt->fetch();

    if ($existing) {
        $pdo->prepare('UPDATE danh_gia SET so_sao = ? WHERE ma_danh_gia = ?')->execute([$rating, $existing['ma_danh_gia']]);
    } else {
        $pdo->prepare('INSERT INTO danh_gia (ma_nguoi_dung, loai_doi_tuong, ma_mon_an, so_sao) VALUES (?, "mon_an", ?, ?)')
            ->execute([current_user_id(), $foodId, $rating]);
    }

    json_response(['message' => 'Đánh giá thành công!']);
} catch (Throwable $e) {
    error_log('Lỗi: ' . $e->getMessage());
    json_response(['message' => 'Không thể lưu đánh giá.'], 500);
}
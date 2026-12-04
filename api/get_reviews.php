<?php
require __DIR__ . '/../includes/bootstrap.php';

$foodId = (int)($_GET['food_id'] ?? 0);

try {
    $pdo = db();
    $sql = "SELECT d.ma_danh_gia, d.so_sao, d.noi_dung, d.so_huu_ich, d.ngay_tao, n.ho_ten 
            FROM danh_gia d 
            JOIN nguoi_dung n ON d.ma_nguoi_dung = n.ma_nguoi_dung 
            WHERE d.ma_mon_an = ? 
            ORDER BY d.ngay_tao DESC LIMIT 20";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$foodId]);
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Trả về mảng rỗng nếu không có đánh giá nào, tránh lỗi null
    json_response($reviews ? $reviews : []);
} catch (Throwable $e) {
    // Trả về lỗi chi tiết để dễ debug nếu có
    json_response(['error' => 'Lỗi DB: ' . $e->getMessage()], 500);
}
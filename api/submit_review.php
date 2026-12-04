<?php
// Bật hiển thị lỗi để dễ debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message' => 'Vui lòng đăng nhập'], 401);
api_require_csrf();
$data = json_input();

$foodId = (int) ($data['food_id'] ?? 0);
$rating = (int) ($data['rating'] ?? 0);
$noiDung = trim((string) ($data['noi_dung'] ?? ''));

if ($rating < 1 || $rating > 5 || $foodId <= 0) {
    json_response(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
}

try {
    $pdo = db();
    $userId = current_user_id();

    $pdo->beginTransaction();

    // 1. Lưu hoặc cập nhật đánh giá
    $stmt = $pdo->prepare("SELECT ma_danh_gia FROM danh_gia WHERE ma_nguoi_dung = ? AND loai_doi_tuong = 'mon_an' AND ma_mon_an = ?");
    $stmt->execute([$userId, $foodId]);
    $existing = $stmt->fetch();

    if ($existing) {
        $pdo->prepare("UPDATE danh_gia SET so_sao = ?, noi_dung = ? WHERE ma_danh_gia = ?")
            ->execute([$rating, $noiDung, $existing['ma_danh_gia']]);
        $msg = 'Đã cập nhật đánh giá!';
    } else {
        $pdo->prepare("INSERT INTO danh_gia (ma_nguoi_dung, loai_doi_tuong, ma_mon_an, so_sao, noi_dung) VALUES (?, 'mon_an', ?, ?, ?)")
            ->execute([$userId, $foodId, $rating, $noiDung]);
        $msg = 'Đánh giá thành công!';
    }

    // 2. Tính lại điểm trung bình và tổng số đánh giá
    $stmtAvg = $pdo->prepare("SELECT AVG(so_sao) as avg_rating, COUNT(*) as total FROM danh_gia WHERE ma_mon_an = ?");
    $stmtAvg->execute([$foodId]);
    $avgData = $stmtAvg->fetch();

    $diemTB = round((float) ($avgData['avg_rating'] ?? 0), 1);
    $tongDanhGia = (int) ($avgData['total'] ?? 0);

    // 3. Cập nhật vào bảng mon_an
    $pdo->prepare("UPDATE mon_an SET diem_trung_binh = ?, so_luot_danh_gia = ? WHERE ma_mon_an = ?")
        ->execute([$diemTB, $tongDanhGia, $foodId]);

    $pdo->commit();

    json_response(['success' => true, 'message' => $msg]);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['success' => false, 'message' => 'Lỗi DB: ' . $e->getMessage()], 500);
}
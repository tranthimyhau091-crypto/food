<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message' => 'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();

$foodId    = (int) ($data['food_id'] ?? 0);
$action    = $data['action'] ?? '';
$bannedIng = $data['banned_ingredient'] ?? null;

try {
    $pdo = db();
    if ($action === 'eaten') {
        if ($foodId <= 0) {
            json_response(['success' => false, 'message' => 'Món ăn không hợp lệ'], 400);
        }

        // Lấy calo của món, nếu bị NULL hoặc <= 0 thì gán mặc định 300 kcal
        $stmtCalo = $pdo->prepare("SELECT calo FROM mon_an WHERE ma_mon_an = ?");
        $stmtCalo->execute([$foodId]);
        $calo = (int) $stmtCalo->fetchColumn();
        if ($calo <= 0) {
            $calo = 300;
        }

        // Ghi nhận vào nhật ký ăn uống để tính calo ngày
        $pdo->prepare("INSERT INTO nhat_ky_an_uong (ma_nguoi_dung, ma_mon_an, ngay_an) VALUES (?, ?, CURDATE())")
            ->execute([current_user_id(), $foodId]);

        // Cập nhật lại calo vào bảng món ăn nếu đang bị NULL
        $pdo->prepare("UPDATE mon_an SET calo = ? WHERE ma_mon_an = ? AND calo IS NULL")
            ->execute([$calo, $foodId]);

        json_response(['success' => true, 'message' => "Đã ghi nhận bạn ăn món này ($calo kcal)!"]);
    } else {
        $pdo->prepare("INSERT INTO phan_hoi_goi_y (ma_nguoi_dung, ma_mon_an, hanh_dong, nguyen_lieu_ban) VALUES (?, ?, ?, ?)")
            ->execute([current_user_id(), $foodId, $action, $bannedIng]);
        json_response(['success' => true, 'message' => 'AI đã ghi nhận phản hồi của bạn!']);
    }
} catch (Throwable $e) {
    error_log('Lỗi feedback.php: ' . $e->getMessage());
    // In ra lỗi chi tiết để dễ debug
    json_response(['success' => false, 'message' => 'Lỗi DB: ' . $e->getMessage()], 500);
}
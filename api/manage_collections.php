<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message' => 'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();
$action = $data['action'] ?? '';

try {
    $pdo = db();
    $userId = current_user_id();

    if ($action === 'create') {
        $ten = trim($data['ten'] ?? '');
        if ($ten === '') json_response(['success' => false, 'message' => 'Tên không được để trống']);
        $pdo->prepare("INSERT INTO bo_suu_tap (ma_nguoi_dung, ten_bo_suu_tap) VALUES (?, ?)")->execute([$userId, $ten]);
        json_response(['success' => true, 'message' => 'Đã tạo bộ sưu tập!']);
    } elseif ($action === 'add_food') {
        $maBo = (int) ($data['ma_bo_suu_tap'] ?? 0);
        $maMon = (int) ($data['ma_mon_an'] ?? 0);
        if ($maBo <= 0 || $maMon <= 0) {
            json_response(['success' => false, 'message' => 'Thiếu thông tin bộ sưu tập hoặc món ăn'], 400);
        }

        // Check quyền sở hữu
        $stmt = $pdo->prepare("SELECT 1 FROM bo_suu_tap WHERE ma_bo_suu_tap = ? AND ma_nguoi_dung = ?");
        $stmt->execute([$maBo, $userId]);
        if (!$stmt->fetch()) json_response(['success' => false, 'message' => 'Không có quyền truy cập']);

        // Đã đổi tên bảng thành bo_suu_tap_mon
        $pdo->prepare("INSERT IGNORE INTO bo_suu_tap_mon (ma_bo_suu_tap, ma_mon_an) VALUES (?, ?)")->execute([$maBo, $maMon]);
        json_response(['success' => true, 'message' => 'Đã thêm món vào bộ sưu tập!']);
    } elseif ($action === 'share') {
        $maBo = (int) ($data['ma_bo_suu_tap'] ?? 0);
        if ($maBo <= 0) {
            json_response(['success' => false, 'message' => 'Thiếu thông tin bộ sưu tập'], 400);
        }

        $code = strtoupper(substr(md5(uniqid((string) microtime(true), true)), 0, 10));
        $stmt = $pdo->prepare("UPDATE bo_suu_tap SET ma_chia_se = ?, trang_thai = 'cong_khai' WHERE ma_bo_suu_tap = ? AND ma_nguoi_dung = ?");
        $stmt->execute([$code, $maBo, $userId]);
        if ($stmt->rowCount() === 0) {
            json_response(['success' => false, 'message' => 'Không tìm thấy bộ sưu tập hoặc không có quyền truy cập'], 404);
        }
        json_response(['success' => true, 'url' => absolute_url('shared_collection.php?code=' . $code)]);
    } else {
        json_response(['success' => false, 'message' => 'Hành động không hợp lệ'], 400);
    }
} catch (Throwable $e) {
    json_response(['success' => false, 'message' => $e->getMessage()], 500);
}
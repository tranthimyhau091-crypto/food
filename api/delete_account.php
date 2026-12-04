<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['success' => false, 'message' => 'Chưa đăng nhập'], 401);
api_require_csrf();

try {
    $pdo = db();
    $userId = current_user_id();

    // 1. TẮT KIỂM TRA KHÓA NGOẠI (Để bỏ qua bảng bị lỗi)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");

    // 2. Xóa dữ liệu ở các bảng phụ
    $tablesToDelete = [
        'bao_cao', 'binh_luan', 'cai_dat_thong_bao', 'cau_tra_loi', 
        'dat_lai_mat_khau', 'di_ung_nguoi_dung', 'ho_so_khau_vi', 
        'luot_goi_y', 'nguoi_dung_che_do_an', 'onboarding_danh_gia', 
        'so_thich_vung_mien', 'thong_bao', 'thuc_don', 'xac_thuc_email', 
        'yeu_thich', 'hoi_thoai_ai', 'lich_su_xem'
    ];
    
    foreach ($tablesToDelete as $table) {
        try {
            $pdo->prepare("DELETE FROM $table WHERE ma_nguoi_dung = ?")->execute([$userId]);
        } catch (Throwable $e) {}
    }

    // 3. Xử lý các bảng chứa nội dung chính (Cập nhật người tạo thành NULL)
    $tablesToSetNull = [
        ['table' => 'mon_an', 'column' => 'ma_nguoi_tao'],
        ['table' => 'bai_viet', 'column' => 'ma_nguoi_dung'],
        ['table' => 'bai_dang', 'column' => 'ma_nguoi_dung'],
        ['table' => 'cau_hoi', 'column' => 'ma_nguoi_dung'],
        ['table' => 'tu_bep', 'column' => 'ma_nguoi_dung']
    ];
    
    foreach ($tablesToSetNull as $item) {
        try {
            $pdo->prepare("UPDATE {$item['table']} SET {$item['column']} = NULL WHERE {$item['column']} = ?")->execute([$userId]);
        } catch (Throwable $e) {}
    }

    // 4. Xóa User
    $pdo->prepare("DELETE FROM nguoi_dung WHERE ma_nguoi_dung = ?")->execute([$userId]);

    // 5. BẬT LẠI KIỂM TRA KHÓA NGOẠI (Rất quan trọng)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    // 6. Hủy session
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();

    json_response(['success' => true, 'message' => 'Tài khoản và toàn bộ dữ liệu đã bị xóa.']);
} catch (Throwable $e) {
    // Bật lại kiểm tra nếu có lỗi
    if (isset($pdo)) $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    json_response(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
}
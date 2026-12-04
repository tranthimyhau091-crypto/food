<?php
require __DIR__ . '/../includes/bootstrap.php';

if (!is_logged_in()) {
    json_response(['success' => false, 'message' => 'Chưa đăng nhập'], 401);
}

api_require_csrf();
$data = json_input();

$oldPass = (string) ($data['old_password'] ?? '');
$newPass = (string) ($data['new_password'] ?? '');
$confirm = (string) ($data['confirm_password'] ?? '');

// ============ VALIDATE INPUT ============
if ($oldPass === '') {
    json_response(['success' => false, 'message' => 'Vui lòng nhập mật khẩu hiện tại']);
}
if (strlen($newPass) < 8) {
    json_response(['success' => false, 'message' => 'Mật khẩu mới phải từ 8 ký tự']);
}
if ($newPass !== $confirm) {
    json_response(['success' => false, 'message' => 'Xác nhận mật khẩu không khớp']);
}
if ($newPass === $oldPass) {
    json_response(['success' => false, 'message' => 'Mật khẩu mới phải khác mật khẩu cũ']);
}

try {
    $pdo = db();

    // ============ LẤY USER HIỆN TẠI ============
    $stmt = $pdo->prepare("SELECT mat_khau_ma_hoa FROM nguoi_dung WHERE ma_nguoi_dung = ?");
    $stmt->execute([current_user_id()]);
    $user = $stmt->fetch();

    if (!$user) {
        json_response(['success' => false, 'message' => 'Không tìm thấy tài khoản'], 404);
    }

    // ============ KIỂM TRA TÀI KHOẢN CHƯA CÓ MẬT KHẨU ============
    if (empty($user['mat_khau_ma_hoa'])) {
        json_response([
            'success' => false,
            'message' => 'Tài khoản này chưa có mật khẩu (đăng nhập bằng Google hoặc là tài khoản mẫu chưa kích hoạt). '
                       . 'Vui lòng dùng chức năng "Quên mật khẩu" để tạo mật khẩu mới.'
        ], 400);
    }

    // ============ XÁC THỰC MẬT KHẨU CŨ ============
    if (!verify_password($oldPass, $user['mat_khau_ma_hoa'])) {
        json_response(['success' => false, 'message' => 'Mật khẩu hiện tại không đúng']);
    }

    // ============ CẬP NHẬT MẬT KHẨU MỚI ============
    $newHash = password_hash($newPass, PASSWORD_DEFAULT);

    $pdo->prepare("UPDATE nguoi_dung SET mat_khau_ma_hoa = ? WHERE ma_nguoi_dung = ?")
        ->execute([$newHash, current_user_id()]);

    // ============ GHI LOG (nếu có bảng) ============
    try {
        $pdo->prepare("INSERT INTO nhat_ky_he_thong (loai_log, noi_dung) VALUES ('bao_mat', ?)")
            ->execute(["User #" . current_user_id() . " đổi mật khẩu"]);
    } catch (Throwable $e) {
        // Không có bảng thì bỏ qua
    }

    json_response([
        'success' => true,
        'message' => 'Đổi mật khẩu thành công! Hãy ghi nhớ mật khẩu mới.'
    ]);

} catch (Throwable $e) {
    // Ghi log chi tiết để dễ debug
    error_log('[change_password] ' . $e->getMessage()
            . ' | File: ' . $e->getFile()
            . ' | Line: ' . $e->getLine());

    // Trả lỗi chi tiết khi đang dev (XAMPP) – tắt khi lên production
    $detail = (config('base_url') === '/foodmatch') ? ' – ' . $e->getMessage() : '';

    json_response([
        'success' => false,
        'message' => 'Lỗi hệ thống' . $detail
    ], 500);
}
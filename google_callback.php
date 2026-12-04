<?php
require __DIR__ . '/includes/bootstrap.php';

function finish_google_login(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']  = (int) $user['ma_nguoi_dung'];
    $_SESSION['username'] = $user['ho_ten'] ?: $user['email'];
    $_SESSION['role']     = $user['vai_tro'];
    unset($_SESSION['google_state']);
    redirect('index.php');
}

function fail(string $msg): void
{
    $_SESSION['google_error'] = $msg;
    unset($_SESSION['google_state']);
    redirect('login.php');
}

// 1. Kiểm tra state chống CSRF
$state = (string) ($_GET['state'] ?? '');
if (empty($_SESSION['google_state']) || !hash_equals($_SESSION['google_state'], $state)) {
    fail('Phiên xác thực Google không hợp lệ. Vui lòng thử lại.');
}

$code  = (string) ($_GET['code'] ?? '');
$error = (string) ($_GET['error'] ?? '');
if ($error !== '' || $code === '') {
    fail('Bạn đã huỷ đăng nhập Google hoặc có lỗi xảy ra.');
}

// 2. Đổi code -> access token
$tokenData = google_exchange_code($code);
if (!$tokenData) {
    fail('Không thể xác thực với Google. Vui lòng thử lại.');
}

// 3. Lấy thông tin người dùng
$info = google_get_user_info($tokenData['access_token']);
if (!$info || empty($info['email'])) {
    fail('Không lấy được thông tin từ Google.');
}

$googleId      = (string) $info['sub'];
$email         = (string) $info['email'];
$hoTen         = (string) ($info['name'] ?? '');
$avatar        = (string) ($info['picture'] ?? '');

try {
    $pdo = db();

    // 4. Ưu tiên tìm theo google_id
    $stmt = $pdo->prepare('SELECT * FROM nguoi_dung WHERE google_id = ?');
    $stmt->execute([$googleId]);
    $user = $stmt->fetch();

    if ($user && $user['trang_thai'] === 'bi_khoa') {
        fail('Tài khoản đã bị khóa.');
    }

    if (!$user) {
        // 5. Tìm theo email (nếu đã đăng ký bằng email trước đó)
        $stmt = $pdo->prepare('SELECT * FROM nguoi_dung WHERE email = ?');
        $stmt->execute([$email]);
        $existing = $stmt->fetch();

        if ($existing) {
            if ($existing['trang_thai'] === 'bi_khoa') {
                fail('Tài khoản đã bị khóa.');
            }

            // Liên kết tài khoản có sẵn với Google
            $pdo->prepare(
                'UPDATE nguoi_dung
                 SET google_id = ?, email_da_xac_thuc = 1,
                     anh_dai_dien = COALESCE(NULLIF(anh_dai_dien, ""), ?),
                     ho_ten = COALESCE(NULLIF(ho_ten, ""), ?),
                     trang_thai = CASE WHEN trang_thai = "cho_xac_thuc" THEN "hoat_dong" ELSE trang_thai END
                 WHERE ma_nguoi_dung = ?'
            )->execute([$googleId, $avatar ?: null, $hoTen, $existing['ma_nguoi_dung']]);

            $stmt = $pdo->prepare('SELECT * FROM nguoi_dung WHERE ma_nguoi_dung = ?');
            $stmt->execute([$existing['ma_nguoi_dung']]);
            $user = $stmt->fetch();
        } else {
            // 6. Tạo mới hoàn toàn bằng Google (Mật khẩu NULL, đã xác thực)
            $pdo->prepare(
                'INSERT INTO nguoi_dung
                    (ho_ten, email, google_id, mat_khau_ma_hoa, anh_dai_dien,
                     vai_tro, trang_thai, email_da_xac_thuc,
                     dong_y_dieu_khoan, dong_y_du_lieu_ca_nhan, dong_y_ca_nhan_hoa)
                 VALUES (?, ?, ?, NULL, ?, "thanh_vien", "hoat_dong", 1, 1, 1, 1)'
            )->execute([
                $hoTen ?: $email, $email, $googleId, $avatar ?: null,
            ]);

            $userId = (int) $pdo->lastInsertId();
            $stmt = $pdo->prepare('SELECT * FROM nguoi_dung WHERE ma_nguoi_dung = ?');
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
        }
    }

    if (!$user) {
        fail('Không thể tạo hoặc tìm tài khoản từ Google.');
    }

    finish_google_login($user);

} catch (Throwable $e) {
    error_log('Lỗi Google callback: ' . $e->getMessage());
    fail('Không thể hoàn tất đăng nhập Google. Vui lòng thử lại.');
}
<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) redirect('index.php');

$error = null;
$success = null;
$verifyLink = null;
$old = ['ho_ten' => '', 'email' => '', 'so_dien_thoai' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['ho_ten']        = trim((string) ($_POST['ho_ten'] ?? ''));
    $old['email']         = trim((string) ($_POST['email'] ?? ''));
    $old['so_dien_thoai'] = trim((string) ($_POST['so_dien_thoai'] ?? ''));

    $hoTen    = $old['ho_ten'];
    $email    = $old['email'];
    $sdt      = $old['so_dien_thoai'];
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm_password'] ?? '');

    $agreeTerms = !empty($_POST['dong_y_dieu_khoan']);
    $agreeData  = !empty($_POST['dong_y_du_lieu_ca_nhan']);
    $agreePers  = !empty($_POST['dong_y_ca_nhan_hoa']);

    if (!csrf_valid()) {
        $error = 'Phiên làm việc đã hết hạn. Hãy tải lại trang và thử lại.';
    } elseif ($hoTen === '' || $email === '' || $password === '') {
        $error = 'Vui lòng nhập đầy đủ họ tên, email và mật khẩu.';
    } elseif (mb_strlen($hoTen) < 2 || mb_strlen($hoTen) > 150) {
        $error = 'Họ tên phải từ 2 đến 150 ký tự.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không hợp lệ.';
    } elseif ($sdt !== '' && !preg_match('/^(0|\+84)[0-9]{8,10}$/', preg_replace('/[\s\-\.]/', '', $sdt))) {
        $error = 'Số điện thoại không hợp lệ (VD: 0912345678).';
    } elseif (strlen($password) < 8) {
        $error = 'Mật khẩu phải có ít nhất 8 ký tự.';
    } elseif ($password !== $confirm) {
        $error = 'Hai mật khẩu không khớp.';
    } elseif (!$agreeTerms || !$agreeData) {
        $error = 'Bạn cần đồng ý điều khoản sử dụng và chính sách dữ liệu cá nhân.';
    } else {
        try {
            $pdo = db();
            $stmt = $pdo->prepare('SELECT ma_nguoi_dung, email_da_xac_thuc, trang_thai FROM nguoi_dung WHERE email = ?');
            $stmt->execute([$email]);
            $existing = $stmt->fetch();

            if ($existing) {
                if ((int)$existing['email_da_xac_thuc'] === 0 && $existing['trang_thai'] === 'cho_xac_thuc') {
                    // Chưa xác thực -> Gửi lại mail (giới hạn 5 lần/giờ)
                    $recent = $pdo->prepare(
                        'SELECT COUNT(*) FROM xac_thuc_email
                         WHERE ma_nguoi_dung = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)'
                    );
                    $recent->execute([$existing['ma_nguoi_dung']]);

                    if ((int) $recent->fetchColumn() >= 5) {
                        $error = 'Bạn đã yêu cầu quá nhiều lần. Vui lòng thử lại sau 1 giờ.';
                    } else {
                        $verifyLink = send_verification_email((int)$existing['ma_nguoi_dung'], $email, $hoTen);
                        $success = 'Email đã đăng ký nhưng chưa xác thực. Chúng tôi đã gửi lại email xác thực.';
                    }
                } else {
                    $error = 'Email đã được sử dụng. Vui lòng dùng email khác hoặc đăng nhập.';
                }
            } else {
                $pdo->prepare(
                    'INSERT INTO nguoi_dung
                        (ho_ten, email, so_dien_thoai, mat_khau_ma_hoa,
                         vai_tro, trang_thai, email_da_xac_thuc,
                         dong_y_dieu_khoan, dong_y_du_lieu_ca_nhan, dong_y_ca_nhan_hoa)
                     VALUES (?, ?, ?, ?, "thanh_vien", "cho_xac_thuc", 0, ?, ?, ?)'
                )->execute([
                    $hoTen, $email, $sdt ?: null,
                    password_hash($password, PASSWORD_DEFAULT),
                    $agreeTerms ? 1 : 0, $agreeData ? 1 : 0, $agreePers ? 1 : 0,
                ]);

                $userId = (int) $pdo->lastInsertId();
                $verifyLink = send_verification_email($userId, $email, $hoTen);
                $success = 'Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản.';
                $old = ['ho_ten' => '', 'email' => '', 'so_dien_thoai' => ''];
            }
        } catch (Throwable $e) {
            error_log('Lỗi đăng ký: ' . $e->getMessage());
            $error = 'Không thể đăng ký. Vui lòng thử lại sau.';
        }
    }
}

$pageTitle = 'Đăng ký - FoodMatch';
require __DIR__ . '/includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h2 class="text-center">Đăng ký tài khoản</h2>
        <p class="text-center text-muted mb-4">Tạo tài khoản để lưu sở thích và đánh giá món ăn</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
            <?php if ($verifyLink): ?>
                <div class="alert alert-warning">
                    <strong>Liên kết kiểm thử (chế độ dev):</strong>
                    <p class="small mb-2">Hết hạn sau <?= (int) config('email_verify_minutes', 60) ?> phút.</p>
                    <a href="<?= e($verifyLink) ?>" class="text-break">Mở liên kết xác thực</a>
                </div>
            <?php endif; ?>
            <div class="text-center mt-3">
                <a href="<?= e(url('login.php')) ?>" class="btn btn-primary">Về trang đăng nhập</a>
            </div>
        <?php else: ?>
            <form method="POST" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="ho_ten">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" id="ho_ten" name="ho_ten" class="form-control" value="<?= e($old['ho_ten']) ?>" maxlength="150" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= e($old['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="so_dien_thoai">Số điện thoại (tùy chọn)</label>
                    <input type="tel" id="so_dien_thoai" name="so_dien_thoai" class="form-control" value="<?= e($old['so_dien_thoai']) ?>" placeholder="VD: 0912345678">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Mật khẩu <span class="text-danger">*</span></label>
                    <input type="password" id="password" name="password" class="form-control" minlength="8" autocomplete="new-password" required>
                    <div class="form-text">Tối thiểu 8 ký tự.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="confirm_password">Nhập lại mật khẩu <span class="text-danger">*</span></label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="8" autocomplete="new-password" required>
                </div>
                <div class="mb-2 form-check">
                    <input class="form-check-input" type="checkbox" id="dong_y_dieu_khoan" name="dong_y_dieu_khoan" required>
                    <label class="form-check-label" for="dong_y_dieu_khoan">Tôi đồng ý với <a href="#">Điều khoản sử dụng</a>.</label>
                </div>
                <div class="mb-2 form-check">
                    <input class="form-check-input" type="checkbox" id="dong_y_du_lieu_ca_nhan" name="dong_y_du_lieu_ca_nhan" required>
                    <label class="form-check-label" for="dong_y_du_lieu_ca_nhan">Tôi đồng ý với <a href="#">Chính sách dữ liệu cá nhân</a>.</label>
                </div>
                <div class="mb-3 form-check">
                    <input class="form-check-input" type="checkbox" id="dong_y_ca_nhan_hoa" name="dong_y_ca_nhan_hoa">
                    <label class="form-check-label" for="dong_y_ca_nhan_hoa">Tôi đồng ý cho FoodMatch dùng dữ liệu để cá nhân hóa gợi ý (tùy chọn).</label>
                </div>
                <button type="submit" class="btn btn-primary">Đăng ký</button>
            </form>

            <?php if (google_login_url()): ?>
                <div class="text-center my-3 text-muted">— hoặc —</div>
                <a href="<?= e(url('google_login.php')) ?>" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-google me-2"></i>Đăng ký bằng Google
                </a>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="<?= e(url('login.php')) ?>">Đã có tài khoản? Đăng nhập</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
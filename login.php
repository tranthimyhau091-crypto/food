<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) redirect('index.php');

$error        = null;
$registered   = isset($_GET['registered']);
$reset        = isset($_GET['reset']);
$needVerify   = false;
$pendingEmail = '';

$googleError = $_SESSION['google_error'] ?? null;
unset($_SESSION['google_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email        = trim((string) ($_POST['email'] ?? ''));
    $password     = (string) ($_POST['password'] ?? '');
    $pendingEmail = $email;

    if (!csrf_valid()) {
        $error = 'Phiên làm việc đã hết hạn. Hãy tải lại trang và thử lại.';
    } else {
        try {
            $stmt = db()->prepare('SELECT * FROM nguoi_dung WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && $user['mat_khau_ma_hoa'] && verify_password($password, $user['mat_khau_ma_hoa'])) {
                if ($user['trang_thai'] === 'bi_khoa') {
                    $error = 'Tài khoản đã bị khóa. Vui lòng liên hệ quản trị viên.';
                } elseif ((int) $user['email_da_xac_thuc'] === 0 || $user['trang_thai'] === 'cho_xac_thuc') {
                    $needVerify = true;
                    $error = 'Tài khoản chưa được xác thực email.';
                } else {
                    if (password_needs_rehash($user['mat_khau_ma_hoa'], PASSWORD_DEFAULT)) {
                        db()->prepare('UPDATE nguoi_dung SET mat_khau_ma_hoa = ? WHERE ma_nguoi_dung = ?')
                            ->execute([password_hash($password, PASSWORD_DEFAULT), $user['ma_nguoi_dung']]);
                    }

                    session_regenerate_id(true);
                    $_SESSION['user_id']  = (int) $user['ma_nguoi_dung'];
                    $_SESSION['username'] = $user['ho_ten'] ?: $user['email'];
                    $_SESSION['role']     = $user['vai_tro'];

                    redirect('index.php');
                }
            } else {
                $error = 'Email hoặc mật khẩu không đúng!';
            }
        } catch (Throwable $e) {
            error_log('Lỗi đăng nhập: ' . $e->getMessage());
            $error = 'Hệ thống đang gặp sự cố. Vui lòng thử lại sau ít phút.';
        }
    }
}

$pageTitle = 'Đăng nhập - FoodMatch';
require __DIR__ . '/includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h2 class="text-center">Đăng nhập</h2>
        <p class="text-center text-muted mb-4">Chào mừng bạn quay lại FoodMatch</p>

        <?php if ($registered): ?>
            <div class="alert alert-success">Đăng ký thành công! Hãy kiểm tra email để xác thực tài khoản trước khi đăng nhập.</div>
        <?php endif; ?>
        <?php if ($reset): ?><div class="alert alert-success">Đổi mật khẩu thành công! Hãy đăng nhập.</div><?php endif; ?>
        <?php if ($googleError): ?><div class="alert alert-danger"><?= e($googleError) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

        <form method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" class="form-control" required>
                <div class="text-end mt-2">
                    <a href="<?= e(url('forgot_password.php')) ?>" class="forgot-link">Quên mật khẩu?</a>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
        </form>

        <?php if ($needVerify && $pendingEmail): ?>
            <div class="mt-3">
                <form method="POST" action="<?= e(url('resend_verification.php')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="email" value="<?= e($pendingEmail) ?>">
                    <button type="submit" class="btn btn-outline-warning w-100">
                        <i class="bi bi-envelope-arrow-up me-2"></i>Gửi lại email xác thực
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <?php if (google_login_url()): ?>
            <div class="text-center my-3 text-muted">— hoặc —</div>
            <a href="<?= e(url('google_login.php')) ?>" class="btn btn-outline-secondary w-100">
                <i class="bi bi-google me-2"></i>Đăng nhập bằng Google
            </a>
        <?php endif; ?>

        <div class="text-center mt-3">
            <a href="<?= e(url('register.php')) ?>">Chưa có tài khoản? Đăng ký</a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
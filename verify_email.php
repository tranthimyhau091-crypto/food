<?php
require __DIR__ . '/includes/bootstrap.php';

$token   = (string) ($_GET['token'] ?? '');
$success = null;
$error   = null;

if ($token === '') {
    $error = 'Thiếu mã xác thực.';
} else {
    $userId = consume_email_verification($token);
    if ($userId !== null) {
        $success = 'Xác thực email thành công! Tài khoản đã được kích hoạt.';

        // Tự động đăng nhập để mượt
        if (!is_logged_in()) {
            $stmt = db()->prepare('SELECT * FROM nguoi_dung WHERE ma_nguoi_dung = ?');
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            if ($user && $user['trang_thai'] === 'hoat_dong') {
                session_regenerate_id(true);
                $_SESSION['user_id']  = (int) $user['ma_nguoi_dung'];
                $_SESSION['username'] = $user['ho_ten'] ?: $user['email'];
                $_SESSION['role']     = $user['vai_tro'];
            }
        }
    } else {
        $error = 'Liên kết xác thực không hợp lệ, đã dùng hoặc đã hết hạn.';
    }
}

$pageTitle = 'Xác thực email - FoodMatch';
require __DIR__ . '/includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card text-center">
        <h2 class="mb-4">Xác thực email</h2>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
            <div class="d-grid gap-2 mt-4">
                <a href="<?= e(url('index.php')) ?>" class="btn btn-primary">Bắt đầu khám phá</a>
            </div>
        <?php else: ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
            <p class="mt-3"><a href="<?= e(url('resend_verification.php')) ?>">Gửi lại email xác thực</a></p>
        <?php endif; ?>
        <div class="mt-3">
            <a href="<?= e(url('login.php')) ?>">Quay lại đăng nhập</a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
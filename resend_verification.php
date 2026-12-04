<?php
require __DIR__ . '/includes/bootstrap.php';

$message    = null;
$error      = null;
$verifyLink = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));

    if (!csrf_valid()) {
        $error = 'Phiên làm việc đã hết hạn. Hãy tải lại trang và thử lại.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không hợp lệ.';
    } else {
        try {
            $pdo = db();
            $stmt = $pdo->prepare('SELECT ma_nguoi_dung, ho_ten, email_da_xac_thuc, trang_thai FROM nguoi_dung WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            $message = 'Nếu email thuộc tài khoản chưa xác thực, một email xác thực mới đã được gửi.';

            if ($user && (int)$user['email_da_xac_thuc'] === 0 && $user['trang_thai'] === 'cho_xac_thuc') {
                $recent = $pdo->prepare('SELECT COUNT(*) FROM xac_thuc_email WHERE ma_nguoi_dung = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)');
                $recent->execute([$user['ma_nguoi_dung']]);

                if ((int) $recent->fetchColumn() >= 5) {
                    $error = 'Bạn đã yêu cầu quá nhiều lần. Vui lòng thử lại sau 1 giờ.';
                } else {
                    $verifyLink = send_verification_email((int)$user['ma_nguoi_dung'], $email, $user['ho_ten']);
                }
            }
        } catch (Throwable $e) {
            error_log('Lỗi gửi lại xác thực: ' . $e->getMessage());
            $error = 'Không thể xử lý yêu cầu. Vui lòng thử lại.';
        }
    }
}

$pageTitle = 'Gửi lại email xác thực - FoodMatch';
require __DIR__ . '/includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h2 class="text-center">Gửi lại email xác thực</h2>
        <p class="text-muted text-center">Nhập email bạn đã đăng ký để nhận lại liên kết xác thực.</p>

        <?php if ($message): ?><div class="alert alert-info"><?= e($message) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

        <?php if ($verifyLink): ?>
            <div class="alert alert-warning">
                <strong>Liên kết kiểm thử (chế độ dev):</strong>
                <p class="small mb-2">Hết hạn sau <?= (int) config('email_verify_minutes', 60) ?> phút.</p>
                <a href="<?= e($verifyLink) ?>" class="text-break">Mở liên kết xác thực</a>
            </div>
        <?php endif; ?>

        <form method="POST">
            <?= csrf_field() ?>
            <label for="email" class="form-label">Email đăng ký</label>
            <input id="email" type="email" name="email" class="form-control mb-3" required>
            <button type="submit" class="btn btn-primary w-100">Gửi lại email xác thực</button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= e(url('login.php')) ?>">Quay lại đăng nhập</a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
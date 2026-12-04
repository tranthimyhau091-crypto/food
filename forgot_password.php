<?php
require __DIR__ . '/includes/bootstrap.php';

$message   = null;
$resetLink = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));

    if (!csrf_valid()) {
        $message = 'Phiên làm việc đã hết hạn. Hãy tải lại trang và thử lại.';
    } else {
        try {
            $pdo  = db();
            $stmt = $pdo->prepare('SELECT ma_nguoi_dung FROM nguoi_dung WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            $message = 'Nếu email thuộc tài khoản đã đăng ký, liên kết đặt lại mật khẩu sẽ được tạo.';

            if ($user) {
                $token     = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
                $tokenHash = hash('sha256', $token);
                $minutes   = (int) config('reset_token_minutes', 30);

                $pdo->beginTransaction();
                $pdo->prepare('DELETE FROM dat_lai_mat_khau WHERE user_id = ? AND used_at IS NULL')
                    ->execute([$user['ma_nguoi_dung']]);
                $pdo->prepare(
                    "INSERT INTO dat_lai_mat_khau (user_id, token_hash, expires_at)
                     VALUES (?, ?, DATE_ADD(NOW(), INTERVAL $minutes MINUTE))"
                )->execute([$user['ma_nguoi_dung'], $tokenHash]);
                $pdo->commit();

                if (config('show_reset_link', false)) {
                    $resetLink = absolute_url('reset_password.php?token=' . urlencode($token));
                }
            }
        } catch (Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            error_log('Lỗi tạo liên kết đặt lại mật khẩu: ' . $e->getMessage());
            $message = 'Không thể tạo liên kết. Vui lòng thử lại.';
        }
    }
}

$pageTitle = 'Quên mật khẩu - FoodMatch';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-container">
    <div class="auth-card">
        <h2 class="text-center">Quên mật khẩu?</h2>
        <p class="text-muted text-center">Nhập email bạn đã dùng để đăng ký.</p>
        <?php if ($message): ?><div class="alert alert-info"><?= e($message) ?></div><?php endif; ?>
        <form method="POST">
            <?= csrf_field() ?>
            <label for="email" class="form-label">Email đăng ký</label>
            <input id="email" type="email" name="email" class="form-control mb-3" required>
            <button type="submit" class="btn btn-primary w-100">Tạo liên kết đặt lại</button>
        </form>
        <?php if ($resetLink): ?>
            <div class="alert alert-warning mt-4">
                <strong>Liên kết kiểm thử:</strong> <a href="<?= e($resetLink) ?>" class="text-break">Mở trang đặt lại</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
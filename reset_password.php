<?php
// FILE NÀY CHỈ CHẠY 1 LẦN RỒI XOÁ NGAY
require __DIR__ . '/includes/bootstrap.php';

// ==== CẤU HÌNH TÀI KHOẢN CẦN RESET TẠI ĐÂY ====
$accounts = [
    'admin@food.local'     => 'Hau123456',     // mật khẩu mới
    'thanhvien@food.local' => 'Hoang123456',    // mật khẩu mới
];
// ==============================================

$results = [];
$pdo     = db();

foreach ($accounts as $email => $password) {
    try {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "UPDATE nguoi_dung
             SET mat_khau_ma_hoa = ?,
                 trang_thai        = 'hoat_dong',
                 email_da_xac_thuc = 1
             WHERE email = ?"
        );
        $stmt->execute([$hash, $email]);

        $results[] = [
            'email'    => $email,
            'password' => $password,
            'hash'     => $hash,
            'ok'       => $stmt->rowCount() > 0,
        ];
    } catch (Throwable $e) {
        $results[] = [
            'email' => $email,
            'ok'    => false,
            'error' => $e->getMessage(),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Reset mật khẩu - FoodMatch</title>
    <style>
        body { font-family: monospace; background:#f7f5ef; padding:40px; }
        .box { max-width:760px; margin:auto; background:#fff; padding:30px;
               border-radius:14px; box-shadow:0 4px 20px rgba(0,0,0,.1); }
        h2   { color:#244b3b; margin-top:0; }
        .ok  { color:#198754; margin:14px 0; padding:12px; background:#d1e7dd; border-radius:8px; }
        .err { color:#842029; margin:14px 0; padding:12px; background:#f8d7da; border-radius:8px; }
        code { background:#f1ede4; padding:2px 6px; border-radius:4px; word-break:break-all; font-size:12px; }
        .warn { background:#fff3cd; color:#856404; padding:16px; border-radius:8px; margin-top:24px; }
        a { color:#244b3b; }
    </style>
</head>
<body>
<div class="box">
    <h2>🔐 Kết quả reset mật khẩu</h2>

    <?php foreach ($results as $r): ?>
        <?php if ($r['ok']): ?>
            <div class="ok">
                ✅ <strong><?= e($r['email']) ?></strong><br>
                Mật khẩu mới: <code><?= e($r['password']) ?></code><br>
                Hash: <code><?= e($r['hash']) ?></code>
            </div>
        <?php else: ?>
            <div class="err">
                ❌ Không update được <strong><?= e($r['email']) ?></strong>
                — <?= e($r['error'] ?? 'Không tìm thấy email này trong DB') ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="warn">
        ⚠️ <strong>QUAN TRỌNG:</strong> Xoá file <code>reset_password.php</code>
        ngay sau khi chạy xong để tránh bị người khác truy cập!
    </div>

    <p style="margin-top:24px;">
        <a href="<?= e(url('login.php')) ?>">→ Đi tới trang Đăng nhập</a>
    </p>
</div>
</body>
</html>
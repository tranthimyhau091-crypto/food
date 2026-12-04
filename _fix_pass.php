<?php
require __DIR__ . '/includes/bootstrap.php';

// Mật khẩu mới cho TẤT CẢ tài khoản
$newPassword = '12345678'; 
$hash = password_hash($newPassword, PASSWORD_DEFAULT);

try {
    $pdo = db();
    
    // 1. Cập nhật mật khẩu cho toàn bộ user, mở khóa, và xác thực email
    $sql = "UPDATE nguoi_dung 
            SET mat_khau_ma_hoa = ?, 
                trang_thai = 'hoat_dong', 
                email_da_xac_thuc = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$hash]);
    
    $affected = $stmt->rowCount();
    
    // 2. Lấy danh sách user để in ra
    $users = $pdo->query("SELECT email, vai_tro FROM nguoi_dung ORDER BY ma_nguoi_dung")->fetchAll();
    
} catch (Throwable $e) {
    die("<h3 style='color:red'>Lỗi: " . htmlspecialchars($e->getMessage()) . "</h3>");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Fix Mật Khẩu Khẩn Cấp</title>
    <style>
        body { font-family: sans-serif; padding: 40px; background: #f4f7f6; }
        .box { background: #fff; padding: 30px; border-radius: 8px; max-width: 600px; margin: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .success { color: #155724; background: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #f8f9fa; }
        .pass { font-size: 1.2em; color: red; font-weight: bold; }
        .warn { color: #856404; background: #fff3cd; padding: 15px; border-radius: 5px; font-weight: bold;}
        .btn { display: inline-block; padding: 10px 20px; background: #0d6efd; color: #fff; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2>🛠️ Đã sửa xong mật khẩu!</h2>
        
        <div class="success">
            ✅ Đã cập nhật thành công <strong><?= $affected ?></strong> tài khoản.<br>
            ✅ Đã mở khóa toàn bộ tài khoản bị dính "nhập sai 5 lần".<br>
            ✅ Đã xác thực email cho tất cả.
        </div>

        <p>Mật khẩu mới cho <strong>TẤT CẢ</strong> các tài khoản dưới đây là:</p>
        <div style="text-align: center; margin: 20px 0;">
            <span class="pass"><?= $newPassword ?></span>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Email</th>
                    <th>Quyền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr>
                    <td><code><?= htmlspecialchars($u['email']) ?></code></td>
                    <td><span style="background:#eee; padding: 3px 8px; border-radius: 4px; font-size: 12px;"><?= htmlspecialchars($u['vai_tro']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="text-align: center; margin-top: 30px;">
            <a href="login.php" class="btn">Đi tới Đăng Nhập Ngay</a>
        </div>

        <hr style="margin: 30px 0;">
        <div class="warn">
            ⚠️ QUAN TRỌNG: Hãy XÓA file <code>_fix_pass.php</code> này ngay sau khi đăng nhập thành công để bảo mật!
        </div>
    </div>
</body>
</html>
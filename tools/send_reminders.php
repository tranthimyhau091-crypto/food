<?php
// Chỉ chạy bằng dòng lệnh CLI để bảo mật
if (PHP_SAPI !== 'cli') exit("Chỉ chạy CLI\n");
require __DIR__ . '/../includes/bootstrap.php';

$pdo = db();

// TÌM TẤT CẢ USER ĐANG BẬT NHẬN EMAIL (Bỏ điều kiện giờ để test)
$stmt = $pdo->prepare("
    SELECT c.ma_nguoi_dung, n.email, n.ho_ten, c.gio_nhac_sang, c.gio_nhac_trua, c.gio_nhac_toi
    FROM cai_dat_nhac_nho c
    JOIN nguoi_dung n ON c.ma_nguoi_dung = n.ma_nguoi_dung
    WHERE c.nhan_email = 1
");
$stmt->execute();
$users = $stmt->fetchAll();

foreach ($users as $u) {
    // Mặc định test gửi bữa tối
    $bua = 'toi';

    // Lấy món ăn hôm nay (giả sử ngày 1 trong thực đơn AI là hôm nay)
    $stmtPlan = $pdo->prepare("
        SELECT m.ten FROM thuc_don_ai t
        JOIN mon_an m ON t.ma_mon_an = m.ma_mon_an
        WHERE t.ma_nguoi_dung = ? AND t.ngay_so = 1 AND t.bua_an = ?
    ");
    $stmtPlan->execute([$u['ma_nguoi_dung'], $bua]);
    $monAn = $stmtPlan->fetchColumn();

    if ($monAn) {
        $subject = "Nhắc nhở bữa ăn - FoodMatch";
        $html = "<h3>Chào {$u['ho_ten']},</h3><p>Đã đến giờ ăn! Hôm nay bạn dự định ăn món <strong>$monAn</strong> cho bữa $bua.</p><p>Chúc bạn ngon miệng!</p>";
        send_mail($u['email'], $subject, $html);
        echo "Đã gửi nhắc nhở cho {$u['email']}\n";
    }
}
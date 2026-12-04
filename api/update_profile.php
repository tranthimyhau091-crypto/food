<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['success' => false, 'message' => 'Chưa đăng nhập'], 401);
api_require_csrf();

$userId = current_user_id();
$hoTen = trim($_POST['ho_ten'] ?? '');
$sdt = trim($_POST['so_dien_thoai'] ?? '');
$ngaySinh = trim($_POST['ngay_sinh'] ?? '');
$gioiTinh = trim($_POST['gioi_tinh'] ?? '');
$gioiThieu = trim($_POST['gioi_thieu'] ?? '');

if ($hoTen === '') json_response(['success' => false, 'message' => 'Họ tên không được để trống']);

$avatarName = null;
// Xử lý upload ảnh
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['avatar'];
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowed)) {
        json_response(['success' => false, 'message' => 'Chỉ chấp nhận ảnh JPG, PNG, WEBP']);
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        json_response(['success' => false, 'message' => 'Ảnh không được vượt quá 2MB']);
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $avatarName = 'avatar_' . $userId . '_' . time() . '.' . $ext;
    $uploadDir = __DIR__ . '/../uploads/avatars/';
    
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    move_uploaded_file($file['tmp_name'], $uploadDir . $avatarName);
}

try {
    $sql = "UPDATE nguoi_dung SET ho_ten = ?, so_dien_thoai = ?, ngay_sinh = ?, gioi_tinh = ?, gioi_thieu = ?";
    $params = [$hoTen, $sdt ?: null, $ngaySinh ?: null, $gioiTinh ?: null, $gioiThieu ?: null];
    
    if ($avatarName) {
        $sql .= ", anh_dai_dien = ?";
        $params[] = $avatarName;
    }
    
    $sql .= " WHERE ma_nguoi_dung = ?";
    $params[] = $userId;
    
    db()->prepare($sql)->execute($params);
    
    // Cập nhật lại session tên nếu có đổi
    $_SESSION['username'] = $hoTen;
    
    json_response(['success' => true, 'message' => 'Cập nhật hồ sơ thành công!']);
} catch (Throwable $e) {
    json_response(['success' => false, 'message' => 'Lỗi DB: ' . $e->getMessage()], 500);
}
<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Vui lòng đăng nhập'], 401);
api_require_csrf();

$noiDung = trim($_POST['noi_dung'] ?? '');
$quyen = $_POST['quyen_hien_thi'] ?? 'cong_khai';

if ($noiDung === '') json_response(['success'=>false, 'message'=>'Nội dung không được trống']);

// Xử lý ảnh
$hinhAnh = null;
if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION);
    $hinhAnh = 'post_' . time() . '_' . rand(100,999) . '.' . $ext;
    $uploadDir = __DIR__ . '/../uploads/community/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $uploadDir . $hinhAnh);
}

try {
    $sql = "INSERT INTO bai_viet (ma_nguoi_dung, noi_dung, hinh_anh, quyen_hien_thi) VALUES (?, ?, ?, ?)";
    db()->prepare($sql)->execute([current_user_id(), $noiDung, $hinhAnh, $quyen]);
    json_response(['success'=>true, 'message'=>'Đăng bài thành công!']);
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>'Lỗi: '.$e->getMessage()], 500);
}
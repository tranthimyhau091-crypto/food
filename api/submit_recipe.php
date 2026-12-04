<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Vui lòng đăng nhập'], 401);
api_require_csrf();

$ten = trim($_POST['ten'] ?? '');
$moTa = trim($_POST['mo_ta'] ?? '');
$nguyenLieu = trim($_POST['nguyen_lieu'] ?? '');
$calo = (int)($_POST['calo'] ?? 0);
$thoiGian = (int)($_POST['thoi_gian'] ?? 0);
$khauPhan = (int)($_POST['khau_phan'] ?? 1);

if ($ten === '' || $nguyenLieu === '') json_response(['success'=>false, 'message'=>'Tên và nguyên liệu không được trống']);

// Xử lý ảnh
$anhDaiDien = null;
if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION);
    $anhDaiDien = 'recipe_' . time() . '.' . $ext;
    $uploadDir = __DIR__ . '/../assets/images/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $uploadDir . $anhDaiDien);
}

try {
    $fullMoTa = $moTa . "\n\n[Nguyên liệu]: " . $nguyenLieu;
    $tenKhongDau = remove_accents($ten);

    // Thêm vào bảng mon_an với trạng thái 'cho_duyet'
    $sql = "INSERT INTO mon_an (ten, ten_khong_dau, mo_ta, anh_dai_dien, calo, thoi_gian_nau, khau_phan, trang_thai, ma_nguoi_tao) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'cho_duyet', ?)";
    db()->prepare($sql)->execute([$ten, $tenKhongDau, $fullMoTa, $anhDaiDien, $calo, $thoiGian, $khauPhan, current_user_id()]);

    json_response(['success'=>true, 'message'=>'Gửi công thức thành công! Vui lòng chờ quản trị viên duyệt.']);
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>'Lỗi: '.$e->getMessage()], 500);
}
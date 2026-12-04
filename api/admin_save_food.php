<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_admin()) json_response(['message'=>'Không có quyền'], 403);
api_require_csrf();

$id = (int)($_POST['id'] ?? 0);
$ten = trim($_POST['ten'] ?? '');
$moTa = trim($_POST['mo_ta'] ?? '');
$calo = (int)($_POST['calo'] ?? 0);
$thoiGian = (int)($_POST['thoi_gian'] ?? 0);
$doKho = $_POST['do_kho'] ?? 'de';
$maVungMien = (int)($_POST['ma_vung_mien'] ?? 1);
$maLoaiMon = (int)($_POST['ma_loai_mon'] ?? 1);

// Nguyên liệu & bước nấu (nhập dạng text)
$nguyenLieuText = trim($_POST['nguyen_lieu'] ?? ''); // VD: "Thịt bò 200g\nHành tím 2 củ"
$buocNauText = trim($_POST['buoc_nau'] ?? ''); // VD: "Bước 1: Rửa thịt\nBước 2: Xào"

if (!$ten) json_response(['success'=>false, 'message'=>'Tên món không được trống']);

try {
    $pdo = db();
    $pdo->beginTransaction();

    // 1. Lưu thông tin cơ bản vào bảng mon_an
    $fullMoTa = $moTa . "\n\n[Nguyên liệu]: " . str_replace("\n", ", ", $nguyenLieuText);
    
    if ($id > 0) {
        // Cập nhật
        $sql = "UPDATE mon_an SET ten=?, ten_khong_dau=?, mo_ta=?, calo=?, thoi_gian_nau=?, do_kho=?, ma_vung_mien=?, ma_loai_mon=? WHERE ma_mon_an=?";
        $pdo->prepare($sql)->execute([$ten, remove_accents($ten), $fullMoTa, $calo, $thoiGian, $doKho, $maVungMien, $maLoaiMon, $id]);
        admin_log("Cập nhật món ăn", 'mon_an', $id);
    } else {
        // Thêm mới
        $sql = "INSERT INTO mon_an (ten, ten_khong_dau, mo_ta, calo, thoi_gian_nau, do_kho, ma_vung_mien, ma_loai_mon, trang_thai, ma_nguoi_tao) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'da_duyet', ?)";
        $pdo->prepare($sql)->execute([$ten, remove_accents($ten), $fullMoTa, $calo, $thoiGian, $doKho, $maVungMien, $maLoaiMon, current_user_id()]);
        $id = $pdo->lastInsertId();
        admin_log("Thêm món ăn mới", 'mon_an', $id);
    }

    // 2. Cập nhật các bước nấu (Xóa cũ, thêm mới)
    $pdo->prepare("DELETE FROM buoc_thuc_hien WHERE ma_mon_an = ?")->execute([$id]);
    $steps = array_filter(explode("\n", $buocNauText));
    $stmtStep = $pdo->prepare("INSERT INTO buoc_thuc_hien (ma_mon_an, thu_tu, noi_dung) VALUES (?, ?, ?)");
    $thuTu = 1;
    foreach ($steps as $step) {
        $stmtStep->execute([$id, $thuTu++, trim($step)]);
    }

    $pdo->commit();
    json_response(['success'=>true, 'message'=>'Lưu món ăn thành công!']);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    json_response(['success'=>false, 'message'=>'Lỗi: '.$e->getMessage()], 500);
}
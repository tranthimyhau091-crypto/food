<?php
require __DIR__ . '/../includes/bootstrap.php';
$q = trim($_GET['q'] ?? '');

$where = "h.trang_thai = 'hien'";
$params = [];
if ($q) {
    $where .= " AND (h.tieu_de LIKE ? OR h.noi_dung LIKE ? OR h.chu_de LIKE ?)";
    $params = ["%$q%", "%$q%", "%$q%"];
}

$sql = "SELECT h.*, n.ho_ten, 
        (SELECT COUNT(*) FROM tra_loi t WHERE t.ma_cau_hoi = h.ma_cau_hoi) as so_tra_loi 
        FROM hoi_dap h JOIN nguoi_dung n ON h.ma_nguoi_dung = n.ma_nguoi_dung 
        WHERE $where ORDER BY h.ngay_tao DESC";

$stmt = db()->prepare($sql);
$stmt->execute($params);
json_response($stmt->fetchAll(PDO::FETCH_ASSOC));
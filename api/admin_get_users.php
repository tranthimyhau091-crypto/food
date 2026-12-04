<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_admin()) json_response(['message'=>'Không có quyền'], 403);

$q = trim($_GET['q'] ?? '');
$role = trim($_GET['role'] ?? '');
$status = trim($_GET['status'] ?? '');

$where = "1=1";
$params = [];
if ($q) { $where .= " AND (ho_ten LIKE ? OR email LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($role) { $where .= " AND vai_tro = ?"; $params[] = $role; }
if ($status) { $where .= " AND trang_thai = ?"; $params[] = $status; }

$stmt = db()->prepare("SELECT ma_nguoi_dung, ho_ten, email, vai_tro, trang_thai, ngay_tao FROM nguoi_dung WHERE $where ORDER BY ma_nguoi_dung DESC LIMIT 100");
$stmt->execute($params);
json_response($stmt->fetchAll(PDO::FETCH_ASSOC));
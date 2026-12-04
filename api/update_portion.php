<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();

$data = json_input();
$soNguoi = max(1, (int)($data['so_nguoi'] ?? 1));

// Lưu vào session để các trang khác (như đi chợ) có thể dùng để nhân số lượng
$_SESSION['khau_phan'] = $soNguoi;

json_response(['success'=>true, 'message'=>"Đã điều chỉnh thực đơn cho $soNguoi người."]);
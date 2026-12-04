<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);

try {
    $pdo = db();
    $userId = current_user_id();
    
    // Lấy tổng calo thực đơn
    $stmt = $pdo->prepare("
        SELECT SUM(m.calo) as total_calo 
        FROM thuc_don_ai t JOIN mon_an m ON t.ma_mon_an = m.ma_mon_an 
        WHERE t.ma_nguoi_dung = ?
    ");
    $stmt->execute([$userId]);
    $totalCalo = (int)$stmt->fetchColumn();
    
    // Ước tính đa lượng (Chuẩn: Đạm 30%, Béo 25%, Tinh bột 45%)
    $protein = round(($totalCalo * 0.3) / 4);
    $fat = round(($totalCalo * 0.25) / 9);
    $carbs = round(($totalCalo * 0.45) / 4);

    json_response([
        'success' => true, 
        'calo' => $totalCalo, 
        'protein' => $protein, 
        'fat' => $fat, 
        'carbs' => $carbs
    ]);
} catch (Throwable $e) {}
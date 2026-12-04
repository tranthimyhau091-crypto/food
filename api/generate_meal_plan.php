<?php
require __DIR__ . '/../includes/bootstrap.php';
ini_set('display_errors', 0); 
error_reporting(0);

if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();

try {
    $pdo = db();
    $userId = current_user_id();
    
    // 1. Xóa thực đơn cũ (nếu tạo lại)
    $pdo->prepare("DELETE FROM thuc_don_ai WHERE ma_nguoi_dung = ?")->execute([$userId]);

    // 2. Lấy mục tiêu calo (Nếu chưa có hồ sơ, mặc định 2000)
    $stmt = $pdo->prepare("SELECT muc_tieu_calo FROM ho_so_khau_vi WHERE ma_nguoi_dung = ?");
    $stmt->execute([$userId]);
    $profile = $stmt->fetch();
    $targetCalo = ($profile && $profile['muc_tieu_calo']) ? (int)$profile['muc_tieu_calo'] : 2000;

    $insertStmt = $pdo->prepare("INSERT INTO thuc_don_ai (ma_nguoi_dung, ngay_so, bua_an, ma_mon_an) VALUES (?, 1, ?, ?)");
    
    $buaAnList = ['sang' => 0.3, 'trua' => 0.4, 'toi' => 0.3];
    $usedFoodIds = [];

    // 3. Tự động chọn món cho từng bữa
    foreach ($buaAnList as $bua => $ratio) {
        $targetBuaCalo = $targetCalo * $ratio;
        
        // MỞ RỘNG PHẠM VI: Tìm các món có calo chênh lệch +- 15% so với mục tiêu
        $minCalo = $targetBuaCalo * 0.85;
        $maxCalo = $targetBuaCalo * 1.15;

        // Tìm ngẫu nhiên trong phạm vi calo cho phép
        $sql = "SELECT ma_mon_an FROM mon_an WHERE trang_thai = 'da_duyet' AND calo BETWEEN ? AND ?";
        $params = [$minCalo, $maxCalo];
        
        if ($usedFoodIds) {
            $sql .= " AND ma_mon_an NOT IN (" . implode(',', array_fill(0, count($usedFoodIds), '?')) . ")";
            $params = array_merge($params, $usedFoodIds);
        }
        
        $sql .= " ORDER BY RAND() LIMIT 1"; // RAND() để mỗi lần ra một món khác nhau
        
        $stmtFood = $pdo->prepare($sql);
        $stmtFood->execute($params);
        $food = $stmtFood->fetch();

        // Nếu không tìm thấy món nào trong phạm vi +-15%, fallback tìm món gần nhất
        if (!$food) {
            $sql = "SELECT ma_mon_an FROM mon_an WHERE trang_thai = 'da_duyet' AND calo > 0";
            $params = [];
            if ($usedFoodIds) {
                $sql .= " AND ma_mon_an NOT IN (" . implode(',', array_fill(0, count($usedFoodIds), '?')) . ")";
                $params = $usedFoodIds;
            }
            $sql .= " ORDER BY ABS(calo - ?) ASC LIMIT 1";
            $params[] = $targetBuaCalo;
            
            $stmtFood = $pdo->prepare($sql);
            $stmtFood->execute($params);
            $food = $stmtFood->fetch();
        }

        if ($food) {
            $insertStmt->execute([$userId, $bua, $food['ma_mon_an']]);
            $usedFoodIds[] = $food['ma_mon_an'];
        }
    }

    json_response(['success'=>true, 'message'=>'Đã tạo thực đơn mới thành công!']);

} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>'Lỗi AI: ' . $e->getMessage()], 500);
}
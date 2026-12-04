<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_logged_in()) json_response(['message'=>'Chưa đăng nhập'], 401);
api_require_csrf();
$data = json_input();

$ngay = (int)($data['ngay_so'] ?? 1);
$bua = $data['bua_an'] ?? 'sang';
$oldFoodId = (int)($data['ma_mon_an'] ?? 0);

try {
    $pdo = db();
    $userId = current_user_id();

    // 1. Lấy thông tin calo của món cũ và hồ sơ dị ứng
    $stmt = $pdo->prepare("SELECT calo FROM mon_an WHERE ma_mon_an = ?");
    $stmt->execute([$oldFoodId]);
    $oldCalo = (int)$stmt->fetchColumn();

    $stmtP = $pdo->prepare("SELECT di_ung FROM ho_so_khau_vi WHERE ma_nguoi_dung = ?");
    $stmtP->execute([$userId]);
    $allergies = json_decode($stmtP->fetchColumn() ?: '[]', true);

    // 2. Tìm món mới: Cùng bữa, calo tương đương, không trùng món cũ, không dị ứng
    $where = "trang_thai = 'da_duyet' AND calo IS NOT NULL AND ma_mon_an != ?";
    $params = [$oldFoodId];
    
    $allergyMap = ['hai_san'=>'hải sản|tôm|cua|mực|cá','dau_phong'=>'đậu phộng|lạc','sua'=>'sữa|phô mai|bơ'];
    foreach ($allergies as $a) {
        if (isset($allergyMap[$a])) { $where .= " AND mo_ta NOT REGEXP ?"; $params[] = $allergyMap[$a]; }
    }

    // (Bạn có thể thêm bộ lọc tên món như bữa sáng/trưa/tối như file generate_meal_plan.php ở đây)

    $sql = "SELECT ma_mon_an, ten FROM mon_an WHERE $where ORDER BY ABS(calo - ?) ASC, RAND() LIMIT 1";
    $params[] = $oldCalo;
    
    $stmtFood = $pdo->prepare($sql);
    $stmtFood->execute($params);
    $newFood = $stmtFood->fetch();

    if ($newFood) {
        // Cập nhật DB
        $pdo->prepare("UPDATE thuc_don_ai SET ma_mon_an = ? WHERE ma_nguoi_dung = ? AND ngay_so = ? AND bua_an = ? AND ma_mon_an = ?")
            ->execute([$newFood['ma_mon_an'], $userId, $ngay, $bua, $oldFoodId]);
        json_response(['success'=>true, 'message'=>"Đã đổi sang món: " . $newFood['ten']]);
    } else {
        json_response(['success'=>false, 'message'=>'Không tìm được món thay thế phù hợp.']);
    }
} catch (Throwable $e) {
    json_response(['success'=>false, 'message'=>$e->getMessage()], 500);
}
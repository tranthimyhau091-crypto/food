<?php
require __DIR__ . '/../includes/bootstrap.php';

if (!is_logged_in()) {
    json_response(['message' => 'Vui lòng đăng nhập.'], 401);
}

$userId = current_user_id();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->prepare("SELECT * FROM ho_so_khau_vi WHERE ma_nguoi_dung = ?");
        $stmt->execute([$userId]);
        $data = $stmt->fetch();
        
        if ($data) {
            // Decode JSON
            $jsonFields = ['che_do_an', 'di_ung', 'nguyen_lieu_kieng', 'thiet_bi_nau'];
            foreach ($jsonFields as $f) {
                $data[$f] = $data[$f] ? json_decode($data[$f], true) : [];
            }
        }
        json_response($data ?: []);
    } catch (Throwable $e) {
        json_response(['message' => 'Lỗi lấy dữ liệu'], 500);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['message' => 'Phương thức không hỗ trợ.'], 405);
}

api_require_csrf();
$input = json_input();

try {
    // Chuẩn bị dữ liệu
    $che_do_an = json_encode($input['che_do_an'] ?? []);
    $di_ung = json_encode($input['di_ung'] ?? []);
    $nguyen_lieu_kieng = json_encode($input['nguyen_lieu_kieng'] ?? []);
    $thiet_bi_nau = json_encode($input['thiet_bi_nau'] ?? []);
    
    $chieu_cao = !empty($input['chieu_cao']) ? (float)$input['chieu_cao'] : null;
    $can_nang = !empty($input['can_nang']) ? (float)$input['can_nang'] : null;
    $tuoi = !empty($input['tuoi']) ? (int)$input['tuoi'] : null;
    $gioi_tinh = $input['gioi_tinh'] ?? null;
    $muc_do_van_dong = $input['muc_do_van_dong'] ?? null;
    $muc_tieu_calo = !empty($input['muc_tieu_calo']) ? (int)$input['muc_tieu_calo'] : null;
    $ngan_sach = $input['ngan_sach'] ?? null;
    $cho_phep = isset($input['cho_phep_ca_nhan_hoa']) && $input['cho_phep_ca_nhan_hoa'] ? 1 : 0;

    $sql = "INSERT INTO ho_so_khau_vi 
            (ma_nguoi_dung, che_do_an, di_ung, nguyen_lieu_kieng, chieu_cao, can_nang, tuoi, gioi_tinh, muc_do_van_dong, muc_tieu_calo, ngan_sach, thiet_bi_nau, cho_phep_ca_nhan_hoa)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            che_do_an=VALUES(che_do_an), di_ung=VALUES(di_ung), nguyen_lieu_kieng=VALUES(nguyen_lieu_kieng),
            chieu_cao=VALUES(chieu_cao), can_nang=VALUES(can_nang), tuoi=VALUES(tuoi), gioi_tinh=VALUES(gioi_tinh),
            muc_do_van_dong=VALUES(muc_do_van_dong), muc_tieu_calo=VALUES(muc_tieu_calo), ngan_sach=VALUES(ngan_sach),
            thiet_bi_nau=VALUES(thiet_bi_nau), cho_phep_ca_nhan_hoa=VALUES(cho_phep_ca_nhan_hoa)";
            
    $pdo->prepare($sql)->execute([
        $userId, $che_do_an, $di_ung, $nguyen_lieu_kieng, $chieu_cao, $can_nang, $tuoi, $gioi_tinh, 
        $muc_do_van_dong, $muc_tieu_calo, $ngan_sach, $thiet_bi_nau, $cho_phep
    ]);

    json_response(['success' => true, 'message' => 'Lưu hồ sơ thành công!']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    json_response(['success' => false, 'message' => 'Lỗi lưu dữ liệu'], 500);
}
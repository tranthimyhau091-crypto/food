<?php
require __DIR__ . '/../includes/bootstrap.php';

try {
    $page = max(1, (int)($_GET['page'] ?? 1));
    $search = trim($_GET['q'] ?? '');
    $limit = 10;
    $offset = ($page - 1) * $limit;

    $where = "b.trang_thai = 'hien' AND b.quyen_hien_thi = 'cong_khai'";
    $params = [];
    if ($search) {
        $where .= " AND b.noi_dung LIKE ?";
        $params[] = "%$search%";
    }

    $sql = "SELECT b.*, n.ho_ten, n.anh_dai_dien AS avatar_user,
            (SELECT COUNT(*) FROM luot_thich_bai_viet l WHERE l.ma_bai_viet = b.ma_bai_viet) as so_like,
            (SELECT COUNT(*) FROM binh_luan c WHERE c.ma_bai_dang = b.ma_bai_viet AND c.loai_doi_tuong = 'bai_viet') as so_cmt
            FROM bai_viet b 
            JOIN nguoi_dung n ON b.ma_nguoi_dung = n.ma_nguoi_dung
            WHERE $where ORDER BY b.ngay_tao DESC LIMIT $limit OFFSET $offset";

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($posts as &$p) {
        $p['hinh_anh'] = $p['hinh_anh'] ? url('uploads/community/' . $p['hinh_anh']) : null;
        $p['thoi_gian'] = date('H:i d/m/Y', strtotime($p['ngay_tao']));
        $p['da_like'] = false;
        if (is_logged_in()) {
            $stmtLike = db()->prepare("SELECT 1 FROM luot_thich_bai_viet WHERE ma_bai_viet = ? AND ma_nguoi_dung = ?");
            $stmtLike->execute([$p['ma_bai_viet'], current_user_id()]);
            $p['da_like'] = (bool)$stmtLike->fetch();
        }
    }

    json_response(['success'=>true, 'posts'=>$posts]);
} catch (Throwable $e) {
    // Trả về lỗi chi tiết nếu có
    json_response(['success'=>false, 'error' => 'Lỗi SQL: ' . $e->getMessage()], 500);
}
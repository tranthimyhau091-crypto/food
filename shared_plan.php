<?php
require __DIR__ . '/includes/bootstrap.php';

$code = trim($_GET['code'] ?? '');
if (!$code) exit('Mã chia sẻ không hợp lệ.');

$stmt = db()->prepare("
    SELECT t.ngay_so, t.bua_an, m.ten, m.anh_dai_dien, m.calo, m.ma_mon_an, nd.ho_ten as nguoi_tao
    FROM thuc_don_ai t 
    JOIN mon_an m ON t.ma_mon_an = m.ma_mon_an 
    JOIN nguoi_dung nd ON t.ma_nguoi_dung = nd.ma_nguoi_dung
    WHERE t.ma_chia_se = ? 
    ORDER BY t.ngay_so ASC, FIELD(t.bua_an, 'sang', 'trua', 'chieu', 'toi')
");
$stmt->execute([$code]);
$plans = $stmt->fetchAll();

if (!$plans) exit('Không tìm thấy thực đơn hoặc link đã hết hạn.');

$pageTitle = 'Thực đơn chia sẻ từ ' . $plans[0]['nguoi_tao'];
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="section-title text-success">Thực đơn được chia sẻ</h1>
        <p class="text-muted">Được tạo bởi: <strong><?= e($plans[0]['nguoi_tao']) ?></strong></p>
    </div>
    <div class="row g-4 justify-content-center">
        <?php 
        $currentDay = 0;
        foreach ($plans as $p): 
            if ($p['ngay_so'] != $currentDay) {
                if ($currentDay != 0) echo '</div></div>';
                $currentDay = $p['ngay_so'];
                echo '<div class="col-12 mt-4"><h4 class="text-primary fw-bold mb-3">Ngày ' . $currentDay . '</h4><div class="row g-3">';
            }
        ?>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-success text-white text-center py-2 fw-bold"><?= ucfirst($p['bua_an']) ?></div>
                    <img src="<?= e(food_image($p['anh_dai_dien'], $p['ma_mon_an'])) ?>" class="card-img-top" style="height:150px; object-fit:cover;">
                    <div class="card-body text-center">
                        <h6 class="fw-bold"><?= e($p['ten']) ?></h6>
                        <span class="badge bg-secondary">🔥 <?= $p['calo'] ?> kcal</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if ($currentDay != 0) echo '</div></div>'; ?>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
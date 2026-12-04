<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();
$pdo = db();

// Món thiếu calo, thời gian, hoặc thiếu nguyên liệu (không có chữ [Nguyên liệu]:)
$missingInfo = $pdo->query("
    SELECT ma_mon_an, ten, calo, thoi_gian_nau, mo_ta 
    FROM mon_an 
    WHERE calo IS NULL OR calo <= 0 
       OR thoi_gian_nau IS NULL OR thoi_gian_nau <= 0 
       OR mo_ta IS NULL OR mo_ta = '' OR mo_ta NOT LIKE '%[Nguyên liệu]:%'
    LIMIT 50
")->fetchAll();

// Món trùng tên
$duplicates = $pdo->query("
    SELECT ten, COUNT(*) as sl, GROUP_CONCAT(ma_mon_an) as ids 
    FROM mon_an 
    GROUP BY ten HAVING sl > 1
")->fetchAll();

$pageTitle = 'Chất lượng dữ liệu';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4">Kiểm soát Chất lượng Dữ liệu</h2>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark fw-bold"><i class="bi bi-exclamation-triangle"></i> Món thiếu thông tin (<?= count($missingInfo) ?>)</div>
                <ul class="list-group list-group-flush" style="max-height: 600px; overflow-y: auto;">
                    <?php foreach($missingInfo as $m): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 fw-bold"><?= e($m['ten']) ?> (ID: <?= $m['ma_mon_an'] ?>)</h6>
                                <small class="text-danger">
                                    <?= empty($m['calo']) ? '[Thiếu Calo] ' : '' ?>
                                    <?= empty($m['thoi_gian_nau']) ? '[Thiếu Thời gian] ' : '' ?>
                                    <?= (strpos($m['mo_ta'] ?? '', '[Nguyên liệu]:') === false) ? '[Thiếu Nguyên liệu]' : '' ?>
                                </small>
                            </div>
                            <a href="admin_edit_food.php?id=<?= $m['ma_mon_an'] ?>" class="btn btn-sm btn-primary">Bổ sung</a>
                        </li>
                    <?php endforeach; if(!$missingInfo) echo '<li class="list-group-item text-success">Tất cả món ăn đều đầy đủ thông tin!</li>'; ?>
                </ul>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white fw-bold"><i class="bi bi-files"></i> Phát hiện trùng lặp (<?= count($duplicates) ?>)</div>
                <ul class="list-group list-group-flush">
                    <?php foreach($duplicates as $d): ?>
                        <li class="list-group-item">
                            <h6 class="fw-bold mb-1"><?= e($d['ten']) ?></h6>
                            <p class="small text-muted mb-1">Xuất hiện <?= $d['sl'] ?> lần (IDs: <?= e($d['ids']) ?>)</p>
                            <a href="<?= url('foods.php?search=' . urlencode($d['ten'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Kiểm tra</a>
                        </li>
                    <?php endforeach; if(!$duplicates) echo '<li class="list-group-item text-success">Không có món ăn nào bị trùng tên!</li>'; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
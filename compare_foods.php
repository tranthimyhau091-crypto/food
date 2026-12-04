<?php
require __DIR__ . '/includes/bootstrap.php';

$id1 = (int)($_GET['id1'] ?? 0);
$id2 = (int)($_GET['id2'] ?? 0);

$stmt = db()->prepare("SELECT * FROM mon_an WHERE ma_mon_an = ?");
$stmt->execute([$id1]);
$food1 = $stmt->fetch();
if (!$food1) exit('Không tìm thấy món ăn thứ nhất.');

if ($id2 === 0 || $id2 === $id1) {
    $stmt2 = db()->prepare("SELECT ma_mon_an FROM mon_an WHERE ma_mon_an != ? AND trang_thai = 'da_duyet' LIMIT 1");
    $stmt2->execute([$id1]);
    $id2 = (int)$stmt2->fetchColumn();
}

$food2 = null;
if ($id2) {
    $stmt = db()->prepare("SELECT * FROM mon_an WHERE ma_mon_an = ?");
    $stmt->execute([$id2]);
    $food2 = $stmt->fetch();
}

$stmtAll = db()->query("SELECT ma_mon_an, ten FROM mon_an WHERE trang_thai = 'da_duyet' ORDER BY ten ASC");
$allFoods = $stmtAll->fetchAll();

// SỬA: helper hiển thị giá trị số đúng (0 không bị coi là "chưa có")
function fmt_val($v, string $suffix = ''): string {
    return ($v !== null && $v !== '') ? e((string)$v) . $suffix : 'Chưa có dữ liệu';
}

$pageTitle = 'So sánh món ăn - FoodMatch';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <h2 class="section-title mb-4">So sánh món ăn</h2>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <input type="hidden" name="id1" value="<?= $id1 ?>">
                <div class="col-md-5">
                    <label class="form-label fw-bold">Món ăn 1 (Đang xem)</label>
                    <input type="text" class="form-control" value="<?= e($food1['ten']) ?>" disabled>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold">Chọn món để so sánh</label>
                    <select name="id2" class="form-select">
                        <?php foreach($allFoods as $af): ?>
                            <option value="<?= (int)$af['ma_mon_an'] ?>" <?= $af['ma_mon_an'] == $id2 ? 'selected' : '' ?>>
                                <?= e($af['ten']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">So sánh</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($food2): ?>
    <div class="table-responsive shadow-sm rounded-3">
        <table class="table table-bordered text-center align-middle mb-0 bg-white">
            <thead class="table-success">
                <tr>
                    <th width="30%">Tiêu chí</th>
                    <th><?= e($food1['ten']) ?></th>
                    <th><?= e($food2['ten']) ?></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-bold">Calo</td>
                    <!-- SỬA: dùng helper để giữ nguyên giá trị 0 -->
                    <td class="text-danger fw-bold"><?= fmt_val($food1['calo'], ' kcal') ?></td>
                    <td class="text-danger fw-bold"><?= fmt_val($food2['calo'], ' kcal') ?></td>
                </tr>
                <tr>
                    <td class="fw-bold">Thời gian nấu</td>
                    <td><?= (int)$food1['thoi_gian_nau'] ?> phút</td>
                    <td><?= (int)$food2['thoi_gian_nau'] ?> phút</td>
                </tr>
                <tr>
                    <td class="fw-bold">Độ khó</td>
                    <td><?= e(ucfirst(str_replace('_', ' ', (string)$food1['do_kho']))) ?></td>
                    <td><?= e(ucfirst(str_replace('_', ' ', (string)$food2['do_kho']))) ?></td>
                </tr>
                <tr>
                    <td class="fw-bold">Đạm (Protein)</td>
                    <td><?= fmt_val($food1['dam'], 'g') ?></td>
                    <td><?= fmt_val($food2['dam'], 'g') ?></td>
                </tr>
                <tr>
                    <td class="fw-bold">Chất béo</td>
                    <td><?= fmt_val($food1['chat_beo'], 'g') ?></td>
                    <td><?= fmt_val($food2['chat_beo'], 'g') ?></td>
                </tr>
                <tr>
                    <td class="fw-bold">Tinh bột</td>
                    <td><?= fmt_val($food1['tinh_bot'], 'g') ?></td>
                    <td><?= fmt_val($food2['tinh_bot'], 'g') ?></td>
                </tr>
                <tr>
                    <td class="fw-bold">Thao tác</td>
                    <td><a href="food_detail.php?id=<?= (int)$food1['ma_mon_an'] ?>" class="btn btn-sm btn-outline-success">Xem món 1</a></td>
                    <td><a href="food_detail.php?id=<?= (int)$food2['ma_mon_an'] ?>" class="btn btn-sm btn-outline-success">Xem món 2</a></td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">Không tìm thấy món ăn thứ 2 để so sánh. Vui lòng chọn món khác.</div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
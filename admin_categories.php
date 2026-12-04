<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

$error = $success = null;
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) die('Lỗi CSRF');
    $action = $_POST['action'] ?? '';
    $type = $_POST['type'] ?? '';
    $ten = trim($_POST['ten'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    $table = ($type === 'loai_mon') ? 'loai_mon' : 'vung_mien';
    $pk = ($type === 'loai_mon') ? 'ma_loai_mon' : 'ma_vung_mien';

    if ($action === 'save' && $ten !== '') {
        if ($id > 0) {
            $pdo->prepare("UPDATE $table SET ten=? WHERE $pk=?")->execute([$ten, $id]);
            $success = "Đã cập nhật!";
        } else {
            $pdo->prepare("INSERT INTO $table (ten, trang_thai) VALUES (?, 'hien')")->execute([$ten]);
            $success = "Đã thêm mới!";
        }
    } elseif ($action === 'delete' && $id > 0) {
        $check = $pdo->prepare("SELECT COUNT(*) FROM mon_an WHERE $pk = ?");
        $check->execute([$id]);
        if ($check->fetchColumn() > 0) {
            $error = "Không thể xóa! Đang có món ăn thuộc danh mục/vùng miền này.";
        } else {
            $pdo->prepare("DELETE FROM $table WHERE $pk=?")->execute([$id]);
            $success = "Đã xóa thành công!";
        }
    }
}

$loaiMons = $pdo->query("SELECT * FROM loai_mon ORDER BY ma_loai_mon DESC")->fetchAll();
$vungMiens = $pdo->query("SELECT * FROM vung_mien ORDER BY ma_vung_mien DESC")->fetchAll();
$pageTitle = 'Quản lý Danh mục';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4">Quản lý Danh mục & Vùng miền</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3">
                <h5 class="fw-bold text-success">Loại Món Ăn</h5>
                <form method="POST" class="d-flex gap-2 mb-3">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="type" value="loai_mon">
                    <input type="text" name="ten" class="form-control" placeholder="Tên loại món mới..." required>
                    <button type="submit" class="btn btn-primary">Thêm</button>
                </form>
                <ul class="list-group">
                    <?php foreach($loaiMons as $lm): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= e($lm['ten']) ?> (ID: <?= $lm['ma_loai_mon'] ?>)
                            <form method="POST" class="d-inline" onsubmit="return confirm('Xóa loại món này?')">
                                <?= csrf_field() ?><input type="hidden" name="action" value="delete">
                                <input type="hidden" name="type" value="loai_mon"><input type="hidden" name="id" value="<?= $lm['ma_loai_mon'] ?>">
                                <button class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3">
                <h5 class="fw-bold text-primary">Vùng Miền</h5>
                <form method="POST" class="d-flex gap-2 mb-3">
                    <?= csrf_field() ?><input type="hidden" name="action" value="save">
                    <input type="hidden" name="type" value="vung_mien">
                    <input type="text" name="ten" class="form-control" placeholder="Tên vùng miền mới..." required>
                    <button type="submit" class="btn btn-primary">Thêm</button>
                </form>
                <ul class="list-group">
                    <?php foreach($vungMiens as $vm): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= e($vm['ten']) ?> (ID: <?= $vm['ma_vung_mien'] ?>)
                            <form method="POST" class="d-inline" onsubmit="return confirm('Xóa vùng miền này?')">
                                <?= csrf_field() ?><input type="hidden" name="action" value="delete">
                                <input type="hidden" name="type" value="vung_mien"><input type="hidden" name="id" value="<?= $vm['ma_vung_mien'] ?>">
                                <button class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
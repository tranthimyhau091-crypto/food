<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();
$pdo = db();
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    if ($_POST['action'] === 'add_rule') {
        $loai = $_POST['loai_quy_tac'];
        $giaTri = trim($_POST['gia_tri']);
        $lyDo = trim($_POST['ly_do']);
        if ($giaTri !== '') {
            $pdo->prepare("INSERT INTO ai_rules (loai_quy_tac, gia_tri, ly_do) VALUES (?, ?, ?)")->execute([$loai, $giaTri, $lyDo]);
            ai_log("Thêm quy tắc AI", "Loại: $loai - Từ khóa: $giaTri");
            $message = "Đã thêm quy tắc!";
        }
    } elseif ($_POST['action'] === 'delete_rule') {
        $pdo->prepare("DELETE FROM ai_rules WHERE id = ?")->execute([(int)$_POST['id']]);
        $message = "Đã xóa quy tắc!";
    }
}

$rules = $pdo->query("SELECT * FROM ai_rules ORDER BY id DESC")->fetchAll();
$pageTitle = 'Quy tắc AI';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4">Quy tắc Nghiệp vụ Gợi ý</h2>
    <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-bold">Thêm Quy tắc</div>
                <div class="card-body">
                    <form method="POST">
                        <?= csrf_field() ?><input type="hidden" name="action" value="add_rule">
                        <div class="mb-3">
                            <label class="form-label">Loại quy tắc</label>
                            <select name="loai_quy_tac" class="form-select">
                                <option value="chan_nguyen_lieu">Chặn Nguyên liệu (VD: tôm, cua)</option>
                                <option value="chan_ten_mon">Chặn Tên món (VD: cay, lẩu)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Từ khóa chặn</label>
                            <input type="text" name="gia_tri" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lý do (Ghi chú)</label>
                            <input type="text" name="ly_do" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Thêm</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <ul class="list-group list-group-flush">
                    <?php foreach($rules as $r): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-info text-dark"><?= e($r['loai_quy_tac']) ?></span>
                                <strong class="ms-2"><?= e($r['gia_tri']) ?></strong>
                                <small class="text-muted d-block"><?= e($r['ly_do']) ?></small>
                            </div>
                            <form method="POST" onsubmit="return confirm('Xóa?')">
                                <?= csrf_field() ?><input type="hidden" name="action" value="delete_rule">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </li>
                    <?php endforeach; if(!$rules) echo '<li class="list-group-item text-center py-3">Chưa có quy tắc.</li>'; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
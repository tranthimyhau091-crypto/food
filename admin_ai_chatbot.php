<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();
$pdo = db();
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    if ($_POST['action'] === 'add_intent') {
        $keywords = trim($_POST['keywords']);
        $response = trim($_POST['response']);
        $priority = (int)$_POST['priority'];
        if ($keywords && $response) {
            $pdo->prepare("INSERT INTO chatbot_intents (keywords, response, priority) VALUES (?, ?, ?)")->execute([$keywords, $response, $priority]);
            $success = "Đã thêm kịch bản Chatbot!";
        }
    } 
    elseif ($_POST['action'] === 'delete_intent') {
        $pdo->prepare("DELETE FROM chatbot_intents WHERE id = ?")->execute([(int)$_POST['id']]);
        $success = "Đã xóa kịch bản!";
    }
    elseif ($_POST['action'] === 'mark_log') {
        $is_helpful = (int)$_POST['is_helpful'];
        $fail_reason = $is_helpful === 0 ? trim($_POST['fail_reason']) : null;
        $pdo->prepare("UPDATE chatbot_logs SET is_helpful = ?, fail_reason = ? WHERE id = ?")->execute([$is_helpful, $fail_reason, (int)$_POST['id']]);
        $success = "Đã cập nhật đánh giá hội thoại!";
    }
}

$intents = $pdo->query("SELECT * FROM chatbot_intents ORDER BY priority DESC, id DESC")->fetchAll();
$logs = $pdo->query("SELECT * FROM chatbot_logs ORDER BY id DESC LIMIT 50")->fetchAll();
$pageTitle = 'Quản lý Chatbot';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4">Quản lý Trợ lý AI</h2>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-intents">Kịch bản (Intents)</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-logs">Rà soát Hội thoại</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tab-intents">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <form method="POST">
                                <?= csrf_field() ?><input type="hidden" name="action" value="add_intent">
                                <div class="mb-3"><label>Từ khóa (phẩy ngăn cách)</label><input type="text" name="keywords" class="form-control" required></div>
                                <div class="mb-3"><label>Câu trả lời</label><textarea name="response" class="form-control" rows="3" required></textarea></div>
                                <div class="mb-3"><label>Độ ưu tiên (1-10)</label><input type="number" name="priority" class="form-control" value="1" min="1" max="10"></div>
                                <button type="submit" class="btn btn-primary w-100">Thêm</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <table class="table table-hover bg-white shadow-sm">
                        <thead class="table-light"><tr><th>Ưu tiên</th><th>Từ khóa</th><th>Câu trả lời</th><th>Xóa</th></tr></thead>
                        <tbody>
                            <?php foreach($intents as $i): ?>
                                <tr><td><span class="badge bg-secondary"><?= $i['priority'] ?></span></td><td class="fw-bold text-primary"><?= e($i['keywords']) ?></td><td><?= e($i['response']) ?></td>
                                <td><form method="POST"><input type="hidden" name="action" value="delete_intent"><input type="hidden" name="id" value="<?= $i['id'] ?>"><button class="btn btn-sm btn-outline-danger">Xóa</button></form></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-logs">
            <div class="card shadow-sm border-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Câu hỏi</th><th>Bot trả lời</th><th>Đánh giá & Lý do</th></tr></thead>
                    <tbody>
                        <?php foreach($logs as $l): ?>
                            <tr>
                                <td class="fw-bold w-25"><?= e($l['question']) ?></td>
                                <td><small><?= nl2br(e($l['response'])) ?></small></td>
                                <td class="w-25">
                                    <?php if($l['is_helpful'] === 1): ?><span class="badge bg-success">Tốt</span>
                                    <?php elseif($l['is_helpful'] === 0): ?><span class="badge bg-danger">Kém: <?= e($l['fail_reason']) ?></span>
                                    <?php else: ?>
                                        <form method="POST" class="d-flex flex-column gap-1">
                                            <?= csrf_field() ?><input type="hidden" name="action" value="mark_log">
                                            <input type="hidden" name="id" value="<?= $l['id'] ?>">
                                            <div class="d-flex gap-1">
                                                <button type="submit" name="is_helpful" value="1" class="btn btn-sm btn-outline-success">Tốt</button>
                                                <button type="submit" name="is_helpful" value="0" class="btn btn-sm btn-outline-danger" onclick="this.form.fail_reason.value = prompt('Lý do kém (Sai thông tin / Thiếu dữ liệu / Khác):') || 'Khác';">Kém</button>
                                            </div>
                                            <input type="hidden" name="fail_reason" value="">
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
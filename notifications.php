<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$stmt = db()->prepare("SELECT * FROM thong_bao WHERE ma_nguoi_dung = ? ORDER BY ngay_tao DESC LIMIT 50");
$stmt->execute([current_user_id()]);
$notifications = $stmt->fetchAll();

$pageTitle = 'Thông báo';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Thông báo của bạn</h2>
        <button class="btn btn-outline-success" onclick="markAllRead()">Đánh dấu tất cả đã đọc</button>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="list-group list-group-flush" id="notif-list">
            <?php if (!$notifications): ?>
                <div class="text-center py-5 text-muted">Bạn không có thông báo nào.</div>
            <?php endif; ?>
            
            <?php foreach ($notifications as $n): ?>
                <div class="list-group-item p-4 <?= $n['da_doc'] == 0 ? 'bg-light' : '' ?>" id="notif-<?= $n['ma_thong_bao'] ?>">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1 fw-bold"><?= e($n['tieu_de']) ?></h6>
                            <p class="mb-1 text-muted small"><?= e($n['noi_dung']) ?></p>
                            <small class="text-secondary"><i class="bi bi-clock"></i> <?= date('d/m/Y H:i', strtotime($n['ngay_tao'])) ?></small>
                        </div>
                        <div class="d-flex gap-2">
                            <?php if ($n['lien_ket']): ?>
                                <a href="<?= e($n['lien_ket']) ?>" class="btn btn-sm btn-primary" onclick="markRead(<?= $n['ma_thong_bao'] ?>)">Xem</a>
                            <?php endif; ?>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteNotif(<?= $n['ma_thong_bao'] ?>)"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
async function sendAction(action, id = 0) {
    const res = await fetch(window.FM.base + '/api/notifications.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
        body: JSON.stringify({ action, id })
    });
    return await res.json();
}
async function markRead(id) { await sendAction('mark_read', id); }
async function deleteNotif(id) {
    if (!confirm('Xóa thông báo này?')) return;
    const data = await sendAction('delete', id);
    if (data.success) document.getElementById(`notif-${id}`).remove();
}
async function markAllRead() {
    const data = await sendAction('mark_all_read');
    if (data.success) location.reload();
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
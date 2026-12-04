<?php
require __DIR__ . '/includes/bootstrap.php';
$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT h.*, n.ho_ten FROM hoi_dap h JOIN nguoi_dung n ON h.ma_nguoi_dung = n.ma_nguoi_dung WHERE h.ma_cau_hoi = ?");
$stmt->execute([$id]);
$question = $stmt->fetch();
if (!$question) exit('Không tìm thấy câu hỏi.');

$stmtAns = db()->prepare("
    SELECT t.*, n.ho_ten
    FROM tra_loi t JOIN nguoi_dung n ON t.ma_nguoi_dung = n.ma_nguoi_dung
    WHERE t.ma_cau_hoi = ?
    ORDER BY t.la_cau_tra_loi_hay_nhat DESC, t.ngay_tao ASC
");
$stmtAns->execute([$id]);
$answers = $stmtAns->fetchAll();

// SỬA: so sánh int chắc chắn
$isOwner = is_logged_in() && (int)current_user_id() === (int)$question['ma_nguoi_dung'];

$pageTitle = $question['tieu_de'];
$active = 'qa';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="qa.php" class="text-decoration-none mb-3 d-inline-block"><i class="bi bi-arrow-left"></i> Quay lại danh sách</a>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <span class="badge bg-secondary mb-2"><?= e($question['chu_de'] ?: 'Chung') ?></span>
                    <h2 class="fw-bold mb-3"><?= e($question['tieu_de']) ?></h2>
                    <p class="fs-5"><?= nl2br(e($question['noi_dung'] ?? '')) ?></p>
                    <small class="text-muted">Hỏi bởi <strong><?= e($question['ho_ten']) ?></strong> lúc <?= date('d/m/Y H:i', strtotime($question['ngay_tao'])) ?></small>
                </div>
            </div>

            <h4 class="fw-bold mb-3"><?= count($answers) ?> Câu trả lời</h4>

            <?php if (is_logged_in()): ?>
            <div class="card border-0 shadow-sm mb-4 bg-light">
                <div class="card-body">
                    <textarea id="ans-content" class="form-control mb-2" rows="3" placeholder="Viết câu trả lời của bạn..."></textarea>
                    <button id="btn-answer" data-id="<?= $id ?>" class="btn btn-primary btn-sm fw-bold float-end">Gửi trả lời</button>
                </div>
            </div>
            <?php endif; ?>

            <div id="answers-list">
                <?php foreach ($answers as $ans): ?>
                <div class="card border-0 shadow-sm mb-3 <?= $ans['la_cau_tra_loi_hay_nhat'] ? 'border-start border-4 border-success' : '' ?>">
                    <div class="card-body">
                        <?php if ($ans['la_cau_tra_loi_hay_nhat']): ?>
                            <span class="badge bg-success mb-2"><i class="bi bi-check-circle-fill"></i> Câu trả lời hay nhất</span>
                        <?php endif; ?>
                        <p class="mb-3"><?= nl2br(e($ans['noi_dung'])) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Trả lời bởi <strong><?= e($ans['ho_ten']) ?></strong></small>
                            <?php if ($isOwner && !$ans['la_cau_tra_loi_hay_nhat']): ?>
                                <button class="btn btn-sm btn-outline-success" onclick="acceptAnswer(<?= (int)$ans['ma_tra_loi'] ?>, <?= $id ?>)">
                                    <i class="bi bi-check2"></i> Chọn làm hay nhất
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (!$answers): ?>
                    <p class="text-muted text-center py-3">Chưa có câu trả lời nào. Hãy là người đầu tiên!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btn-answer')?.addEventListener('click', async function() {
    const noiDung = document.getElementById('ans-content').value.trim();
    if (!noiDung) return alert('Vui lòng nhập câu trả lời.');
    try {
        const res = await fetch(window.FM.base + '/api/post_answer.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify({ ma_cau_hoi: this.dataset.id, noi_dung: noiDung })
        });
        const data = await res.json();
        alert(data.message);
        if (data.success) location.reload();
    } catch (e) { alert('Lỗi kết nối!'); }
});

async function acceptAnswer(answerId, questionId) {
    try {
        const res = await fetch(window.FM.base + '/api/accept_answer.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify({ answer_id: answerId, question_id: questionId })
        });
        const data = await res.json();
        alert(data.message);
        if (data.success) location.reload();
    } catch (e) { alert('Lỗi kết nối!'); }
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
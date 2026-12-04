<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$pageTitle = 'Danh sách đi chợ - FoodMatch';
$active = 'meal_plan';
require __DIR__ . '/includes/header.php';

$stmt = db()->prepare("SELECT * FROM danh_sach_di_cho WHERE ma_nguoi_dung = ? ORDER BY da_mua ASC, ten_nguyen_lieu ASC");
$stmt->execute([current_user_id()]);
$items = $stmt->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0"><i class="bi bi-cart3 text-success"></i> Danh sách đi chợ</h2>
        <a href="meal_plan.php" class="btn btn-outline-secondary">Quay lại thực đơn</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <?php if (!$items): ?>
                        <div class="text-center text-muted py-4">Danh sách trống. Hãy tạo thực đơn trước!</div>
                    <?php endif; ?>

                    <ul class="list-group list-group-flush">
                        <?php foreach ($items as $item): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div class="form-check">
                                    <input class="form-check-input item-check" type="checkbox"
                                           data-id="<?= (int) $item['ma_danh_sach'] ?>"
                                           id="item_<?= (int) $item['ma_danh_sach'] ?>" <?= $item['da_mua'] ? 'checked' : '' ?>>
                                    <label class="form-check-label <?= $item['da_mua'] ? 'text-decoration-line-through text-muted' : 'fw-bold' ?>" for="item_<?= (int) $item['ma_danh_sach'] ?>">
                                        <?= e($item['ten_nguyen_lieu']) ?>
                                    </label>
                                </div>
                                <span class="badge bg-secondary rounded-pill"><?= e($item['so_luong']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.item-check').forEach(chk => {
    chk.addEventListener('change', async function() {
        const label = this.nextElementSibling;
        const isChecked = this.checked;
        const itemId = this.dataset.id;

        // Cập nhật giao diện ngay lập tức (Gạch ngang chữ)
        if (isChecked) {
            label.classList.add('text-decoration-line-through', 'text-muted');
            label.classList.remove('fw-bold');
        } else {
            label.classList.remove('text-decoration-line-through', 'text-muted');
            label.classList.add('fw-bold');
        }

        // Gửi ngầm xuống Database
        try {
            await fetch(window.FM.base + '/api/update_grocery_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
                body: JSON.stringify({ id: itemId, da_mua: isChecked ? 1 : 0 })
            });
        } catch (e) {
            console.error("Lỗi lưu trạng thái", e);
        }
    });
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
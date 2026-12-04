<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$pageTitle = 'Cài đặt nhắc nhở - FoodMatch';
require __DIR__ . '/includes/header.php';

$stmt = db()->prepare("SELECT * FROM cai_dat_nhac_nho WHERE ma_nguoi_dung = ?");
$stmt->execute([current_user_id()]);
$settings = $stmt->fetch() ?: ['nhan_email'=>1, 'gio_nhac_sang'=>'07:00:00', 'gio_nhac_trua'=>'11:00:00', 'gio_nhac_toi'=>'18:00:00'];
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 p-4" style="border-radius: 15px;">
                <h4 class="fw-bold mb-4"><i class="bi bi-bell-fill text-warning"></i> Nhắc nhở bữa ăn</h4>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" id="nhan_email" <?= $settings['nhan_email'] ? 'checked' : '' ?>>
                    <label class="form-check-label fw-bold" for="nhan_email">Nhận thông báo qua Email</label>
                </div>
                <div class="mb-3">
                    <label class="form-label">Giờ nhắc Bữa Sáng</label>
                    <input type="time" id="gio_sang" class="form-control" value="<?= $settings['gio_nhac_sang'] ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Giờ nhắc Bữa Trưa</label>
                    <input type="time" id="gio_trua" class="form-control" value="<?= $settings['gio_nhac_trua'] ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Giờ nhắc Bữa Tối</label>
                    <input type="time" id="gio_toi" class="form-control" value="<?= $settings['gio_nhac_toi'] ?>">
                </div>
                <button id="btn-save-notif" class="btn btn-primary w-100 mt-3">Lưu cài đặt</button>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('btn-save-notif').addEventListener('click', async function() {
    const data = {
        nhan_email: document.getElementById('nhan_email').checked ? 1 : 0,
        sang: document.getElementById('gio_sang').value + ':00',
        trua: document.getElementById('gio_trua').value + ':00',
        toi: document.getElementById('gio_toi').value + ':00'
    };
    const res = await fetch(window.FM.base + '/api/save_notification_settings.php', {
        method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
        body: JSON.stringify(data)
    });
    const result = await res.json();
    alert(result.message);
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
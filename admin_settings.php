<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();
$pdo = db();

// Lấy cấu hình hiện tại
$settings = $pdo->query("SELECT setting_key, setting_value FROM system_settings")->fetchAll(PDO::FETCH_KEY_PAIR);

$pageTitle = 'Cấu hình Hệ thống';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4">Cấu hình Nội dung</h2>
    
    <div id="toast-msg" class="alert alert-success d-none position-fixed top-0 start-50 translate-middle-x mt-3 shadow" style="z-index:9999;"></div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 p-4">
                <form id="form-settings">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Link Ảnh Banner trang chủ</label>
                        <input type="text" name="site_banner" class="form-control" value="<?= e($settings['site_banner'] ?? '') ?>">
                        <div class="form-text">Nhập URL ảnh (VD: https://domain.com/banner.jpg)</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Danh sách ID Món ăn nổi bật</label>
                        <input type="text" name="featured_foods" class="form-control" value="<?= e($settings['featured_foods'] ?? '') ?>">
                        <div class="form-text">Nhập các ID món, cách nhau dấu phẩy (VD: 1,5,10)</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Điều khoản sử dụng (Text/HTML)</label>
                        <textarea name="terms_of_service" class="form-control" rows="5"><?= e($settings['terms_of_service'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Lưu Cấu hình</button>
                </form>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 p-4 bg-light">
                <h5 class="fw-bold"><i class="bi bi-info-circle text-primary"></i> Hướng dẫn</h5>
                <p class="small text-muted mb-0">Các cấu hình này sẽ được áp dụng ngay lập tức lên giao diện người dùng (Trang chủ, Footer, v.v...).</p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('form-settings').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('button');
    btn.disabled = true; btn.innerText = 'Đang lưu...';
    
    const formData = new FormData(this);
    const payload = Object.fromEntries(formData.entries());

    try {
        const res = await fetch(window.FM.base + '/api/admin_save_settings.php', {
            method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf},
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        
        if (data.success) {
            const t = document.getElementById('toast-msg');
            t.innerText = data.message; t.classList.remove('d-none');
            setTimeout(() => t.classList.add('d-none'), 3000);
        } else {
            alert(data.message);
        }
    } catch(err) { alert('Lỗi kết nối!'); }
    finally { btn.disabled = false; btn.innerText = 'Lưu Cấu hình'; }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$pageTitle = 'Đổi mật khẩu';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <h4 class="fw-bold mb-4">Đổi mật khẩu</h4>
                <form id="password-form">
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu hiện tại</label>
                        <input type="password" name="old_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu mới (tối thiểu 8 ký tự)</label>
                        <input type="password" name="new_password" class="form-control" minlength="8" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Xác nhận mật khẩu mới</label>
                        <input type="password" name="confirm_password" class="form-control" minlength="8" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Cập nhật mật khẩu</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('password-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('button');
    btn.disabled = true; btn.innerText = 'Đang xử lý...';
    const formData = new FormData(this);
    const dataObj = Object.fromEntries(formData.entries());

    try {
        const res = await fetch(window.FM.base + '/api/change_password.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify(dataObj)
        });
        const data = await res.json();
        alert(data.message);
        if (data.success) this.reset();
    } catch (err) { alert('Lỗi kết nối!'); }
    finally { btn.disabled = false; btn.innerText = 'Cập nhật mật khẩu'; }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
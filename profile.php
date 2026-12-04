<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

$stmt = db()->prepare("SELECT * FROM nguoi_dung WHERE ma_nguoi_dung = ?");
$stmt->execute([current_user_id()]);
$user = $stmt->fetch();

// Lấy đường dẫn avatar
$avatarUrl = 'assets/images/default-avatar.png'; // Nhớ tạo 1 ảnh mặc định nếu chưa có
if (!empty($user['anh_dai_dien']) && file_exists('uploads/avatars/' . $user['anh_dai_dien'])) {
    $avatarUrl = 'uploads/avatars/' . $user['anh_dai_dien'];
}

$pageTitle = 'Hồ sơ cá nhân - FoodMatch';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm text-center p-4 rounded-4">
                <img src="<?= e($avatarUrl) ?>" class="rounded-circle mx-auto mb-3" style="width:120px; height:120px; object-fit:cover; border: 3px solid #244b3b;">
                <h4 class="fw-bold"><?= e($user['ho_ten']) ?></h4>
                <p class="text-muted mb-3"><?= e($user['email']) ?></p>
                <span class="badge bg-success"><?= ucfirst($user['vai_tro']) ?></span>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <h4 class="fw-bold mb-4">Cập nhật thông tin</h4>
                <form id="profile-form">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Ảnh đại diện mới</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Họ và tên</label>
                            <input type="text" name="ho_ten" class="form-control" value="<?= e($user['ho_ten']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Số điện thoại</label>
                            <input type="text" name="so_dien_thoai" class="form-control" value="<?= e($user['so_dien_thoai']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ngày sinh</label>
                            <input type="date" name="ngay_sinh" class="form-control" value="<?= e($user['ngay_sinh']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Giới tính</label>
                            <select name="gioi_tinh" class="form-select">
                                <option value="">Chọn...</option>
                                <option value="nam" <?= $user['gioi_tinh']==='nam'?'selected':'' ?>>Nam</option>
                                <option value="nu" <?= $user['gioi_tinh']==='nu'?'selected':'' ?>>Nữ</option>
                                <option value="khac" <?= $user['gioi_tinh']==='khac'?'selected':'' ?>>Khác</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Giới thiệu bản thân</label>
                            <textarea name="gioi_thieu" class="form-control" rows="3"><?= e($user['gioi_thieu']) ?></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-4 w-100">Lưu thay đổi</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('profile-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('button');
    btn.disabled = true; btn.innerText = 'Đang lưu...';
    
    const formData = new FormData(this);
    try {
        const res = await fetch(window.FM.base + '/api/update_profile.php', {
            method: 'POST',
            headers: { 'X-CSRF-Token': window.FM.csrf },
            body: formData
        });
        const data = await res.json();
        alert(data.message);
        if (data.success) location.reload();
    } catch (err) { alert('Lỗi kết nối!'); }
    finally { btn.disabled = false; btn.innerText = 'Lưu thay đổi'; }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
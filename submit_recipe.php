<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$pageTitle = 'Đóng góp công thức - FoodMatch';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <h3 class="fw-bold mb-4">Chia sẻ công thức của bạn</h3>
                <form id="recipe-form" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên món ăn <span class="text-danger">*</span></label>
                        <input type="text" name="ten" class="form-control" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Calo (kcal)</label>
                            <input type="number" name="calo" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Thời gian nấu (phút)</label>
                            <input type="number" name="thoi_gian" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Khẩu phần (người)</label>
                            <input type="number" name="khau_phan" class="form-control" value="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nguyên liệu <span class="text-danger">*</span></label>
                        <textarea name="nguyen_lieu" class="form-control" rows="3" placeholder="VD: Thịt bò 200g, hành tím 2 củ..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Cách làm / Mô tả</label>
                        <textarea name="mo_ta" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Hình ảnh món ăn</label>
                        <input type="file" name="hinh_anh" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Gửi công thức</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('recipe-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('button');
    btn.disabled = true; btn.innerText = 'Đang gửi...';
    
    const formData = new FormData(this);
    try {
        const res = await fetch(window.FM.base + '/api/submit_recipe.php', {
            method: 'POST', headers: {'X-CSRF-Token': window.FM.csrf}, body: formData
        });
        const data = await res.json();
        alert(data.message);
        if(data.success) window.location.href = 'my_recipes.php';
    } catch(err) { alert('Lỗi kết nối!'); }
    finally { btn.disabled = false; btn.innerText = 'Gửi công thức'; }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$food = ['ten'=>'', 'mo_ta'=>'', 'calo'=>'', 'thoi_gian_nau'=>'', 'do_kho'=>'de', 'ma_vung_mien'=>1, 'ma_loai_mon'=>1];
$ingredientsStr = ''; $stepsStr = '';

if ($id > 0) {
    $stmt = db()->prepare("SELECT * FROM mon_an WHERE ma_mon_an = ?");
    $stmt->execute([$id]);
    $food = $stmt->fetch();
    
    // Tách nguyên liệu từ mô tả (nếu có)
    if (preg_match('/\[Nguyên liệu\]: (.*)/iu', $food['mo_ta'], $matches)) {
        $ingredientsStr = str_replace(', ', "\n", $matches[1]);
        $food['mo_ta'] = str_replace($matches[0], '', $food['mo_ta']); // Xóa phần nguyên liệu khỏi mô tả chính
    }
    
    // Lấy bước nấu
    $stmtStep = db()->prepare("SELECT noi_dung FROM buoc_thuc_hien WHERE ma_mon_an = ? ORDER BY thu_tu ASC");
    $stmtStep->execute([$id]);
    $stepsStr = implode("\n", $stmtStep->fetchAll(PDO::FETCH_COLUMN));
}

$pageTitle = $id > 0 ? 'Sửa món ăn' : 'Thêm món ăn';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <h3 class="fw-bold mb-4"><?= $pageTitle ?></h3>
                <form id="food-form">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên món <span class="text-danger">*</span></label>
                        <input type="text" name="ten" class="form-control" value="<?= e($food['ten']) ?>" required>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Calo</label>
                            <input type="number" name="calo" class="form-control" value="<?= e($food['calo']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Thời gian (phút)</label>
                            <input type="number" name="thoi_gian" class="form-control" value="<?= e($food['thoi_gian_nau']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Độ khó</label>
                            <select name="do_kho" class="form-select">
                                <option value="de" <?= $food['do_kho']=='de'?'selected':'' ?>>Dễ</option>
                                <option value="trung_binh" <?= $food['do_kho']=='trung_binh'?'selected':'' ?>>Trung bình</option>
                                <option value="kho" <?= $food['do_kho']=='kho'?'selected':'' ?>>Khó</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Mô tả ngắn</label>
                        <textarea name="mo_ta" class="form-control" rows="2"><?= e($food['mo_ta']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nguyên liệu (Mỗi dòng 1 nguyên liệu)</label>
                        <textarea name="nguyen_lieu" class="form-control" rows="4" placeholder="Thịt bò 200g&#10;Hành tím 2 củ"><?= e($ingredientsStr) ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Các bước nấu (Mỗi dòng 1 bước)</label>
                        <textarea name="buoc_nau" class="form-control" rows="5" placeholder="Sơ chế nguyên liệu...&#10;Xào thịt bò..."><?= e($stepsStr) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Lưu món ăn</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('food-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('button');
    btn.disabled = true; btn.innerText = 'Đang lưu...';
    
    const formData = new FormData(this);
    try {
        const res = await fetch(window.FM.base + '/api/admin_save_food.php', {
            method: 'POST', headers: {'X-CSRF-Token': window.FM.csrf}, body: formData
        });
        const data = await res.json();
        alert(data.message);
        if(data.success) window.location.href = 'admin_foods.php';
    } catch(err) { alert('Lỗi kết nối!'); }
    finally { btn.disabled = false; btn.innerText = 'Lưu món ăn'; }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
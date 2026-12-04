<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

$error = null;
$success = null;

// Lấy danh sách nhóm nguyên liệu để hiển thị trong dropdown
$nhomNL = db()->query("SELECT * FROM nhom_nguyen_lieu WHERE trang_thai = 'hien'")->fetchAll();

// XỬ LÝ THÊM / SỬA / XÓA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $ten = trim($_POST['ten'] ?? '');
        $ma_nhom = (int)($_POST['ma_nhom_nguyen_lieu'] ?? 0);
        $don_vi = trim($_POST['don_vi_chuan'] ?? 'g');
        $calo = (float)($_POST['calo_100'] ?? 0);
        
        if ($ten === '') {
            $error = 'Vui lòng nhập tên nguyên liệu.';
        } else {
            try {
                if ($action === 'add') {
                    $stmt = db()->prepare("INSERT INTO nguyen_lieu (ten, ten_khong_dau, ma_nhom_nguyen_lieu, don_vi_chuan, calo_100) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$ten, remove_accents($ten), $ma_nhom, $don_vi, $calo]);
                    $success = 'Thêm nguyên liệu thành công!';
                } else {
                    $id = (int)$_POST['ma_nguyen_lieu'];
                    $stmt = db()->prepare("UPDATE nguyen_lieu SET ten=?, ten_khong_dau=?, ma_nhom_nguyen_lieu=?, don_vi_chuan=?, calo_100=? WHERE ma_nguyen_lieu=?");
                    $stmt->execute([$ten, remove_accents($ten), $ma_nhom, $don_vi, $calo, $id]);
                    $success = 'Cập nhật nguyên liệu thành công!';
                }
            } catch (Throwable $e) {
                $error = 'Lỗi CSDL: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'delete') {
        try {
            $id = (int)$_POST['ma_nguyen_lieu'];
            db()->prepare("DELETE FROM nguyen_lieu WHERE ma_nguyen_lieu = ?")->execute([$id]);
            $success = 'Đã xóa nguyên liệu!';
        } catch (Throwable $e) {
            $error = 'Không thể xóa nguyên liệu này (có thể đang được dùng trong món ăn).';
        }
    }
}

// Lấy danh sách nguyên liệu
$ingredients = db()->query("SELECT * FROM nguyen_lieu ORDER BY ma_nguyen_lieu DESC")->fetchAll();

$pageTitle = 'Quản lý Nguyên liệu';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <h2 class="section-title mb-4">Quản lý Nguyên liệu</h2>

    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <div class="row g-4">
        <!-- FORM THÊM MỚI -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <h5 class="fw-bold mb-3" id="form-title">Thêm nguyên liệu mới</h5>
                <form method="POST" id="ingredient-form">
                    <input type="hidden" name="action" id="form-action" value="add">
                    <input type="hidden" name="ma_nguyen_lieu" id="form-id" value="">
                    
                    <div class="mb-3">
                        <label class="form-label">Tên nguyên liệu <span class="text-danger">*</span></label>
                        <input type="text" name="ten" id="form-ten" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nhóm nguyên liệu</label>
                        <select name="ma_nhom_nguyen_lieu" id="form-nhom" class="form-select" required>
                            <?php foreach ($nhomNL as $nhom): ?>
                                <option value="<?= $nhom['ma_nhom_nguyen_lieu'] ?>"><?= e($nhom['ten']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Đơn vị chuẩn</label>
                        <input type="text" name="don_vi_chuan" id="form-donvi" class="form-control" value="g">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Calo (trên 100g)</label>
                        <input type="number" step="0.01" name="calo_100" id="form-calo" class="form-control" value="0">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100" id="btn-submit">Lưu nguyên liệu</button>
                    <button type="button" class="btn btn-outline-secondary w-100 mt-2 d-none" id="btn-cancel" onclick="resetForm()">Hủy sửa</button>
                </form>
            </div>
        </div>

        <!-- BẢNG DANH SÁCH -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Tên</th>
                                <th>Đơn vị</th>
                                <th>Calo/100g</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ingredients as $ing): ?>
                                <tr>
                                    <td><?= $ing['ma_nguyen_lieu'] ?></td>
                                    <td class="fw-bold"><?= e($ing['ten']) ?></td>
                                    <td><?= e($ing['don_vi_chuan']) ?></td>
                                    <td><?= number_format((float)$ing['calo_100'], 2) ?> kcal</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick='editIngredient(<?= json_encode($ing) ?>)'>Sửa</button>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa nguyên liệu này?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="ma_nguyen_lieu" value="<?= $ing['ma_nguyen_lieu'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function editIngredient(data) {
    document.getElementById('form-title').innerText = 'Sửa nguyên liệu';
    document.getElementById('form-action').value = 'edit';
    document.getElementById('form-id').value = data.ma_nguyen_lieu;
    document.getElementById('form-ten').value = data.ten;
    document.getElementById('form-nhom').value = data.ma_nhom_nguyen_lieu;
    document.getElementById('form-donvi').value = data.don_vi_chuan;
    document.getElementById('form-calo').value = data.calo_100;
    
    document.getElementById('btn-submit').innerText = 'Cập nhật';
    document.getElementById('btn-cancel').classList.remove('d-none');
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('ingredient-form').reset();
    document.getElementById('form-title').innerText = 'Thêm nguyên liệu mới';
    document.getElementById('form-action').value = 'add';
    document.getElementById('form-id').value = '';
    
    document.getElementById('btn-submit').innerText = 'Lưu nguyên liệu';
    document.getElementById('btn-cancel').classList.add('d-none');
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
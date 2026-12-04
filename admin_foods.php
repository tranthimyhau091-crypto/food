<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

// Kiểm tra quyền Admin (tạm tắt để test)
// if (($_SESSION['role'] ?? '') !== 'admin') {
//     exit('Bạn không có quyền truy cập trang này.');
// }

$pdo = db();

// Xử lý Xóa mềm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_soft') {
    header('Content-Type: application/json; charset=utf-8');
    $id = (int) ($_POST['id'] ?? 0);
    $pdo->prepare("UPDATE mon_an SET trang_thai = 'an' WHERE ma_mon_an = ?")->execute([$id]);
    echo json_encode(['success' => true, 'message' => 'Đã ẩn món ăn thành công!'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Xử lý Thêm / Sửa (CÓ UPLOAD ẢNH & GÁN NHÃN CHẾ ĐỘ ĂN)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_food') {
    header('Content-Type: application/json; charset=utf-8');
    $id = (int) ($_POST['id'] ?? 0);
    $ten = trim($_POST['ten'] ?? '');
    $calo = (int) ($_POST['calo'] ?? 0);
    $thoiGian = (int) ($_POST['thoi_gian'] ?? 0);
    $doKho = $_POST['do_kho'] ?? 'de';
    $moTa = trim($_POST['mo_ta'] ?? '');
    $nguyenLieu = trim($_POST['nguyen_lieu'] ?? '');
    $cacBuoc = trim($_POST['cac_buoc'] ?? '');
    $dietTags = isset($_POST['diet_tags']) && is_array($_POST['diet_tags'])
        ? json_encode(array_values($_POST['diet_tags']), JSON_UNESCAPED_UNICODE)
        : '[]';

    // Xử lý upload ảnh
    $anhDaiDien = trim($_POST['anh_cu'] ?? '');
    if (isset($_FILES['anh_moi']) && $_FILES['anh_moi']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo((string) $_FILES['anh_moi']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $uploadDir = __DIR__ . '/assets/images/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }
            $filename = time() . '_' . random_int(100, 999) . '.' . $ext;
            if (move_uploaded_file($_FILES['anh_moi']['tmp_name'], $uploadDir . $filename)) {
                $anhDaiDien = $filename;
            }
        }
    }

    $fullMoTa = $moTa . "\n\n[Nguyên liệu]: " . str_replace("\n", ", ", $nguyenLieu);

    try {
        $pdo->beginTransaction();

        if ($id > 0) {
            // Sửa
            $pdo->prepare("UPDATE mon_an SET ten = ?, calo = ?, thoi_gian_chuan_bi = ?, do_kho = ?, mo_ta = ?, diet_tags = ?, anh_dai_dien = ? WHERE ma_mon_an = ?")
                ->execute([$ten, $calo, $thoiGian, $doKho, $fullMoTa, $dietTags, $anhDaiDien, $id]);
            // Xóa các bước cũ
            $pdo->prepare("DELETE FROM buoc_thuc_hien WHERE ma_mon_an = ?")->execute([$id]);
        } else {
            // Thêm mới
            $pdo->prepare("INSERT INTO mon_an (ten, calo, thoi_gian_chuan_bi, do_kho, mo_ta, diet_tags, anh_dai_dien, trang_thai) VALUES (?, ?, ?, ?, ?, ?, ?, 'da_duyet')")
                ->execute([$ten, $calo, $thoiGian, $doKho, $fullMoTa, $dietTags, $anhDaiDien]);
            $id = (int) $pdo->lastInsertId();
        }

        // Lưu các bước
        $steps = array_filter(explode("\n", $cacBuoc));
        $stmtStep = $pdo->prepare("INSERT INTO buoc_thuc_hien (ma_mon_an, thu_tu, noi_dung) VALUES (?, ?, ?)");
        $thuTu = 1;
        foreach ($steps as $step) {
            if (trim($step) !== '') {
                $stmtStep->execute([$id, $thuTu++, trim($step)]);
            }
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Lưu món ăn thành công!'], JSON_UNESCAPED_UNICODE);
    } catch (Throwable $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

$foods = $pdo->query("SELECT * FROM mon_an ORDER BY ma_mon_an DESC")->fetchAll();

$pageTitle = 'Quản lý Món ăn - Admin';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Quản lý Món ăn</h2>
        <button class="btn btn-primary" onclick="showForm()"><i class="bi bi-plus-lg"></i> Thêm món mới</button>
    </div>

    <!-- Form Thêm/Sửa -->
    <div id="food-form-box" class="card border-0 shadow-sm p-4 mb-4 d-none" style="border-radius: 15px;">
        <h4 id="form-title" class="fw-bold mb-3">Thêm món mới</h4>
        <form id="food-form" enctype="multipart/form-data">
            <input type="hidden" name="id" id="food-id" value="0">
            <input type="hidden" name="action" value="save_food">
            <input type="hidden" name="anh_cu" id="anh_cu" value="">
            <div class="row g-3">
                <div class="col-md-6"><label>Tên món</label><input type="text" name="ten" id="ten" class="form-control" required></div>
                <div class="col-md-2"><label>Calo</label><input type="number" name="calo" id="calo" class="form-control" required></div>
                <div class="col-md-2"><label>Thời gian (phút)</label><input type="number" name="thoi_gian" id="thoi_gian" class="form-control" required></div>
                <div class="col-md-2">
                    <label>Độ khó</label>
                    <select name="do_kho" id="do_kho" class="form-select">
                        <option value="de">Dễ</option>
                        <option value="trung_binh">Trung bình</option>
                        <option value="kho">Khó</option>
                    </select>
                </div>
                <div class="col-12"><label>Mô tả ngắn</label><textarea name="mo_ta" id="mo_ta" class="form-control" rows="2"></textarea></div>

                <div class="col-12 mt-3">
                    <label class="fw-bold">Gán nhãn Chế độ ăn (Phục vụ AI gợi ý):</label>
                    <div class="d-flex flex-wrap gap-3 mt-1">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="diet_tags[]" value="chay" id="tag_chay">
                            <label class="form-check-label" for="tag_chay">Ăn chay</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="diet_tags[]" value="eat_clean" id="tag_clean">
                            <label class="form-check-label" for="tag_clean">Eat Clean</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="diet_tags[]" value="keto" id="tag_keto">
                            <label class="form-check-label" for="tag_keto">Keto</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="diet_tags[]" value="low_carb" id="tag_low">
                            <label class="form-check-label" for="tag_low">Low-carb</label>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <label>Ảnh món ăn (JPG/PNG/WEBP)</label>
                    <input type="file" name="anh_moi" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6"><label>Nguyên liệu (Mỗi dòng 1 cái)</label><textarea name="nguyen_lieu" id="nguyen_lieu" class="form-control" rows="4" required></textarea></div>
                <div class="col-md-6"><label>Các bước nấu (Mỗi dòng 1 bước)</label><textarea name="cac_buoc" id="cac_buoc" class="form-control" rows="4" required></textarea></div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-success px-4">Lưu món ăn</button>
                <button type="button" class="btn btn-secondary px-4" onclick="hideForm()">Hủy</button>
            </div>
        </form>
    </div>

    <!-- Danh sách món ăn -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>Ảnh</th><th>Tên món</th><th>Calo</th><th>Trạng thái</th><th>Hành động</th></tr>
            </thead>
            <tbody>
                <?php foreach ($foods as $f): ?>
                    <tr id="row-<?= (int) $f['ma_mon_an'] ?>">
                        <td><?= (int) $f['ma_mon_an'] ?></td>
                        <td><img src="<?= e(food_image($f['anh_dai_dien'] ?? '', (int) $f['ma_mon_an'])) ?>" style="width:50px; height:50px; object-fit:cover; border-radius:8px;"></td>
                        <td class="fw-bold"><?= e($f['ten']) ?></td>
                        <td><?= e($f['calo'] ?? 'N/A') ?></td>
                        <td>
                            <span class="badge <?= $f['trang_thai'] === 'da_duyet' ? 'bg-success' : 'bg-secondary' ?> status-badge">
                                <?= $f['trang_thai'] === 'da_duyet' ? 'Đã duyệt' : 'Đã ẩn/Xóa' ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick='editFood(<?= json_encode($f, JSON_UNESCAPED_UNICODE) ?>)'><i class="bi bi-pencil"></i> Sửa</button>
                            <?php if ($f['trang_thai'] === 'da_duyet'): ?>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="<?= (int) $f['ma_mon_an'] ?>"><i class="bi bi-trash"></i> Xóa</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function showForm() { document.getElementById('food-form-box').classList.remove('d-none'); }
function hideForm() {
    document.getElementById('food-form-box').classList.add('d-none');
    document.getElementById('food-form').reset();
    document.getElementById('food-id').value = '0';
    document.getElementById('anh_cu').value = '';
    document.getElementById('form-title').innerText = 'Thêm món mới';
    document.querySelectorAll('input[name="diet_tags[]"]').forEach(cb => cb.checked = false);
}

function editFood(food) {
    showForm();
    document.getElementById('form-title').innerText = 'Sửa món ăn';
    document.getElementById('food-id').value = food.ma_mon_an;
    document.getElementById('anh_cu').value = food.anh_dai_dien || '';
    document.getElementById('ten').value = food.ten;
    document.getElementById('calo').value = food.calo ?? 0;
    document.getElementById('thoi_gian').value = food.thoi_gian_chuan_bi ?? 0;
    document.getElementById('do_kho').value = food.do_kho || 'de';
    const desc = String(food.mo_ta || '');
    document.getElementById('mo_ta').value = desc.split('[Nguyên liệu]:')[0].trim();

    if (desc.includes('[Nguyên liệu]:')) {
        let ing = desc.split('[Nguyên liệu]:')[1].trim();
        document.getElementById('nguyen_lieu').value = ing.split(',').map(s => s.trim()).join('\n');
    } else {
        document.getElementById('nguyen_lieu').value = '';
    }

    // Reset checkbox
    document.querySelectorAll('input[name="diet_tags[]"]').forEach(cb => cb.checked = false);
    // Tích lại các tag cũ
    if (food.diet_tags) {
        try {
            let tags = Array.isArray(food.diet_tags) ? food.diet_tags : JSON.parse(food.diet_tags);
            if (Array.isArray(tags)) {
                tags.forEach(tag => {
                    let cb = document.querySelector(`input[name="diet_tags[]"][value="${tag}"]`);
                    if (cb) cb.checked = true;
                });
            }
        } catch (err) {
            console.log('Parse diet_tags error:', err);
        }
    }

    document.getElementById('cac_buoc').value = 'Bước 1: \nBước 2: ';
}

document.getElementById('food-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const res = await fetch('', { method: 'POST', body: formData });
    const data = await res.json();
    if (data.success) { alert(data.message); location.reload(); }
    else alert(data.message);
});

document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', async function() {
        if (!confirm('Bạn có chắc muốn ẩn món này?')) return;
        const id = this.dataset.id;
        const formData = new FormData();
        formData.append('action', 'delete_soft');
        formData.append('id', id);

        const res = await fetch('', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) {
            document.querySelector(`#row-${id} .status-badge`).className = 'badge bg-secondary status-badge';
            document.querySelector(`#row-${id} .status-badge`).innerText = 'Đã ẩn/Xóa';
            this.remove();
        }
    });
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
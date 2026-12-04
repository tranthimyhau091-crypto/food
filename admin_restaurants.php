<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        die('Phiên làm việc không hợp lệ. Hãy tải lại trang.');
    }

    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $ten = trim($_POST['ten'] ?? '');
        $dia_chi = trim($_POST['dia_chi'] ?? '');
        $vi_do = (float) ($_POST['vi_do'] ?? 0);
        $kinh_do = (float) ($_POST['kinh_do'] ?? 0);
        $mo_cua = trim((string) ($_POST['gio_mo_cua'] ?? ''));
        $dong_cua = trim((string) ($_POST['gio_dong_cua'] ?? ''));

        // Nếu có nhập, kiểm tra định dạng HH:MM, nếu đúng thì nối thêm :00 cho chuẩn kiểu TIME của MySQL
        if ($mo_cua && preg_match('/^\d{2}:\d{2}$/', $mo_cua)) {
            $mo_cua .= ':00';
        }
        if ($dong_cua && preg_match('/^\d{2}:\d{2}$/', $dong_cua)) {
            $dong_cua .= ':00';
        }

        if ($mo_cua !== '' && !preg_match('/^\d{2}:\d{2}:\d{2}$/', $mo_cua)) {
            die('Giờ mở cửa không đúng định dạng hợp lệ.');
        }
        if ($dong_cua !== '' && !preg_match('/^\d{2}:\d{2}:\d{2}$/', $dong_cua)) {
            die('Giờ đóng cửa không đúng định dạng hợp lệ.');
        }

        if ($id > 0) {
            $pdo->prepare("UPDATE quan_an SET ten=?, dia_chi=?, vi_do=?, kinh_do=?, gio_mo_cua=?, gio_dong_cua=? WHERE ma_quan_an=?")
                ->execute([$ten, $dia_chi, $vi_do, $kinh_do, $mo_cua, $dong_cua, $id]);
        } else {
            $pdo->prepare("INSERT INTO quan_an (ten, dia_chi, vi_do, kinh_do, gio_mo_cua, gio_dong_cua) VALUES (?, ?, ?, ?, ?, ?)")
                ->execute([$ten, $dia_chi, $vi_do, $kinh_do, $mo_cua, $dong_cua]);
        }
        header("Location: admin_restaurants.php");
        exit;
    }
    if ($action === 'delete') {
        $pdo->prepare("UPDATE quan_an SET trang_thai='an' WHERE ma_quan_an=?")->execute([(int) ($_POST['id'] ?? 0)]);
        header("Location: admin_restaurants.php");
        exit;
    }
}

$restaurants = $pdo->query("SELECT * FROM quan_an ORDER BY ma_quan_an DESC")->fetchAll();
$pageTitle = 'Quản lý Quán ăn';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4">Quản lý Quán ăn</h2>
    <div class="row">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 p-4 mb-4">
                <h5 id="form-title">Thêm Quán ăn mới</h5>
                <form method="POST" id="res-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" id="res-id" value="0">
                    <div class="mb-2"><label>Tên quán</label><input type="text" name="ten" id="res-ten" class="form-control" required></div>
                    <div class="mb-2"><label>Địa chỉ</label><input type="text" name="dia_chi" id="res-diachi" class="form-control" required></div>
                    <div class="row mb-2">
                        <div class="col-6"><label>Vĩ độ (Lat)</label><input type="number" step="0.000001" name="vi_do" id="res-vido" class="form-control" placeholder="VD: 16.047" required></div>
                        <div class="col-6"><label>Kinh độ (Lng)</label><input type="number" step="0.000001" name="kinh_do" id="res-kinhdo" class="form-control" placeholder="VD: 108.206" required></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6"><label>Giờ mở</label><input type="time" name="gio_mo_cua" id="res-mo" class="form-control" required></div>
                        <div class="col-6"><label>Giờ đóng</label><input type="time" name="gio_dong_cua" id="res-dong" class="form-control" required></div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Lưu Quán ăn</button>
                    <button type="button" class="btn btn-secondary w-100 mt-2 d-none" id="btn-cancel-res" onclick="resetResForm()">Hủy</button>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Tên quán</th><th>Địa chỉ</th><th>Giờ mở</th><th>Hành động</th></tr></thead>
                    <tbody>
                        <?php foreach ($restaurants as $r): ?>
                            <tr>
                                <td class="fw-bold"><?= e($r['ten']) ?></td>
                                <td><?= e($r['dia_chi']) ?></td>
                                <td><?= date('H:i', strtotime($r['gio_mo_cua'])) ?> - <?= date('H:i', strtotime($r['gio_dong_cua'])) ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick='editRes(<?= json_encode($r, JSON_UNESCAPED_UNICODE) ?>)'>Sửa</button>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Ẩn quán ăn này?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $r['ma_quan_an'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Ẩn</button>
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
<script>
function editRes(data) {
    document.getElementById('form-title').innerText = 'Sửa Quán ăn';
    document.getElementById('res-id').value = data.ma_quan_an;
    document.getElementById('res-ten').value = data.ten;
    document.getElementById('res-diachi').value = data.dia_chi;
    document.getElementById('res-vido').value = data.vi_do;
    document.getElementById('res-kinhdo').value = data.kinh_do;
    document.getElementById('res-mo').value = data.gio_mo_cua;
    document.getElementById('res-dong').value = data.gio_dong_cua;
    document.getElementById('btn-cancel-res').classList.remove('d-none');
}
function resetResForm() {
    document.getElementById('form-title').innerText = 'Thêm Quán ăn mới';
    document.getElementById('res-id').value = '0';
    document.getElementById('btn-cancel-res').classList.add('d-none');
    document.getElementById('res-form').reset();
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
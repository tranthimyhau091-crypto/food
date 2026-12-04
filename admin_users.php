<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

// Kiểm tra quyền Admin (tạm tắt để test)
// if (($_SESSION['role'] ?? '') !== 'admin') {
//     exit('Bạn không có quyền truy cập trang này.');
// }

$pdo = db();

// Xử lý cập nhật trạng thái và quyền (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');
    $id = (int) ($_POST['id'] ?? 0);
    if ($_POST['action'] === 'toggle_status') {
        $stmt =$pdo->prepare("SELECT trang_thai FROM nguoi_dung WHERE ma_nguoi_dung = ?");
        $stmt->execute([$id]);$current = $stmt->fetchColumn();$newStatus = ($current === 'bi_khoa') ? 'hoat_dong' : 'bi_khoa';$pdo->prepare("UPDATE nguoi_dung SET trang_thai = ? WHERE ma_nguoi_dung = ?")->execute([$newStatus,$id]);
        echo json_encode(['success' => true, 'message' => 'Đã đổi trạng thái thành công!'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($_POST['action'] === 'change_role') {$role = $_POST['role'] ?? 'thanh_vien';$pdo->prepare("UPDATE nguoi_dung SET vai_tro = ? WHERE ma_nguoi_dung = ?")->execute([$role,$id]);
        echo json_encode(['success' => true, 'message' => 'Đã cập nhật quyền!'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// Lấy danh sách
$users =$pdo->query("SELECT * FROM nguoi_dung ORDER BY ma_nguoi_dung DESC")->fetchAll();
$currentId = current_user_id();

$pageTitle = 'Quản lý người dùng - Admin';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title mb-4">Quản lý Người dùng</h2>

    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" id="search-user" class="form-control" placeholder="Tìm tên, email...">
        </div>
        <div class="col-md-6">
            <select id="filter-status" class="form-select">
                <option value="">Tất cả trạng thái</option>
                <option value="hoat_dong">Đang hoạt động</option>
                <option value="bi_khoa">Bị khóa</option>
            </select>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th><th>Tên</th><th>Email</th><th>Quyền</th><th>Trạng thái</th><th>Hành động</th>
                </tr>
            </thead>
            <tbody id="user-table">
                <?php foreach ($users as$u): ?>
                    <tr class="user-row" data-name="<?= mb_strtolower(e($u['ho_ten'] . ' ' . $u['email'])) ?>" data-status="<?= e($u['trang_thai']) ?>">
                        <td><?= (int) $u['ma_nguoi_dung'] ?></td>
                        <td><?= e($u['ho_ten']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td>
                            <select class="form-select form-select-sm role-select" data-id="<?= (int) $u['ma_nguoi_dung'] ?>" <?= (int) $u['ma_nguoi_dung'] === (int)$currentId ? 'disabled' : '' ?>>
                                <option value="thanh_vien" <?= $u['vai_tro'] === 'thanh_vien' ? 'selected' : '' ?>>Thành viên</option>
                                <option value="admin" <?= $u['vai_tro'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </td>
                        <td>
                            <span class="badge <?= $u['trang_thai'] === 'bi_khoa' ? 'bg-danger' : 'bg-success' ?>">
                                <?= $u['trang_thai'] === 'bi_khoa' ? 'Bị khóa' : 'Hoạt động' ?>
                            </span>
                        </td>
                        <td>
                            <?php if ((int) $u['ma_nguoi_dung'] === (int)$currentId): ?>
                                <button class="btn btn-sm btn-secondary" disabled>Khóa (Bạn)</button>
                            <?php else: ?>
                                <button class="btn btn-sm <?= $u['trang_thai'] === 'bi_khoa' ? 'btn-outline-success' : 'btn-outline-danger' ?> btn-toggle-status" data-id="<?= (int) $u['ma_nguoi_dung'] ?>">
                                    <?= $u['trang_thai'] === 'bi_khoa' ? 'Mở khóa' : 'Khóa' ?>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Lọc và tìm kiếm
function filterTable() {
    const search = document.getElementById('search-user').value.toLowerCase();
    const status = document.getElementById('filter-status').value;

    document.querySelectorAll('.user-row').forEach(row => {
        const name = row.dataset.name;
        const rowStatus = row.dataset.status;
        const matchSearch = name.includes(search);
        const matchStatus = status === '' || rowStatus === status;
        row.style.display = (matchSearch && matchStatus) ? '' : 'none';
    });
}
document.getElementById('search-user').addEventListener('input', filterTable);
document.getElementById('filter-status').addEventListener('change', filterTable);

// Khóa / Mở khóa
document.querySelectorAll('.btn-toggle-status').forEach(btn => {
    btn.addEventListener('click', async function() {
        if (!confirm('Bạn có chắc muốn đổi trạng thái user này?')) return;
        const id = this.dataset.id;
        const formData = new FormData();
        formData.append('action', 'toggle_status');
        formData.append('id', id);

        const res = await fetch('', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) { alert(data.message); location.reload(); }
    });
});

// Đổi quyền
document.querySelectorAll('.role-select').forEach(sel => {
    sel.addEventListener('change', async function() {
        const id = this.dataset.id;
        const role = this.value;
        const formData = new FormData();
        formData.append('action', 'change_role');
        formData.append('id', id);
        formData.append('role', role);

        const res = await fetch('', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) alert(data.message);
    });
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$pageTitle = 'Công thức của tôi - FoodMatch';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Công thức của tôi</h2>
        <a href="<?= e(url('submit_recipe.php')) ?>" class="btn btn-warning fw-bold"><i class="bi bi-plus-lg"></i> Đóng góp công thức</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Hình ảnh</th>
                        <th>Tên món</th>
                        <th>Trạng thái</th>
                        <th>Lượt xem</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody id="my-recipes-body">
                    <tr><td colspan="5" class="text-center py-4"><div class="spinner-border text-success"></div></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function escapeHtml(val) {
    return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

document.addEventListener('DOMContentLoaded', async function() {
    try {
        const baseUrl = (window.FM && window.FM.base) ? window.FM.base : <?= json_encode(rtrim(url(''), '/')) ?>;
        const res = await fetch(baseUrl + '/api/get_my_recipes.php');
        const data = await res.json();
        const tbody = document.getElementById('my-recipes-body');

        if (!Array.isArray(data) || data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Bạn chưa có công thức nào.</td></tr>';
            return;
        }

        tbody.innerHTML = data.map(r => {
            let statusBadge = '';
            if (r.trang_thai === 'cho_duyet') {
                statusBadge = '<span class="badge bg-warning text-dark">Chờ duyệt</span>';
            } else if (r.trang_thai === 'da_duyet') {
                statusBadge = '<span class="badge bg-success">Đã duyệt</span>';
            } else if (r.trang_thai === 'tu_choi') {
                const reason = r.ly_do_tu_choi ? escapeHtml(r.ly_do_tu_choi) : 'Không có lý do';
                statusBadge = `<span class="badge bg-danger" data-bs-toggle="tooltip" title="Lý do: ${reason}">Từ chối (Rê chuột xem)</span>`;
            }

            const imgSrc = escapeHtml(r.image || '');
            const tenMon = escapeHtml(r.ten || '');
            const luotXem = Number(r.luot_xem || 0);
            const idMon = Number(r.ma_mon_an || 0);

            return `
                <tr>
                    <td><img src="${imgSrc}" alt="${tenMon}" style="width:60px; height:60px; object-fit:cover; border-radius:8px;"></td>
                    <td class="fw-bold">${tenMon}</td>
                    <td>${statusBadge}</td>
                    <td>${luotXem}</td>
                    <td>
                        <a href="<?= e(url('food_detail.php')) ?>?id=${idMon}" class="btn btn-sm btn-outline-primary">Xem</a>
                    </td>
                </tr>
            `;
        }).join('');

        if (window.bootstrap && typeof window.bootstrap.Tooltip === 'function') {
            tbody.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                new window.bootstrap.Tooltip(el);
            });
        }
    } catch (e) {
        console.error(e);
    }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
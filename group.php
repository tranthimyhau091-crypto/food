<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Gợi ý cho nhóm - FoodMatch';
require __DIR__ . '/includes/header.php';

// Lấy danh sách user để demo (Lấy tối đa 5 người)
$users = db()->query("SELECT ma_nguoi_dung, ho_ten FROM nguoi_dung LIMIT 5")->fetchAll();
?>
<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="section-title">Ăn gì cho cả nhóm?</h1>
        <p class="text-muted">Chọn các thành viên, AI sẽ tìm món an toàn cho tất cả (Không chứa dị ứng của bất kỳ ai).</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="filter-card mb-4 shadow-sm" style="border-radius: 15px;">
                <h5 class="mb-3">Chọn thành viên nhóm:</h5>
                <div class="d-flex flex-wrap gap-3">
                    <?php foreach($users as $u): ?>
                        <div class="form-check">
                            <input class="form-check-input member-check" type="checkbox" value="<?= $u['ma_nguoi_dung'] ?>" id="u<?= $u['ma_nguoi_dung'] ?>">
                            <label class="form-check-label fw-bold" for="u<?= $u['ma_nguoi_dung'] ?>">
                                <?= e($u['ho_ten']) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button id="btn-group-recommend" class="btn btn-primary w-100 mt-4 py-2 fw-bold">Tìm món chung</button>
            </div>
            
            <div id="group-result" class="row g-3"></div>
        </div>
    </div>
</div>

<script>
document.getElementById('btn-group-recommend').addEventListener('click', async function() {
    const members = Array.from(document.querySelectorAll('.member-check:checked')).map(cb => cb.value);
    if (members.length < 2) return alert('Vui lòng chọn ít nhất 2 người để tìm món chung!');

    const result = document.getElementById('group-result');
    result.innerHTML = '<div class="text-center w-100 py-4"><div class="spinner-border text-success"></div></div>';

    try {
        const res = await fetch(window.FM.base + '/api/group_recommend.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify({ members: members })
        });
        const data = await res.json();
        
        if (data.success && data.foods.length > 0) {
            result.innerHTML = data.foods.map(f => `
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100" style="border-radius: 15px;">
                        <img src="${f.image}" class="card-img-top" style="height:180px; object-fit:cover; border-radius: 15px 15px 0 0;">
                        <div class="card-body">
                            <h6 class="fw-bold">${f.ten}</h6>
                            <p class="small text-success mb-0"><i class="bi bi-check-circle-fill"></i> ${f.ly_do}</p>
                            <a href="food_detail.php?id=${f.id}" class="btn btn-sm btn-outline-success w-100 mt-3">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            `).join('');
        } else {
            result.innerHTML = `<div class="alert alert-warning w-100 text-center">${data.message || 'Không tìm thấy món nào phù hợp.'}</div>`;
        }
    } catch(e) {
        result.innerHTML = '<div class="alert alert-danger w-100 text-center">Lỗi kết nối API!</div>';
    }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
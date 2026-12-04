<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Tủ lạnh có gì? - FoodMatch';
$active = 'ingredient';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center mb-4">
            <h1 class="section-title">Tủ lạnh của bạn có gì?</h1>
            <p class="text-muted">Nhập nguyên liệu (cách nhau bằng dấu phẩy). AI sẽ báo % khớp và nhắc bạn mua gì.</p>
        </div>
        <div class="col-lg-8">
            <div class="input-group mb-4">
                <input type="text" id="ing-input" class="form-control form-control-lg" placeholder="VD: thịt bò, cà chua, trứng...">
                <button class="btn btn-primary px-4" id="btn-search-ing">Tìm món</button>
            </div>
            <div id="ing-result" class="row g-3"></div>
        </div>
    </div>
</div>

<script>
document.getElementById('btn-search-ing').addEventListener('click', async function() {
    const ingredients = document.getElementById('ing-input').value.trim();
    if (!ingredients) return;

    const resultDiv = document.getElementById('ing-result');
    resultDiv.innerHTML = '<div class="text-center w-100 py-4"><div class="spinner-border text-success"></div></div>';

    try {
        const res = await fetch(window.FM.base + '/api/ingredient_search.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify({ ingredients })
        });
        
        if (!res.ok) {
            const err = await res.json();
            resultDiv.innerHTML = `<div class="alert alert-danger w-100">${err.message || 'Lỗi máy chủ'}</div>`;
            return;
        }

        const data = await res.json();
        
        if (data.success && data.foods && data.foods.length > 0) {
            resultDiv.innerHTML = data.foods.map(f => {
                // Xử lý logic hiển thị nguyên liệu thiếu
                let missingHtml = '';
                if (f.missing.length > 0 && f.missing[0] === "Chưa có thông tin chi tiết nguyên liệu.") {
                    missingHtml = `<small class="text-secondary fst-italic">Món này chưa có dữ liệu nguyên liệu chi tiết.</small>`;
                } else if (f.missing.length === 0) {
                    missingHtml = `<small class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Bạn đã có đủ nguyên liệu!</small>`;
                } else {
                    missingHtml = `<small class="text-danger fw-bold">Cần mua thêm:</small><br>` + 
                                  f.missing.map(m => `<span class="badge bg-warning text-dark mt-1">${m}</span>`).join(' ');
                }

                return `
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <img src="${f.image}" class="card-img-top" style="height:150px; object-fit:cover;">
                            <div class="card-body">
                                <h6 class="fw-bold">${f.ten}</h6>
                                <div class="progress mb-2" style="height: 10px;">
                                    <div class="progress-bar bg-success" style="width: ${f.match_percent}%"></div>
                                </div>
                                <small class="text-success fw-bold">${f.match_percent}% nguyên liệu đã có sẵn</small>
                                
                                <div class="mt-2">
                                    ${missingHtml}
                                </div>
                                <a href="food_detail.php?id=${f.id}" class="btn btn-sm btn-outline-success w-100 mt-3">Xem cách làm</a>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        } else {
            resultDiv.innerHTML = `<div class="alert alert-info w-100 text-center">Không tìm thấy món nào phù hợp.<br><small>${data.message || ''}</small></div>`;
        }
    } catch(e) { 
        resultDiv.innerHTML = '<div class="alert alert-danger w-100">Lỗi kết nối đến máy chủ!</div>';
    }
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
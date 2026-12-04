<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'AI Phân tích ảnh & Dinh dưỡng';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center mb-4">
            <h1 class="section-title">Phân tích nguyên liệu bằng AI</h1>
            <p class="text-muted">Tải lên ảnh chụp nguyên liệu / món ăn (Lưu ý: Đặt tên file trùng với tên món để AI nhận diện chính xác nhất).</p>
        </div>
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <form id="upload-form">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tải lên ảnh chụp món ăn:</label>
                        <input type="file" id="image-input" name="image" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" id="btn-analyze">Quét ảnh ngay</button>
                </form>
                
                <div id="loading" class="text-center mt-4 d-none">
                    <div class="spinner-border text-success"></div>
                    <p class="mt-2 text-muted">AI đang phân tích hình ảnh...</p>
                </div>
                <div id="result-box" class="mt-4 d-none"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('upload-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const fileInput = document.getElementById('image-input');
    if (!fileInput.files[0]) return alert('Vui lòng chọn ảnh!');

    const loading = document.getElementById('loading');
    const box = document.getElementById('result-box');
    
    loading.classList.remove('d-none');
    box.classList.add('d-none');

    const formData = new FormData();
    formData.append('image', fileInput.files[0]);

    try {
        const res = await fetch(window.FM.base + '/api/analyze_image.php', {
            method: 'POST',
            headers: { 'X-CSRF-Token': window.FM.csrf },
            body: formData
        });
        
        const data = await res.json();
        loading.classList.add('d-none');
        box.classList.remove('d-none');

        if (data.success) {
            let html = `<h5 class="text-success mb-3">✅ AI nhận diện được:</h5><ul class="list-group mb-3">`;
            data.ingredients.forEach(i => {
                html += `<li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><strong>${i.ten}</strong> (~${i.khoi_luong}g)</span>
                            <span class="badge bg-info text-dark">Độ tin cậy: ${i.do_tin_cay}%</span>
                         </li>`;
            });
            html += `</ul>`;
            
            let calo = Math.round(data.total.calo);
            let dam = Math.round(data.total.dam * 10) / 10;
            let beo = Math.round(data.total.beo * 10) / 10;
            let bot = Math.round(data.total.bot * 10) / 10;

            html += `<div class="alert alert-info">
                        <strong>Tổng dinh dưỡng ước tính:</strong><br>
                        Calo: ${calo} kcal | Đạm: ${dam}g | Béo: ${beo}g | Bột: ${bot}g
                     </div>`;
            
            html += `<h5 class="mt-4 mb-3">🍲 Món ăn gợi ý:</h5><div class="row g-3">`;
            data.suggestions.forEach(f => {
                html += `<div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm">
                                <img src="${f.anh}" class="card-img-top" style="height:120px;object-fit:cover;">
                                <div class="card-body text-center p-2">
                                    <a href="food_detail.php?id=${f.ma_mon_an}" class="text-decoration-none text-dark fw-bold">${f.ten}</a>
                                </div>
                            </div>
                         </div>`;
            });
            html += `</div>`;
            box.innerHTML = html;
        } else {
            box.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    } catch (err) {
        loading.classList.add('d-none');
        box.classList.remove('d-none');
        box.innerHTML = `<div class="alert alert-danger">Lỗi kết nối đến máy chủ!</div>`;
    }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
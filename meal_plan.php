<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$pageTitle = 'Thực đơn tối ưu AI - FoodMatch';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="section-title text-success"><i class="bi bi-calendar-check"></i> Thực đơn tối ưu AI</h1>
        <p class="text-muted">AI tự động chia tỷ lệ Calo (Sáng 30% - Trưa 40% - Tối 30%) và chọn món không trùng lặp.</p>
        <button id="btn-gen-plan" class="btn btn-primary px-4 py-2 mt-2"><i class="bi bi-magic"></i> Tạo thực đơn 1 ngày</button>
    </div>

    <div class="row g-4" id="plan-result"></div>
</div>

<script>
document.getElementById('btn-gen-plan').addEventListener('click', async function() {
    this.disabled = true; this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> AI đang tính toán...';
    
    try {
        const res = await fetch(window.FM.base + '/api/generate_meal_plan.php', {
            method: 'POST', headers: { 'X-CSRF-Token': window.FM.csrf }
        });
        const data = await res.json();
        
        if(data.success) {
            alert(data.message);
            window.location.reload(); 
        } else {
            alert("Lỗi từ máy chủ: " + data.message);
        }
    } catch(e) { 
        alert("Lỗi kết nối mạng hoặc lỗi PHP (Hãy bấm F12 -> Network để xem chi tiết)!"); 
    }
    this.disabled = false; this.innerHTML = '<i class="bi bi-magic"></i> Tạo thực đơn 1 ngày';
});

document.addEventListener("DOMContentLoaded", async function() {
    try {
        const res = await fetch(window.FM.base + '/api/get_meal_plan.php');
        const data = await res.json();
        
        if(data.success && data.plan && data.plan.length > 0) {
            const result = document.getElementById('plan-result');
            let html = '';
            const buaNames = { 'sang': '🌅 Bữa Sáng (30%)', 'trua': '☀️ Bữa Trưa (40%)', 'toi': '🌙 Bữa Tối (30%)' };
            
            data.plan.forEach(item => {
                html += `
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-success text-white fw-bold">${buaNames[item.bua_an] || item.bua_an}</div>
                            <img src="${item.image}" class="card-img-top" style="height:180px; object-fit:cover;">
                            <div class="card-body">
                                <h5 class="fw-bold">${item.ten}</h5>
                                <p class="text-muted small mb-1"><i class="bi bi-fire"></i> ${item.calo} kcal</p>
                                <a href="food_detail.php?id=${item.id}" class="btn btn-sm btn-outline-success w-100 mt-2">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                `;
            });
            result.innerHTML = html;
        }
    } catch(e) { console.error("Lỗi load thực đơn:", e); }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
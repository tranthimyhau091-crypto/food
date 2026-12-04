<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Gợi ý dành riêng cho bạn - FoodMatch';
$active = 'foryou';
require __DIR__ . '/includes/header.php';

// Tính Calo
$caloToday = 0;
$caloTarget = 2000;
if (is_logged_in()) {
    try {
        $stmt = db()->prepare("SELECT SUM(m.calo) FROM nhat_ky_an_uong nk JOIN mon_an m ON nk.ma_mon_an = m.ma_mon_an WHERE nk.ma_nguoi_dung = ? AND nk.ngay_an = CURDATE()");
        $stmt->execute([current_user_id()]);
        $caloToday = (int) $stmt->fetchColumn();

        $stmtP = db()->prepare("SELECT muc_tieu_calo FROM ho_so_khau_vi WHERE ma_nguoi_dung = ?");
        $stmtP->execute([current_user_id()]);
        $caloTarget = (int) ($stmtP->fetchColumn() ?: 2000);
        if ($caloTarget <= 0) {
            $caloTarget = 2000;
        }
    } catch (Throwable $e) {
    }
}
?>

<div class="container py-5">
    <?php if (is_logged_in()): ?>
    <div class="alert alert-success d-flex justify-content-between align-items-center shadow-sm mb-4" style="border-radius: 15px;">
        <div><i class="bi bi-fire fs-4 text-danger"></i> <strong>Đã nạp:</strong> <?= number_format($caloToday) ?> / <?= number_format($caloTarget) ?> kcal</div>
        <div class="progress w-50" style="height: 10px;">
            <div class="progress-bar bg-success" style="width: <?= min(100, ($caloToday / $caloTarget) * 100) ?>%"></div>
        </div>
    </div>
    <?php endif; ?>

    <div class="text-center mb-4">
        <h1 class="section-title text-success"><i class="bi bi-stars"></i> Dành riêng cho bạn</h1>
        <p class="text-muted">Sử dụng thanh công cụ để AI hiểu bạn hơn.</p>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-lg-10 text-center">
            <div class="d-flex gap-2 flex-wrap justify-content-center">
                <button class="btn btn-primary tune-btn active" data-tune="all">Tất cả</button>
                <button class="btn btn-outline-danger tune-btn" data-tune="spicy"><i class="bi bi-fire"></i> Cay</button>
                <button class="btn btn-outline-info tune-btn" data-tune="light"><i class="bi bi-feather"></i> Thanh đạm</button>
                <button class="btn btn-outline-warning tune-btn" data-tune="quick"><i class="bi bi-lightning"></i> Nấu nhanh</button>
                <button class="btn btn-outline-success tune-btn" data-tune="cheap"><i class="bi bi-coin"></i> Tiết kiệm</button>
                <button class="btn btn-outline-dark tune-btn" data-tune="explore"><i class="bi bi-compass"></i> Món lạ</button>
            </div>

            <!-- Bộ chọn Ngữ cảnh (Thời tiết) -->
            <div class="d-flex gap-2 flex-wrap justify-content-center mt-3">
                <select id="weather-select" class="form-select w-auto">
                    <option value="binh_thuong">Thời tiết bình thường</option>
                    <option value="nong">Trời đang nóng</option>
                    <option value="lanh">Trời đang lạnh</option>
                    <option value="mua">Trời đang mưa</option>
                </select>
            </div>
        </div>
    </div>

    <!-- KHU VỰC QUẢN LÝ NGUYÊN LIỆU BỊ ẨN -->
    <div id="banned-section" class="row justify-content-center mb-4 d-none">
        <div class="col-lg-10">
            <div class="alert alert-warning d-flex align-items-center flex-wrap gap-2 shadow-sm" style="border-radius: 15px;">
                <strong><i class="bi bi-eye-slash"></i> Đang ẩn các nguyên liệu:</strong>
                <div id="banned-list" class="d-flex flex-wrap gap-2"></div>
                <button onclick="removeAllBanned()" class="btn btn-sm btn-outline-danger ms-auto">Bỏ ẩn tất cả</button>
            </div>
        </div>
    </div>

    <div class="row g-4" id="for-you-list"></div>
</div>

<script>
let currentTune = 'all';

function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, function(m) {
        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
    });
}

async function loadAI() {
    const weather = document.getElementById('weather-select').value;
    const list = document.getElementById('for-you-list');
    list.innerHTML = '<div class="text-center w-100 py-5"><div class="spinner-border text-success"></div></div>';

    try {
        const res = await fetch(window.FM.base + '/api/recommend.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify({ tune: currentTune, weather: weather })
        });
        const data = await res.json();

        if (data.success && data.foods && data.foods.length > 0) {
            list.innerHTML = data.foods.map(f => `
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 position-relative" style="border-radius: 15px;">
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2 fs-6">${f.score}%</span>
                        <img src="${f.image}" class="card-img-top" style="height: 180px; object-fit: cover; border-radius: 15px 15px 0 0;">
                        <div class="card-body pb-0">
                            <h5 class="fw-bold mb-1">${f.ten}</h5>
                            <small class="text-muted"><i class="bi bi-fire"></i> ${f.calo ?? 300} kcal</small>
                            <div class="alert alert-success py-2 mt-2" style="font-size: 12px;">
                                <i class="bi bi-robot"></i> <strong>AI:</strong> ${f.ly_do}
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 pt-0 pb-3">
                            <div class="d-flex gap-1">
                                <button onclick="sendFb(${f.id}, 'like')" class="btn btn-sm btn-outline-primary flex-fill" title="Thích"><i class="bi bi-hand-thumbs-up"></i></button>
                                <button onclick="sendFb(${f.id}, 'dislike')" class="btn btn-sm btn-outline-danger flex-fill" title="Không thích"><i class="bi bi-hand-thumbs-down"></i></button>
                                <button onclick="banIng(${f.id})" class="btn btn-sm btn-outline-secondary flex-fill" title="Ẩn nguyên liệu này"><i class="bi bi-eye-slash"></i></button>
                                <button onclick="sendFb(${f.id}, 'eaten')" class="btn btn-sm btn-success flex-fill"><i class="bi bi-check2-circle"></i> Đã ăn</button>
                            </div>
                            <a href="food_detail.php?id=${f.id}" class="btn btn-sm btn-link w-100 mt-1 text-decoration-none">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            `).join('');
        } else {
            list.innerHTML = `<div class="alert alert-warning w-100 text-center">${data.message || 'Không tìm thấy món nào phù hợp.'}</div>`;
        }
    } catch (e) {
        list.innerHTML = '<div class="alert alert-danger w-100 text-center">Lỗi kết nối API!</div>';
    }
}

document.querySelectorAll('.tune-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tune-btn').forEach(b => {
            b.classList.remove('active', 'btn-primary');
            b.classList.add('btn-outline-secondary');
        });
        this.classList.remove('btn-outline-secondary');
        this.classList.add('active', 'btn-primary');
        currentTune = this.dataset.tune;
        loadAI();
    });
});

document.getElementById('weather-select').addEventListener('change', loadAI);

async function sendFb(foodId, action, bannedIng = null) {
    try {
        const res = await fetch(window.FM.base + '/api/feedback.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify({ food_id: foodId, action: action, banned_ingredient: bannedIng })
        });
        const data = await res.json();

        if (data.success) {
            alert(data.message);
            if (action === 'eaten') {
                location.reload();
            } else {
                if (action === 'ban_ingredient') {
                    loadBanned();
                }
                loadAI();
            }
        } else {
            alert("Lỗi: " + (data.message || 'Không thể ghi nhận phản hồi.'));
        }
    } catch (e) {
        alert("Lỗi kết nối đến máy chủ!");
    }
}

function banIng(foodId) {
    let ing = prompt("Nhập nguyên liệu bạn không muốn thấy nữa (VD: hành, tôm, bơ...):");
    if (ing && ing.trim()) {
        sendFb(foodId, 'ban_ingredient', ing.trim());
    }
}

// --- QUẢN LÝ NGUYÊN LIỆU BỊ ẨN ---
async function loadBanned() {
    try {
        const res = await fetch(window.FM.base + '/api/manage_banned.php', {
            method: 'GET',
            headers: { 'X-CSRF-Token': window.FM.csrf }
        });
        const data = await res.json();

        const section = document.getElementById('banned-section');
        const list = document.getElementById('banned-list');

        if (data.success && data.banned && data.banned.length > 0) {
            section.classList.remove('d-none');
            list.innerHTML = data.banned.map(ing => `
                <span class="badge bg-white text-dark border border-warning fs-6">
                    ${escapeHtml(ing)}
                    <i class="bi bi-x-circle-fill text-danger ms-1 remove-banned-btn" style="cursor:pointer;" data-ing="${escapeHtml(ing)}" title="Bỏ ẩn"></i>
                </span>
            `).join('');

            list.querySelectorAll('.remove-banned-btn').forEach(icon => {
                icon.addEventListener('click', function() {
                    removeBanned(this.dataset.ing);
                });
            });
        } else {
            section.classList.add('d-none');
        }
    } catch (e) {
        console.error(e);
    }
}

async function removeBanned(ing) {
    const res = await fetch(window.FM.base + '/api/manage_banned.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
        body: JSON.stringify({ action: 'remove', ingredient: ing })
    });
    const data = await res.json();
    if (data.success) {
        loadBanned(); // Load lại danh sách ẩn
        loadAI();     // Load lại món ăn để món đó xuất hiện lại
    }
}

async function removeAllBanned() {
    if (!confirm('Bạn có chắc muốn bỏ ẩn tất cả nguyên liệu?')) return;
    const res = await fetch(window.FM.base + '/api/manage_banned.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
        body: JSON.stringify({ action: 'remove_all' })
    });
    const data = await res.json();
    if (data.success) {
        loadBanned();
        loadAI();
    }
}

document.addEventListener("DOMContentLoaded", function() {
    loadBanned();
    loadAI();
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
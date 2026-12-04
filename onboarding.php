<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

// Lấy 5 món ăn ngẫu nhiên chưa được đánh giá để khảo sát
$stmt = db()->prepare("SELECT ma_mon_an, ten, anh_dai_dien FROM mon_an 
                       WHERE trang_thai = 'da_duyet' 
                       AND ma_mon_an NOT IN (SELECT ma_mon_an FROM onboarding_danh_gia WHERE ma_nguoi_dung = ?) 
                       ORDER BY RAND() LIMIT 5");
$stmt->execute([current_user_id()]);
$foods = $stmt->fetchAll();

$pageTitle = 'Khảo sát khẩu vị - FoodMatch';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center mb-5">
            <span class="foods-label">BƯỚC KHỞI TẠO</span>
            <h1 class="section-title mt-2">Chào mừng bạn đến với FoodMatch!</h1>
            <p class="text-muted">Hãy đánh giá 5 món ăn dưới đây để AI hiểu rõ khẩu vị của bạn hơn (Bạn có thể bỏ qua).</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div id="onboarding-list">
                <?php foreach ($foods as $f): ?>
                    <div class="card border-0 shadow-sm mb-3 food-rate-item" data-id="<?= $f['ma_mon_an'] ?>">
                        <div class="card-body d-flex align-items-center">
                            <img src="<?= e(food_image($f['anh_dai_dien'], $f['ma_mon_an'])) ?>" class="rounded me-4" style="width: 100px; height: 100px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-3"><?= e($f['ten']) ?></h5>
                                <div class="rating-stars fs-3" style="color: #ccc; cursor: pointer;">
                                    <i class="bi bi-star star" data-val="1"></i>
                                    <i class="bi bi-star star" data-val="2"></i>
                                    <i class="bi bi-star star" data-val="3"></i>
                                    <i class="bi bi-star star" data-val="4"></i>
                                    <i class="bi bi-star star" data-val="5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="index.php" class="btn btn-outline-secondary">Bỏ qua</a>
                <button id="btn-save-onboarding" class="btn btn-primary px-5">Hoàn tất & Khám phá</button>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.food-rate-item').forEach(item => {
    let stars = item.querySelectorAll('.star');
    stars.forEach(star => {
        star.addEventListener('click', function() {
            let val = parseInt(this.dataset.val);
            item.dataset.rating = val;
            stars.forEach((s, index) => {
                if (index < val) {
                    s.classList.replace('bi-star', 'bi-star-fill');
                    s.style.color = '#bd8052';
                } else {
                    s.classList.replace('bi-star-fill', 'bi-star');
                    s.style.color = '#ccc';
                }
            });
        });
    });
});

document.getElementById('btn-save-onboarding').addEventListener('click', async function() {
    const ratings = [];
    document.querySelectorAll('.food-rate-item').forEach(item => {
        if (item.dataset.rating) {
            ratings.push({ id: item.dataset.id, sao: item.dataset.rating });
        }
    });

    if (ratings.length === 0) {
        window.location.href = 'index.php';
        return;
    }

    this.disabled = true;
    this.innerText = 'Đang lưu...';

    try {
        const res = await fetch(window.FM.base + '/api/onboarding.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify({ ratings })
        });
        const data = await res.json();
        if (data.success) {
            window.location.href = 'index.php';
        } else {
            alert(data.message);
            this.disabled = false;
            this.innerText = 'Hoàn tất & Khám phá';
        }
    } catch(e) { alert('Lỗi kết nối!'); }
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
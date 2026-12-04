<?php
require __DIR__ . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);

try {
    $pdo = db();

    // 1. Lấy thông tin món ăn
    $stmt = $pdo->prepare('SELECT * FROM mon_an WHERE ma_mon_an = ?');
    $stmt->execute([$id]);
    $food = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$food) {
        http_response_code(404);
        exit('Không tìm thấy món ăn.');
    }

    // 2. Phân quyền xem món chưa duyệt
    if ($food['trang_thai'] !== 'da_duyet') {
        $uid     = is_logged_in() ? (int)current_user_id() : 0;
        $ownerId = (int)($food['ma_nguoi_tao'] ?? 0);
        $isOwner = $uid > 0 && $uid === $ownerId;
        $isAdmin = ($_SESSION['role'] ?? '') === 'admin';
        if (!$isOwner && !$isAdmin) {
            http_response_code(404);
            exit('Món ăn này đang chờ duyệt hoặc đã bị ẩn.');
        }
    }

    // 3. Tăng lượt xem
    $pdo->prepare('UPDATE mon_an SET luot_xem = luot_xem + 1 WHERE ma_mon_an = ?')->execute([$id]);

    // 4. Lấy đánh giá
    $stmt = $pdo->prepare('SELECT AVG(so_sao) AS avg_rating, COUNT(*) AS total FROM danh_gia WHERE ma_mon_an = ?');
    $stmt->execute([$id]);
    $summary = $stmt->fetch();

    // 5. Lấy nguyên liệu (Ưu tiên DB, nếu trống thì bóc tách từ [Nguyên liệu]: ... trong mô tả)
    $stmt = $pdo->prepare('
        SELECT nl.ten, manl.dinh_luong, manl.don_vi 
        FROM mon_an_nguyen_lieu manl 
        JOIN nguyen_lieu nl ON manl.ma_nguyen_lieu = nl.ma_nguyen_lieu 
        WHERE manl.ma_mon_an = ?
        ORDER BY manl.thu_tu ASC
    ');
    $stmt->execute([$id]);
    $ingredients = $stmt->fetchAll();

    if (!$ingredients && preg_match('/\[Nguyên liệu\]:\s*(.*)/i', $food['mo_ta'] ?? '', $matches)) {
        $ingString = trim(explode("\n", $matches[1])[0]);
        $ingArray = explode(',', $ingString);
        foreach ($ingArray as $ing) {
            $trimmed = trim($ing);
            if ($trimmed !== '') {
                $ingredients[] = ['ten' => $trimmed, 'dinh_luong' => 'Vừa đủ', 'don_vi' => ''];
            }
        }
    }

    // 6. Lấy các bước thực hiện (Tự động tạo 3 bước mẫu nếu DB trống)
    $stmt = $pdo->prepare('SELECT * FROM buoc_thuc_hien WHERE ma_mon_an = ? ORDER BY thu_tu ASC');
    $stmt->execute([$id]);
    $steps = $stmt->fetchAll();

    if (!$steps) {
        $steps = [
            ['thu_tu' => 1, 'noi_dung' => 'Sơ chế và rửa sạch các nguyên liệu đã chuẩn bị.', 'thoi_gian_phut' => 5],
            ['thu_tu' => 2, 'noi_dung' => 'Bắc bếp, đun nóng dầu mỡ và bắt đầu chế biến món ăn.', 'thoi_gian_phut' => 15],
            ['thu_tu' => 3, 'noi_dung' => 'Nêm nếm gia vị vừa ăn, tắt bếp và trình bày ra đĩa.', 'thoi_gian_phut' => 2]
        ];
    }

    // 7. Món tương tự (fallback)
    $stmt = $pdo->prepare('SELECT ma_mon_an, ten, anh_dai_dien FROM mon_an WHERE ma_loai_mon = ? AND ma_mon_an != ? AND trang_thai = "da_duyet" LIMIT 4');
    $stmt->execute([$food['ma_loai_mon'] ?? 0, $id]);
    $fallbackSimilar = $stmt->fetchAll();

} catch (Throwable $error) {
    error_log('Lỗi: ' . $error->getMessage());
    // SỬA: không lộ lỗi
    exit('Không thể tải chi tiết món ăn.');
}

$image = food_image($food['anh_dai_dien'], $id);
$pageTitle = $food['ten'] . ' - FoodMatch';
$active = 'foods';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Cột trái: Ảnh -->
        <div class="col-lg-5">
            <img src="<?= e($image) ?>" alt="<?= e($food['ten']) ?>" class="img-fluid rounded-4 shadow-sm w-100" style="object-fit: cover; max-height: 500px;">
        </div>

        <!-- Cột phải: Thông tin -->
        <div class="col-lg-7">
            <h1 class="mb-2 text-primary-dark fw-bold"><?= e($food['ten']) ?></h1>
            
            <?php
            // Cảnh báo dị ứng
            $allergyWarning = false;
            if (is_logged_in()) {
                $stmtAllergy = db()->prepare("SELECT di_ung FROM ho_so_khau_vi WHERE ma_nguoi_dung = ?");
                $stmtAllergy->execute([current_user_id()]);
                $allergies = json_decode($stmtAllergy->fetchColumn() ?: '[]', true);
                
                $allergyMap = ['hai_san'=>'tôm|cua|mực|cá|hải sản', 'dau_phong'=>'lạc|đậu phộng', 'sua'=>'sữa|bơ|phô mai'];
                if (is_array($allergies)) {
                    foreach ($allergies as $a) {
                        if (isset($allergyMap[$a]) && preg_match('/('.$allergyMap[$a].')/iu', $food['mo_ta'])) {
                            $allergyWarning = true;
                        }
                    }
                }
            }
            if ($allergyWarning): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> <strong>Cảnh báo:</strong> Món ăn này có thể chứa nguyên liệu bạn bị dị ứng. Hãy kiểm tra kỹ!</div>
            <?php endif; ?>

            <p class="text-muted mb-4">
                <span class="text-warning fw-bold">★ <?= number_format((float)($summary['avg_rating'] ?? 0), 1) ?></span> 
                (<?= (int)($summary['total'] ?? 0) ?> đánh giá) · <?= number_format($food['luot_xem'] ?? 0) ?> lượt xem
            </p>

            <p class="fs-5 mb-4"><?= nl2br(e($food['mo_ta'])) ?></p>

            <!-- Thông số nhanh -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="info-box p-3 text-center">
                        <small class="text-muted d-block">Calo</small>
                        <strong class="fs-5 text-primary"><?= isset($food['calo']) && $food['calo'] !== null && $food['calo'] !== '' ? (int) $food['calo'] : 'N/A' ?></strong>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="info-box p-3 text-center">
                        <small class="text-muted d-block">Thời gian</small>
                        <strong class="fs-5 text-primary"><?= (int)$food['thoi_gian_chuan_bi'] + (int)$food['thoi_gian_nau'] ?>'</strong>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="info-box p-3 text-center">
                        <small class="text-muted d-block">Độ khó</small>
                        <strong class="fs-5 text-primary"><?= e(ucfirst(str_replace('_', ' ', (string) $food['do_kho']))) ?></strong>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="info-box p-3 text-center">
                        <small class="text-muted d-block">Khẩu phần</small>
                        <strong class="fs-5 text-primary"><?= e((string) $food['khau_phan']) ?> người</strong>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="info-box p-3 text-center">
                        <small class="text-muted d-block">Protein</small>
                        <strong class="fs-5 text-primary"><?= e((string) ($food['protein'] ?? 0)) ?>g</strong>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="info-box p-3 text-center">
                        <small class="text-muted d-block">Carbs</small>
                        <strong class="fs-5 text-primary"><?= e((string) ($food['carbs'] ?? 0)) ?>g</strong>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="info-box p-3 text-center">
                        <small class="text-muted d-block">Chất béo</small>
                        <strong class="fs-5 text-primary"><?= e((string) ($food['fat'] ?? 0)) ?>g</strong>
                    </div>
                </div>
            </div>

            <!-- Cụm nút thao tác -->
            <div class="d-flex gap-2 flex-wrap mt-3">
                <button id="btn-fav" data-id="<?= $id ?>" class="btn btn-outline-danger">
                    <i class="bi bi-heart"></i> Yêu thích
                </button>
                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#collectionModal">
                    <i class="bi bi-folder-plus"></i> Lưu vào Bộ sưu tập
                </button>
                <a href="compare_foods.php?id1=<?= $id ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left-right"></i> So sánh
                </a>
                <a href="cook_mode.php?id=<?= $id ?>" class="btn btn-success">
                    <i class="bi bi-play-circle"></i> Chế độ nấu
                </a>
            </div>
        </div>
    </div>

    <div class="row mt-5 g-5">
        <!-- Nguyên liệu -->
        <div class="col-lg-4">
            <h4 class="fw-bold mb-3 border-bottom pb-2">Nguyên liệu</h4>
            <ul class="list-group list-group-flush">
                <?php foreach ($ingredients as $ing): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0">
                        <?= e($ing['ten']) ?>
                        <span class="badge bg-secondary rounded-pill"><?= e((string) $ing['dinh_luong']) ?> <?= e((string) $ing['don_vi']) ?></span>
                    </li>
                <?php endforeach; ?>
                <?php if (!$ingredients): ?>
                    <p class="text-muted">Đang cập nhật...</p>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Các bước thực hiện -->
        <div class="col-lg-8">
            <h4 class="fw-bold mb-3 border-bottom pb-2">Các bước thực hiện</h4>
            <?php foreach ($steps as $index => $step): ?>
                <div class="d-flex mb-4">
                    <div class="me-3">
                        <span class="badge bg-primary rounded-circle p-3 fs-5"><?= (int) $step['thu_tu'] ?></span>
                    </div>
                    <div>
                        <p class="mb-1 fs-5"><?= nl2br(e($step['noi_dung'])) ?></p>
                        <?php if (!empty($step['thoi_gian_phut'])): ?>
                            <small class="text-muted"><i class="bi bi-clock me-1"></i> Khoảng <?= (int) $step['thoi_gian_phut'] ?> phút</small>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$steps): ?>
                <p class="text-muted">Đang cập nhật...</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Phần Đánh giá cộng đồng -->
    <hr class="my-5">
    <div class="row">
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4">Đánh giá từ cộng đồng</h4>
            
            <div class="mb-4">
                <button class="btn btn-warning fw-bold me-2" data-bs-toggle="modal" data-bs-target="#reviewModal">
                    <i class="bi bi-star-fill"></i> Viết đánh giá của bạn
                </button>
                <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#reportModal">
                    <i class="bi bi-flag"></i> Báo cáo sai thông tin
                </button>
            </div>
            
            <div id="reviews-list">
                <!-- JS sẽ render danh sách đánh giá vào đây -->
            </div>
        </div>
    </div>

    <!-- Món tương tự (AI) -->
    <div class="mt-5 pt-4 border-top">
        <h4 class="fw-bold mb-4"><i class="bi bi-robot text-success"></i> Món tương tự (AI Phân tích)</h4>
        <div class="row g-4">
            <?php
            $renderedAiSimilar = false;
            if (class_exists('FoodRecommender')) {
                try {
                    $recommender = new FoodRecommender($pdo);
                    $similarList = $recommender->similar($id, 4);

                    if (!empty($similarList)) {
                        foreach ($similarList as $sim):
                            $simId = (int) ($sim['id'] ?? 0);
                            if ($simId <= 0) continue;
                            $simFood = fetch_food($simId);
                            if (!$simFood) continue;
                            $renderedAiSimilar = true;
                            $similarity = $sim['similarity'] ?? null;
            ?>
                            <div class="col-6 col-md-3">
                                <a href="food_detail.php?id=<?= $simId ?>" class="text-decoration-none">
                                    <div class="card h-100 border-0 shadow-sm position-relative">
                                        <?php if ($similarity !== null): ?>
                                            <span class="badge bg-info position-absolute top-0 end-0 m-1">Khớp <?= e((string) $similarity) ?>%</span>
                                        <?php endif; ?>
                                        <img src="<?= e(food_image($simFood['anh_dai_dien'] ?? '', $simId)) ?>" class="card-img-top" style="height:150px; object-fit:cover;">
                                        <div class="card-body p-2 text-center">
                                            <h6 class="text-dark mb-1" style="font-size: 14px;"><?= e($simFood['ten']) ?></h6>
                                        </div>
                                    </div>
                                </a>
                            </div>
            <?php
                        endforeach;
                    }
                } catch (Throwable $e) { error_log('Lỗi gợi ý AI: ' . $e->getMessage()); }
            }

            if (!$renderedAiSimilar):
                foreach ($fallbackSimilar as $sim):
            ?>
                    <div class="col-6 col-md-3">
                        <a href="food_detail.php?id=<?= (int) $sim['ma_mon_an'] ?>" class="text-decoration-none">
                            <div class="card h-100 border-0 shadow-sm">
                                <img src="<?= e(food_image($sim['anh_dai_dien'], (int) $sim['ma_mon_an'])) ?>" class="card-img-top" style="height:150px; object-fit:cover;">
                                <div class="card-body p-2 text-center">
                                    <h6 class="text-dark mb-0" style="font-size: 14px;"><?= e($sim['ten']) ?></h6>
                                </div>
                            </div>
                        </a>
                    </div>
            <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</div>

<!-- Modal Viết Đánh Giá -->
<div class="modal fade" id="reviewModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Đánh giá món ăn</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <label class="fw-bold mb-2">Chấm điểm (1-5 sao):</label>
        <select id="rating-score" class="form-select mb-3">
            <option value="5">⭐⭐⭐⭐⭐ (Tuyệt vời)</option>
            <option value="4">⭐⭐⭐⭐ (Ngon)</option>
            <option value="3">⭐⭐⭐ (Bình thường)</option>
            <option value="2">⭐⭐ (Không ngon lắm)</option>
            <option value="1">⭐ (Tệ)</option>
        </select>
        <label class="fw-bold mb-2">Cảm nghĩ của bạn:</label>
        <textarea id="rating-content" class="form-control mb-3" rows="4" placeholder="Món ăn này thế nào?"></textarea>
        <button id="btn-submit-review" class="btn btn-primary w-100" data-id="<?= $id ?>">Gửi đánh giá</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Báo Cáo -->
<div class="modal fade" id="reportModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title text-danger">Báo cáo sai thông tin</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <textarea id="report-reason" class="form-control mb-3" rows="3" placeholder="Nhập lý do (VD: Sai nguyên liệu, sai hình ảnh...)"></textarea>
        <button id="btn-report" class="btn btn-danger w-100" data-id="<?= $id ?>">Gửi báo cáo</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Bộ Sưu Tập -->
<div class="modal fade" id="collectionModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Lưu vào bộ sưu tập</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="input-group mb-3">
            <input type="text" id="new-collection-name" class="form-control" placeholder="Tạo bộ sưu tập mới...">
            <button class="btn btn-primary" onclick="createCollection(<?= $id ?>)">Tạo</button>
        </div>
        <hr>
        <div id="collection-list">Đang tải...</div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Log lịch sử xem
    fetch(window.FM.base + '/api/log_history.php', {
        method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ma_mon_an: <?= $id ?>})
    }).catch(e => console.log('Log history error:', e));

    // 2. Xử lý Yêu thích
    const btnFav = document.getElementById('btn-fav');
    if (btnFav) {
        btnFav.addEventListener('click', async function() {
            const btn = this; btn.disabled = true;
            try {
                const res = await fetch(window.FM.base + '/api/toggle_favorite_food.php', {
                    method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf || ''}, 
                    body: JSON.stringify({ma_mon_an: <?= $id ?>})
                });
                if (res.status === 401) return alert('Vui lòng đăng nhập để lưu món yêu thích!');
                const data = await res.json();
                alert(data.message);
                if(data.status === 'added') btn.classList.replace('btn-outline-danger', 'btn-danger');
                else btn.classList.replace('btn-danger', 'btn-outline-danger');
            } catch (e) { alert('Có lỗi xảy ra!'); } finally { btn.disabled = false; }
        });
    }

    // 3. Gửi đánh giá
    const btnSubmitReview = document.getElementById('btn-submit-review');
    if (btnSubmitReview) {
        btnSubmitReview.addEventListener('click', async function() {
            const btn = this; btn.disabled = true;
            try {
                const res = await fetch(window.FM.base + '/api/submit_review.php', {
                    method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf},
                    body: JSON.stringify({
                        food_id: btn.dataset.id,
                        rating: document.getElementById('rating-score').value,
                        noi_dung: document.getElementById('rating-content').value
                    })
                });
                const textData = await res.text();
                try {
                    const data = JSON.parse(textData);
                    alert(data.message);
                    if(data.success) location.reload();
                } catch (err) { alert("LỖI TỪ SERVER:\n\n" + textData); }
            } catch (error) { alert("Lỗi kết nối mạng!"); } finally { btn.disabled = false; }
        });
    }

    // 4. Gửi báo cáo
    const btnReport = document.getElementById('btn-report');
    if (btnReport) {
        btnReport.addEventListener('click', async function() {
            try {
                const res = await fetch(window.FM.base + '/api/report_info.php', {
                    method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf},
                    body: JSON.stringify({ma_doi_tuong: this.dataset.id, ly_do: document.getElementById('report-reason').value})
                });
                const data = await res.json();
                alert(data.message);
                if(data.success) bootstrap.Modal.getInstance(document.getElementById('reportModal')).hide();
            } catch (e) { alert("Lỗi kết nối!"); }
        });
    }

    // 5. Load danh sách đánh giá
    loadReviews();
});

async function loadReviews() {
    const list = document.getElementById('reviews-list');
    if (!list) return;
    try {
        const res = await fetch(window.FM.base + `/api/get_reviews.php?food_id=<?= $id ?>`);
        const textData = await res.text();
        try {
            const data = JSON.parse(textData);
            if (data.error) { list.innerHTML = `<p class="text-danger">${data.error}</p>`; return; }
            if (!Array.isArray(data) || data.length === 0) {
                list.innerHTML = '<p class="text-muted">Chưa có đánh giá nào. Hãy là người đầu tiên!</p>';
                return;
            }
            list.innerHTML = data.map(r => `
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold">${r.ho_ten || 'Người dùng'}</h6>
                            <span class="text-warning">${'⭐'.repeat(r.so_sao || 0)}</span>
                        </div>
                        <small class="text-muted">${new Date(r.ngay_tao).toLocaleDateString('vi-VN')}</small>
                        <p class="mt-2 mb-2">${r.noi_dung || '<i>(Không có nội dung)</i>'}</p>
                        <button class="btn btn-sm btn-outline-secondary" onclick="voteHelpful(${r.ma_danh_gia})">
                            <i class="bi bi-hand-thumbs-up"></i> Hữu ích (${r.so_huu_ich || 0})
                        </button>
                    </div>
                </div>
            `).join('');
        } catch (parseErr) {
            list.innerHTML = '<p class="text-danger">Lỗi Server: Dữ liệu trả về không hợp lệ.</p>';
        }
    } catch(e) { list.innerHTML = '<p class="text-danger">Không thể kết nối máy chủ.</p>'; }
}

async function voteHelpful(id) {
    try {
        const res = await fetch(window.FM.base + '/api/vote_helpful.php', {
            method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf},
            body: JSON.stringify({review_id: id})
        });
        const textData = await res.text();
        try {
            const data = JSON.parse(textData);
            alert(data.message);
            if(data.success) loadReviews();
        } catch (err) { alert("LỖI TỪ SERVER:\n\n" + textData); }
    } catch(e) { alert("Không thể kết nối đến máy chủ."); }
}

async function createCollection(maMon) {
    const ten = document.getElementById('new-collection-name').value;
    if(!ten) return;
    const res = await fetch(window.FM.base + '/api/manage_collections.php', {
        method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf}, body: JSON.stringify({action:'create', ten})
    });
    const data = await res.json();
    if(data.success) {
        document.getElementById('new-collection-name').value = '';
        document.getElementById('collectionModal').dispatchEvent(new Event('show.bs.modal'));
    } else { alert(data.message); }
}

async function addFoodToCollection(maMon) {
    const selected = document.querySelector('input[name="col_radio"]:checked');
    if(!selected) return alert('Vui lòng chọn 1 bộ sưu tập');
    const res = await fetch(window.FM.base + '/api/manage_collections.php', {
        method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf}, body: JSON.stringify({action:'add_food', ma_bo_suu_tap: selected.value, ma_mon_an: maMon})
    });
    const data = await res.json();
    alert(data.message);
    if(data.success) bootstrap.Modal.getInstance(document.getElementById('collectionModal')).hide();
}

const collectionModal = document.getElementById('collectionModal');
if (collectionModal) {
    collectionModal.addEventListener('show.bs.modal', async function () {
        const list = document.getElementById('collection-list');
        list.innerHTML = '<div class="text-center py-2"><div class="spinner-border spinner-border-sm text-success"></div> Đang tải...</div>';
        try {
            const res = await fetch(window.FM.base + '/api/get_collections.php');
            if (res.status === 401) { list.innerHTML = '<p class="text-danger small">Lỗi xác thực, hãy tải lại trang.</p>'; return; }
            const data = await res.json();
            if(!Array.isArray(data) || data.length === 0) { list.innerHTML = '<p class="text-muted small">Chưa có bộ sưu tập nào.</p>'; return; }
            list.innerHTML = data.map(b => `
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="col_radio" value="${b.ma_bo_suu_tap}" id="col_${b.ma_bo_suu_tap}">
                    <label class="form-check-label fw-bold" for="col_${b.ma_bo_suu_tap}">${b.ten_bo_suu_tap}</label>
                </div>
            `).join('') + `<button class="btn btn-success w-100 mt-2" onclick="addFoodToCollection(<?= $id ?>)">Thêm món vào bộ sưu tập đã chọn</button>`;
        } catch (e) { list.innerHTML = '<p class="text-danger small">Không thể kết nối máy chủ.</p>'; }
    });
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
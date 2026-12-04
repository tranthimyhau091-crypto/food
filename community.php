<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Bảng tin cộng đồng - FoodMatch';
$active = 'community';
$currentUserId = is_logged_in() ? (int) current_user_id() : 0;
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <!-- Cột trái: Đăng bài & Bảng tin -->
        <div class="col-lg-8">
            <h2 class="section-title mb-4">Bảng tin ẩm thực</h2>

            <?php if (is_logged_in()): ?>
            <!-- Form đăng bài -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form id="post-form" enctype="multipart/form-data">
                        <textarea name="noi_dung" class="form-control mb-2" rows="3" placeholder="Hôm nay bạn ăn gì? Chia sẻ với mọi người nhé..." required></textarea>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <label for="post-image" class="btn btn-sm btn-outline-secondary mb-0"><i class="bi bi-image"></i> Thêm ảnh</label>
                                <input type="file" id="post-image" name="hinh_anh" class="d-none" accept="image/*">
                                <select name="quyen_hien_thi" class="form-select form-select-sm d-inline-block w-auto ms-2">
                                    <option value="cong_khai">Công khai</option>
                                    <option value="rieng_tu">Chỉ mình tôi</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold">Đăng bài</button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- Danh sách bài viết -->
            <div id="feed-container">
                <div class="text-center py-5"><div class="spinner-border text-success"></div></div>
            </div>
        </div>

        <!-- Cột phải: Gợi ý, công thức mới -->
        <div class="col-lg-4 d-none d-lg-block">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white fw-bold">Công thức mới nhất</div>
                <div class="card-body" id="new-recipes-list">
                    <!-- Load bằng AJAX -->
                </div>
            </div>
            <a href="submit_recipe.php" class="btn btn-warning w-100 fw-bold py-3"><i class="bi bi-journal-plus"></i> Đóng góp công thức mới</a>
        </div>
    </div>
</div>

<script>
const CURRENT_USER_ID = <?= $currentUserId ?>;

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// 1. Đăng bài
document.getElementById('post-form')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('button');
    btn.disabled = true;
    btn.innerText = 'Đang đăng...';

    const formData = new FormData(this);
    try {
        const res = await fetch(window.FM.base + '/api/submit_post.php', {
            method: 'POST',
            headers: { 'X-CSRF-Token': window.FM.csrf },
            body: formData
        });
        const data = await res.json();
        alert(data.message);
        if (data.success) {
            this.reset();
            loadFeed();
        }
    } catch (e) {
        alert('Lỗi kết nối!');
    } finally {
        btn.disabled = false;
        btn.innerText = 'Đăng bài';
    }
});

// 2. Tải Bảng tin
async function loadFeed() {
    const container = document.getElementById('feed-container');
    try {
        const res = await fetch(window.FM.base + '/api/get_posts.php');
        const textData = await res.text();

        try {
            const data = JSON.parse(textData);
            if (!data.success) {
                container.innerHTML = `<div class="alert alert-danger">${escapeHtml(data.error || data.message || 'Lỗi không xác định')}</div>`;
                return;
            }

            if (!data.posts || data.posts.length === 0) {
                container.innerHTML = '<div class="alert alert-info text-center">Chưa có bài viết nào.</div>';
                return;
            }

            container.innerHTML = data.posts.map(p => {
                const hoTen = String(p.ho_ten || 'Người dùng');
                const avatarChar = escapeHtml(hoTen.trim().charAt(0).toUpperCase() || '?');
                const postId = Number(p.ma_bai_viet);
                const authorId = Number(p.ma_nguoi_dung) || 0;
                const soLike = Number(p.so_like) || 0;
                const soCmt = Number(p.so_cmt) || 0;
                const daLike = Boolean(p.da_like);
                const isOwner = CURRENT_USER_ID > 0 && authorId === CURRENT_USER_ID;

                const followBtn = (CURRENT_USER_ID > 0 && authorId > 0 && authorId !== CURRENT_USER_ID)
                    ? `<button onclick="toggleFollow(${authorId})" class="btn btn-sm btn-link p-0 ms-2 text-decoration-none" style="font-size:12px;">Theo dõi</button>`
                    : '';

                const actionBtn = isOwner
                    ? `<button onclick="deletePost(${postId})" class="btn btn-sm text-danger" title="Xóa bài viết"><i class="bi bi-trash"></i></button>`
                    : `<button onclick="reportPost(${postId})" class="btn btn-sm text-warning" title="Báo cáo bài viết"><i class="bi bi-flag"></i></button>`;

                return `
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white me-2" style="width:40px;height:40px;">
                                        ${avatarChar}
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">
                                            ${escapeHtml(hoTen)}
                                            ${followBtn}
                                        </h6>
                                        <small class="text-muted">${escapeHtml(p.thoi_gian || '')}</small>
                                    </div>
                                </div>
                                ${actionBtn}
                            </div>
                            <p>${escapeHtml(p.noi_dung || '')}</p>
                            ${p.hinh_anh ? `<img src="${escapeHtml(p.hinh_anh)}" class="img-fluid rounded mb-3" style="max-height:400px; width:100%; object-fit:cover;">` : ''}

                            <div class="d-flex gap-3 border-top pt-3">
                                <button onclick="toggleLike(${postId})" class="btn btn-sm ${daLike ? 'btn-danger' : 'btn-outline-secondary'}">
                                    <i class="bi bi-heart${daLike ? '-fill' : ''}"></i> Thích (${soLike})
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" onclick="toggleComment(${postId})">
                                    <i class="bi bi-chat"></i> Bình luận (${soCmt})
                                </button>
                            </div>

                            <div id="comments-${postId}" class="mt-3 d-none">
                                <div class="input-group mb-2">
                                    <input type="text" id="input-cmt-${postId}" class="form-control form-control-sm" placeholder="Viết bình luận...">
                                    <button class="btn btn-sm btn-primary" onclick="sendComment(${postId})">Gửi</button>
                                </div>
                                <div class="comment-list small" id="cmt-list-${postId}"></div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        } catch (parseErr) {
            container.innerHTML = `<div class="alert alert-danger">Lỗi Server (Không phải JSON): <br><textarea class="form-control mt-2" rows="5" readonly>${escapeHtml(textData)}</textarea></div>`;
        }
    } catch (e) {
        container.innerHTML = '<div class="alert alert-danger">Không thể kết nối đến máy chủ.</div>';
    }
}

// 3. Xử lý Thích
async function toggleLike(id) {
    if (!window.FM.csrf) return alert('Vui lòng đăng nhập!');
    const res = await fetch(window.FM.base + '/api/toggle_like.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
        body: JSON.stringify({ post_id: id })
    });
    const data = await res.json();
    if (data.success) loadFeed();
}

// 4. Xử lý Bình luận
function toggleComment(id) {
    document.getElementById(`comments-${id}`).classList.toggle('d-none');
}

async function sendComment(postId) {
    const input = document.getElementById(`input-cmt-${postId}`);
    const noiDung = input.value.trim();
    if (!noiDung) return;

    const res = await fetch(window.FM.base + '/api/submit_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
        body: JSON.stringify({ post_id: postId, noi_dung: noiDung })
    });
    const data = await res.json();
    if (data.success) {
        input.value = '';
        alert('Đã gửi bình luận!');
        loadFeed();
    } else {
        alert(data.message);
    }
}

// 5. Theo dõi người dùng
async function toggleFollow(targetId) {
    if (!window.FM.csrf) return alert('Vui lòng đăng nhập!');
    const res = await fetch(window.FM.base + '/api/toggle_follow.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
        body: JSON.stringify({ target_id: targetId })
    });
    const data = await res.json();
    alert(data.message);
}

// 6. Xóa bài viết
async function deletePost(postId) {
    if (!window.FM.csrf) return alert('Vui lòng đăng nhập!');
    if (!confirm('Bạn có chắc muốn xóa bài viết này?')) return;
    const res = await fetch(window.FM.base + '/api/delete_post.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
        body: JSON.stringify({ post_id: postId })
    });
    const data = await res.json();
    alert(data.message);
    if (data.success) loadFeed();
}

// 7. Báo cáo bài viết
async function reportPost(postId) {
    if (!window.FM.csrf) return alert('Vui lòng đăng nhập!');
    const lyDo = prompt('Nhập lý do báo cáo bài viết này (Spam, xúc phạm...):');
    if (!lyDo || !lyDo.trim()) return;
    const res = await fetch(window.FM.base + '/api/report_content.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
        body: JSON.stringify({ loai: 'bai_viet', id: postId, ly_do: lyDo.trim() })
    });
    const data = await res.json();
    alert(data.message);
}

document.addEventListener('DOMContentLoaded', loadFeed);
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
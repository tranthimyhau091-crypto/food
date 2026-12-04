<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Hỏi đáp ẩm thực - FoodMatch';
$active = 'qa';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-6"><h2 class="section-title mb-0">Hỏi đáp ẩm thực</h2></div>
        <div class="col-md-6 d-flex gap-2">
            <input type="text" id="search-qa" class="form-control" placeholder="Tìm câu hỏi, chủ đề...">
            <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#askModal">Đặt câu hỏi</button>
        </div>
    </div>
    <div id="qa-list" class="row g-4"></div>
</div>

<div class="modal fade" id="askModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Đặt câu hỏi mới</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="text" id="q-title" class="form-control mb-3" placeholder="Tiêu đề câu hỏi (VD: Cách làm bò lúc lắc mềm?)">
        <input type="text" id="q-topic" class="form-control mb-3" placeholder="Chủ đề (VD: Món bò, Món chay...)">
        <textarea id="q-content" class="form-control mb-3" rows="4" placeholder="Mô tả chi tiết thắc mắc của bạn..."></textarea>
        <button id="btn-ask" class="btn btn-primary w-100">Gửi câu hỏi</button>
      </div>
    </div>
  </div>
</div>

<script>
// SỬA: helper escape để tránh XSS + xử lý null
function esc(s) {
    return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

async function loadQA() {
    const q = document.getElementById('search-qa').value;
    const list = document.getElementById('qa-list');
    try {
        const res = await fetch(window.FM.base + '/api/get_questions.php?q=' + encodeURIComponent(q));
        const data = await res.json();
        if (!Array.isArray(data) || data.length === 0) {
            list.innerHTML = '<div class="alert alert-info w-100">Chưa có câu hỏi nào.</div>';
            return;
        }
        list.innerHTML = data.map(item => {
            // SỬA: noi_dung có thể NULL → không gọi .substring
            const noiDung = String(item.noi_dung ?? '');
            const preview = noiDung.length > 100 ? noiDung.substring(0, 100) + '...' : noiDung;
            return `
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <span class="badge bg-secondary mb-2">${esc(item.chu_de || 'Chung')}</span>
                            <h5 class="card-title fw-bold">
                                <a href="qa_detail.php?id=${parseInt(item.ma_cau_hoi)}" class="text-decoration-none text-dark">
                                    ${esc(item.tieu_de)}
                                </a>
                            </h5>
                            <p class="text-muted small mb-3">${esc(preview)}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Hỏi bởi: ${esc(item.ho_ten)}</small>
                                <span class="badge bg-success"><i class="bi bi-chat-dots"></i> ${parseInt(item.so_tra_loi || 0)} trả lời</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    } catch (e) {
        list.innerHTML = '<div class="alert alert-danger w-100">Không thể kết nối máy chủ.</div>';
    }
}

document.getElementById('search-qa').addEventListener('input', loadQA);
document.getElementById('btn-ask').addEventListener('click', async function() {
    const tieuDe  = document.getElementById('q-title').value.trim();
    const noiDung = document.getElementById('q-content').value.trim();
    if (!tieuDe || !noiDung) return alert('Vui lòng nhập tiêu đề và nội dung câu hỏi.');
    try {
        const res = await fetch(window.FM.base + '/api/ask_question.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify({
                tieu_de: tieuDe,
                chu_de: document.getElementById('q-topic').value.trim(),
                noi_dung: noiDung
            })
        });
        const data = await res.json();
        alert(data.message);
        if (data.success) location.reload();
    } catch (e) { alert('Lỗi kết nối!'); }
});

document.addEventListener('DOMContentLoaded', loadQA);
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
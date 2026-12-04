<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$pageTitle = 'Quyền riêng tư & Dữ liệu';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h3 class="fw-bold mb-4"><i class="bi bi-shield-lock me-2 text-success"></i>Quyền riêng tư dữ liệu</h3>
                
                <div class="mb-4 p-3 bg-light rounded">
                    <h5 class="fw-bold fs-6">1. Xuất dữ liệu cá nhân (Data Portability)</h5>
                    <p class="text-muted small mb-2">Bạn có quyền tải xuống toàn bộ dữ liệu mà chúng tôi đang lưu trữ (Họ tên, Email, Lịch sử đánh giá) dưới dạng JSON.</p>
                    <a href="<?= url('api/export_data.php') ?>" class="btn btn-sm btn-outline-success" target="_blank">
                        <i class="bi bi-download me-1"></i>Tải xuống dữ liệu
                    </a>
                </div>

                <div class="p-3 bg-danger bg-opacity-10 rounded border border-danger border-opacity-25">
                    <h5 class="fw-bold fs-6 text-danger">2. Quyền được xóa (Right to be forgotten)</h5>
                    <p class="text-muted small mb-2">Khi xóa tài khoản, mọi dữ liệu cá nhân, đánh giá, bình luận của bạn sẽ bị xóa vĩnh viễn khỏi hệ thống.</p>
                    <button class="btn btn-sm btn-danger" onclick="deleteAccount()">Xóa vĩnh viễn tài khoản</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
async function deleteAccount() {
    if (!confirm('CẢNH BÁO: Hành động này không thể hoàn tác. Bạn có chắc chắn muốn xóa tài khoản?')) return;
    const confirmText = prompt('Vui lòng gõ chữ "XOA TAI KHOAN" để xác nhận:');
    if (confirmText !== 'XOA TAI KHOAN') return alert('Xác nhận không đúng. Đã hủy bỏ.');

    try {
        const res = await fetch(window.FM.base + '/api/delete_account.php', {
            method: 'POST',
            headers: { 'X-CSRF-Token': window.FM.csrf }
        });
        const data = await res.json();
        if (data.success) {
            alert('Tài khoản của bạn đã được xóa. Tạm biệt!');
            window.location.href = window.FM.base + '/logout.php';
        } else { alert(data.message); }
    } catch(e) { alert('Lỗi kết nối'); }
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
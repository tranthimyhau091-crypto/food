<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('index.php');
}

$url = google_login_url();
if ($url === '') {
    $_SESSION['google_error'] = 'Google OAuth chưa được cấu hình. Vui lòng liên hệ quản trị viên.';
    redirect('login.php');
}

header('Location: ' . $url);
exit;
<?php
declare(strict_types=1);

// ======================================================
// CẤU HÌNH & ĐƯỜNG DẪN CƠ BẢN
// ======================================================

function config(string $key, $default = null)
{
    $value = $GLOBALS['config'] ?? [];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim(config('base_url', ''), '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function absolute_url(string $path): string
{
    $https  = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . url($path);
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

// ======================================================
// ĐĂNG NHẬP / PHIÊN LÀM VIỆC
// ======================================================

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

/**
 * Xác thực mật khẩu (Hỗ trợ bcrypt mới, pbkdf2 cũ, và NULL an toàn)
 * - Sửa lỗi 500 khi tài khoản chưa có mật khẩu (NULL)
 */
function verify_password(string $password, ?string $hash): bool
{
    // Tài khoản chưa có mật khẩu (NULL hoặc rỗng) -> luôn trả về false, KHÔNG crash
    if ($hash === null || $hash === '') {
        return false;
    }

    // Định dạng pbkdf2 cũ (từ Flask/Python)
    if (str_starts_with($hash, 'pbkdf2:')) {
        [$method, $salt, $stored] = array_pad(explode('$', $hash, 3), 3, '');
        $parts      = explode(':', $method);
        $algo       = $parts[1] ?? 'sha256';
        $iterations = (int) ($parts[2] ?? 260000);
        if ($salt === '' || $stored === '' || !in_array($algo, hash_algos(), true)) {
            return false;
        }
        return hash_equals($stored, hash_pbkdf2($algo, $password, $salt, $iterations));
    }

    // scrypt không hỗ trợ trong PHP mặc định
    if (str_starts_with($hash, 'scrypt:')) {
        return false;
    }

    // Mặc định: bcrypt / argon2 (password_hash của PHP)
    return password_verify($password, $hash);
}

// ======================================================
// CSRF & JSON API
// ======================================================

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($token) && $token !== '' && hash_equals($_SESSION['csrf'] ?? '', $token);
}

function json_input(): array
{
    $data = json_decode((string) file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function api_require_csrf(): void
{
    if (!csrf_valid()) {
        json_response(['message' => 'Phiên làm việc không hợp lệ. Hãy tải lại trang.'], 419);
    }
}

// ======================================================
// MÓN ĂN (FOODS)
// ======================================================

function add_display(array $food): array
{
    // Map theo schema tiếng Việt
    $food['id'] = $food['ma_mon_an'] ?? null;
    $food['name'] = $food['ten'] ?? '';
    $food['description'] = $food['mo_ta'] ?? '';
    $food['difficulty'] = $food['do_kho'] ?? '';
    $food['cooking_time'] = ($food['thoi_gian_chuan_bi'] ?? 0) + ($food['thoi_gian_nau'] ?? 0);

    $food['display_name'] = $food['ten'] ?: 'Chưa có tên món ăn';
    $food['display_description'] = $food['mo_ta'] ?: 'Chưa có mô tả cho món ăn này.';
    $food['display_ingredients'] = '';

    return $food;
}

function fetch_food(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM mon_an WHERE ma_mon_an = ? LIMIT 1');
    $stmt->execute([$id]);
    $food = $stmt->fetch();
    return $food ? add_display($food) : null;
}

function food_image(?string $fileName, int $id = 0): ?string
{
    // 1. Nếu là link ngoài (http/https) thì trả về luôn
    if (!empty($fileName) && (str_starts_with($fileName, 'http://') || str_starts_with($fileName, 'https://'))) {
        return $fileName;
    }

    // 2. Nếu là tên file trong máy
    if (!empty($fileName)) {
        $path = __DIR__ . '/../assets/images/' . $fileName;
        if (is_file($path)) {
            return asset('images/' . $fileName);
        }
    }

    // 3. Tự động tìm theo ID (ví dụ 107.jpg)
    if ($id > 0) {
        $fileJpg = __DIR__ . '/../assets/images/' . $id . '.jpg';
        if (is_file($fileJpg)) return asset('images/' . $id . '.jpg');

        $filePng = __DIR__ . '/../assets/images/' . $id . '.png';
        if (is_file($filePng)) return asset('images/' . $id . '.png');
    }

    // 4. Ảnh mặc định nếu không tìm thấy (Dùng ảnh online để không bao giờ bị vỡ)
    return 'https://placehold.co/600x400/e9efe8/244b3b?text=FoodMatch';
}

function short_text(string $text, int $length = 90): string
{
    return mb_strlen($text) > $length ? mb_substr($text, 0, $length) . '...' : $text;
}

function food_card(array $food): void
{
    $id    = $food['ma_mon_an'] ?? $food['id'] ?? 0;
    $image = food_image($food['anh_dai_dien'] ?? null, (int) $id);
    ?>
    <article class="food-card food-list-card">
        <div class="food-image-wrap <?= $image ? '' : 'image-missing' ?>">
            <?php if ($image): ?>
                <img src="<?= e($image) ?>" alt="<?= e($food['display_name'] ?? 'Món ăn') ?>" loading="lazy">
            <?php endif; ?>
            <span class="food-image-placeholder"><i class="bi bi-egg-fried"></i></span>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="food-category">Món ngon</span>
                <?php if (!empty($food['cooking_time'])): ?>
                    <span class="food-time"><i class="bi bi-clock"></i> <?= (int) $food['cooking_time'] ?> phút</span>
                <?php endif; ?>
            </div>
            <h5><?= e($food['display_name'] ?? '') ?></h5>
            <p><?= e(short_text($food['display_description'] ?? '')) ?></p>
            <a href="<?= e(url('food_detail.php?id=' . (int) $id)) ?>" class="food-card-link">
                Khám phá món ăn <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>
    </article>
    <?php
}

// ======================================================
// GỬI EMAIL
// ======================================================

function send_mail(string $to, string $subject, string $html): bool
{
    $cfg      = config('mail', []);
    $from     = $cfg['from'] ?? 'no-reply@foodmatch.local';
    $fromName = $cfg['from_name'] ?? 'FoodMatch';

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $fromName . ' <' . $from . '>',
    ];

    // Cố gắng gửi qua hàm mail() của PHP (thường lỗi trên XAMPP Windows)
    $sent = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $html, implode("\r\n", $headers));

    // Ghi log ra file để kiểm thử (Fallback cho môi trường Dev)
    $logDir = __DIR__ . '/../storage/mail';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0777, true);
    }
    $safe = preg_replace('/[^A-Za-z0-9]/', '_', $to);
    @file_put_contents(
        $logDir . '/' . date('Ymd_His') . '_' . $safe . '.html',
        '<p><strong>To:</strong> ' . e($to) . '</p>'
        . '<p><strong>Subject:</strong> ' . e($subject) . '</p><hr>' . $html
    );

    return $sent;
}

// ======================================================
// TOKEN XÁC THỰC EMAIL
// ======================================================

function create_email_verification(int $userId): string
{
    $token   = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
    $minutes = (int) config('email_verify_minutes', 60);
    $pdo     = db();

    // Xoá token cũ chưa dùng
    $pdo->prepare('DELETE FROM xac_thuc_email WHERE ma_nguoi_dung = ? AND used_at IS NULL')
        ->execute([$userId]);

    // Tạo token mới
    $pdo->prepare(
        "INSERT INTO xac_thuc_email (ma_nguoi_dung, token_hash, expires_at, ip_tao)
         VALUES (?, ?, DATE_ADD(NOW(), INTERVAL $minutes MINUTE), ?)"
    )->execute([
        $userId,
        hash('sha256', $token),
        $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    return $token;
}

function send_verification_email(int $userId, string $email, string $hoTen): ?string
{
    $token = create_email_verification($userId);
    $link  = absolute_url('verify_email.php?token=' . urlencode($token));

    send_mail($email, 'Xác thực tài khoản FoodMatch', render_verification_email($hoTen, $link));

    return config('show_verify_link') ? $link : null;
}

function render_verification_email(string $hoTen, string $link): string
{
    $minutes  = (int) config('email_verify_minutes', 60);
    $safeName = e($hoTen);
    $safeLink = e($link);

    return <<<HTML
<!DOCTYPE html>
<html><body style="font-family:Arial,sans-serif;background:#f7f5ef;padding:30px;margin:0;">
  <div style="max-width:520px;margin:0 auto;background:#fff;border-radius:14px;padding:30px;border:1px solid #e8e3d9;">
    <h2 style="color:#244b3b;margin-top:0;">Chào {$safeName},</h2>
    <p>Cảm ơn bạn đã đăng ký <strong>FoodMatch</strong>. Hãy bấm nút bên dưới để xác thực email và kích hoạt tài khoản:</p>
    <p style="text-align:center;margin:28px 0;">
      <a href="{$safeLink}" style="background:#244b3b;color:#fff;padding:14px 26px;border-radius:50px;text-decoration:none;font-weight:600;display:inline-block;">Xác thực email</a>
    </p>
    <p style="font-size:13px;color:#777d72;">Nếu nút không hoạt động, hãy mở liên kết sau:</p>
    <p style="font-size:13px;word-break:break-all;color:#244b3b;">{$safeLink}</p>
    <hr style="border:none;border-top:1px solid #e8e3d9;margin:24px 0;">
    <p style="font-size:12px;color:#777d72;">Liên kết có hiệu lực trong {$minutes} phút và chỉ sử dụng được một lần.</p>
  </div>
</body></html>
HTML;
}

function consume_email_verification(string $token): ?int
{
    $token = trim($token);
    if ($token === '') return null;

    $pdo  = db();
    $stmt = $pdo->prepare(
        'SELECT ma_xac_thuc, ma_nguoi_dung FROM xac_thuc_email
         WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1'
    );
    $stmt->execute([hash('sha256', $token)]);
    $row = $stmt->fetch();
    if (!$row) return null;

    $pdo->beginTransaction();
    try {
        // Đánh dấu token đã dùng
        $pdo->prepare('UPDATE xac_thuc_email SET used_at = NOW() WHERE ma_xac_thuc = ?')
            ->execute([$row['ma_xac_thuc']]);

        // Kích hoạt tài khoản
        $pdo->prepare(
            "UPDATE nguoi_dung SET email_da_xac_thuc = 1, trang_thai = 'hoat_dong'
             WHERE ma_nguoi_dung = ? AND trang_thai = 'cho_xac_thuc'"
        )->execute([$row['ma_nguoi_dung']]);

        $pdo->commit();
        return (int) $row['ma_nguoi_dung'];
    } catch (Throwable $e) {
        $pdo->rollBack();
        error_log('Lỗi xác thực email: ' . $e->getMessage());
        return null;
    }
}

// ======================================================
// GOOGLE OAUTH 2.0
// ======================================================

function google_login_url(): string
{
    $cfg = config('google', []);
    if (empty($cfg['client_id']) || str_starts_with($cfg['client_id'], 'YOUR_')) {
        return ''; // Chưa cấu hình
    }

    if (empty($_SESSION['google_state'])) {
        $_SESSION['google_state'] = bin2hex(random_bytes(16));
    }

    $params = [
        'client_id'     => $cfg['client_id'],
        'redirect_uri'  => $cfg['redirect_uri'],
        'response_type' => 'code',
        'scope'         => 'openid email profile',
        'state'         => $_SESSION['google_state'],
        'access_type'   => 'online',
        'prompt'        => 'select_account',
    ];

    return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
}

function google_exchange_code(string $code): ?array
{
    $cfg = config('google', []);

    $ch = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'code'          => $code,
            'client_id'     => $cfg['client_id'] ?? '',
            'client_secret' => $cfg['client_secret'] ?? '',
            'redirect_uri'  => $cfg['redirect_uri'] ?? '',
            'grant_type'    => 'authorization_code',
        ]),
        CURLOPT_TIMEOUT        => 20,
    ]);
    $body = curl_exec($ch);
    $ok   = $body !== false && curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200;
    curl_close($ch);

    if (!$ok) {
        error_log('Google token error: ' . ($body ?: ''));
        return null;
    }

    $json = json_decode($body, true);
    return is_array($json) && !empty($json['access_token']) ? $json : null;
}

function google_get_user_info(string $accessToken): ?array
{
    $ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken],
        CURLOPT_TIMEOUT        => 20,
    ]);
    $body = curl_exec($ch);
    $ok   = $body !== false && curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200;
    curl_close($ch);

    if (!$ok) {
        return null;
    }

    $json = json_decode($body, true);
    return is_array($json) && !empty($json['sub']) ? $json : null;
}

/**
 * Bỏ dấu tiếng Việt để tìm kiếm thông minh
 */
function remove_accents(?string $str): string
{
    if ($str === null || $str === '') {
        return '';
    }

    $str = preg_replace([
        '/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/u',
        '/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/u',
        '/(ì|í|ị|ỉ|ĩ)/u',
        '/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/u',
        '/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/u',
        '/(ỳ|ý|ỵ|ỷ|ỹ)/u',
        '/(đ)/u',
        '/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/u',
        '/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/u',
        '/(Ì|Í|Ị|Ỉ|Ĩ)/u',
        '/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/u',
        '/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/u',
        '/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/u',
        '/(Đ)/u',
    ], [
        'a', 'e', 'i', 'o', 'u', 'y', 'd',
        'A', 'E', 'I', 'O', 'U', 'Y', 'D',
    ], $str);

    return mb_strtolower((string) $str, 'UTF-8');
}

// ======================================================
// QUẢN TRỊ VIÊN (ADMIN)
// ======================================================

function is_admin(): bool
{
    $role = $_SESSION['role'] ?? '';
    return $role === 'quan_tri_vien' || $role === 'admin';
}

function admin_log(string $hanhDong, string $doiTuong, int $maDoiTuong): void
{
    if (is_logged_in()) {
        db()->prepare("INSERT INTO admin_logs (ma_admin, hanh_dong, doi_tuong, ma_doi_tuong) VALUES (?, ?, ?, ?)")
            ->execute([current_user_id(), $hanhDong, $doiTuong, $maDoiTuong]);
    }
}

/**
 * Yêu cầu quyền Quản trị viên
 */
function require_admin(): void
{
    require_login();
    $role = $_SESSION['role'] ?? '';
    if ($role !== 'quan_tri_vien' && $role !== 'admin') {
        die('<h3>Không có quyền truy cập!</h3>
             <p>Tài khoản của bạn có vai trò: <b>' . e($role ?: 'Chưa có (NULL)') . '</b></p>
             <p>Vui lòng <a href="' . e(url('logout.php')) . '">Đăng xuất</a> và đăng nhập lại bằng tài khoản Admin.</p>');
    }
}

// ======================================================
// GỬI THÔNG BÁO TỰ ĐỘNG
// ======================================================

function send_notification(int $userId, string $title, string $content, ?string $link = null): void
{
    try {
        db()->prepare("INSERT INTO thong_bao (ma_nguoi_dung, tieu_de, noi_dung, lien_ket) VALUES (?, ?, ?, ?)")
            ->execute([$userId, $title, $content, $link]);
    } catch (Throwable $e) {
        error_log("Lỗi gửi thông báo: " . $e->getMessage());
    }
}

// ======================================================
// HỆ THỐNG AI & GỢI Ý
// ======================================================

// Ghi log hoạt động của AI
function ai_log(string $hanhDong, string $chiTiet = ''): void
{
    try {
        db()->prepare("INSERT INTO ai_logs (hanh_dong, chi_tiet, ma_admin) VALUES (?, ?, ?)")
            ->execute([$hanhDong, $chiTiet, current_user_id()]);
    } catch (Throwable $e) {
        error_log('Lỗi ghi log AI: ' . $e->getMessage());
    }
}

// Lấy cấu hình AI từ DB
function get_ai_setting(string $key, $default = null)
{
    static $settings = null;
    if ($settings === null) {
        $settings = [];
        try {
            $stmt = db()->query("SELECT ten_cau_hinh, gia_tri FROM ai_settings");
            while ($row = $stmt->fetch()) {
                $settings[$row['ten_cau_hinh']] = $row['gia_tri'];
            }
        } catch (Throwable $e) {
            error_log('Lỗi đọc ai_settings: ' . $e->getMessage());
        }
    }
    return $settings[$key] ?? $default;
}
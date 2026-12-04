<?php
// Cấu hình chung của FoodMatch (XAMPP)
return [
    'app_name' => 'FoodMatch',

    // Thư mục dự án trong htdocs, ví dụ http://localhost/foodmatch
    'base_url' => '/foodmatch',

    'db' => [
        'host'    => 'localhost',
        'name'    => 'food_recommendation',
        'user'    => 'root',
        'pass'    => '',          // XAMPP mặc định root không có mật khẩu
        'charset' => 'utf8mb4',
    ],

    'per_page'             => 12,    // số món mỗi trang ở trang Món ăn
    'reset_token_minutes'  => 30,    // thời hạn liên kết đặt lại mật khẩu
    'show_reset_link'      => true,  // true: hiện liên kết trên trang (chế độ kiểm thử)

    // === CẤU HÌNH XÁC THỰC EMAIL ===
    'email_verify_minutes' => 60,    // thời hạn token xác thực email (phút)
    'show_verify_link'     => true,  // true: hiện link test trên web (chưa cấu hình SMTP)

    // === CẤU HÌNH GỬI MAIL ===
    'mail' => [
        'from'      => 'no-reply@foodmatch.local',
        'from_name' => 'FoodMatch',
    ],

      
];
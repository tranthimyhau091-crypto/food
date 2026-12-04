<?php
$pageTitle = $pageTitle ?? 'FoodMatch - Khám phá món ngon của bạn';
$active    = $active ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/extra.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/chatbot.css')) ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">
        <a class="navbar-brand" href="<?= e(url('index.php')) ?>">
            <i class="bi bi-leaf-fill me-2"></i>FoodMatch
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar" aria-controls="mainNavbar"
                aria-expanded="false" aria-label="Mở menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <div class="navbar-nav mx-auto nav-menu">
                <a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>">Trang chủ</a>
                <a class="nav-link <?= $active === 'foryou' ? 'active' : '' ?>" href="<?= e(url('for_you.php')) ?>">
                    <i class="bi bi-stars text-warning"></i> Dành cho bạn
                </a>
                <a class="nav-link <?= $active === 'ingredient' ? 'active' : '' ?>" href="<?= e(url('ingredient_search.php')) ?>">
                    <i class="bi bi-basket"></i> Tủ lạnh có gì?
                </a>
                <a class="nav-link <?= $active === 'foods' ? 'active' : '' ?>" href="<?= e(url('foods.php')) ?>">Khám phá món ăn</a>
                <a class="nav-link <?= $active === 'suggest' ? 'active' : '' ?>" href="<?= e(url('quick_suggest.php')) ?>">Gợi ý nhanh</a>
                <a class="nav-link <?= $active === 'meal_plan' ? 'active' : '' ?>" href="<?= e(url('meal_plan.php')) ?>">
                    <i class="bi bi-calendar-check text-success"></i> Thực đơn thông minh
                </a>
                <a class="nav-link <?= $active === 'ai_nutrition' ? 'active' : '' ?>" href="<?= e(url('ai_nutrition.php')) ?>">
                    <i class="bi bi-camera"></i> AI Phân tích ảnh
                </a>
                <a class="nav-link <?= $active === 'restaurants' ? 'active' : '' ?>" href="<?= e(url('restaurants.php')) ?>">Bản đồ quán ăn</a>
                <a class="nav-link <?= $active === 'articles' ? 'active' : '' ?>" href="<?= e(url('articles.php')) ?>">Cẩm nang ẩm thực</a>
                <a class="nav-link <?= $active === 'community' ? 'active' : '' ?>" href="<?= e(url('community.php')) ?>">
                    <i class="bi bi-people-fill"></i> Cộng đồng
                </a>
                <a class="nav-link <?= $active === 'qa' ? 'active' : '' ?>" href="<?= e(url('qa.php')) ?>">
                    <i class="bi bi-patch-question"></i> Hỏi đáp
                </a>
                <a class="nav-link <?= $active === 'preferences' ? 'active' : '' ?>" href="<?= e(url('preferences.php')) ?>">Sở thích</a>
            </div>

            <div class="d-flex align-items-center gap-2">
                <?php if (is_logged_in()): ?>
                    <!-- Lấy số thông báo chưa đọc -->
                    <?php
                        $unreadCount = 0;
                        try {
                            $stmtN = db()->prepare("SELECT COUNT(*) FROM thong_bao WHERE ma_nguoi_dung = ? AND da_doc = 0");
                            $stmtN->execute([current_user_id()]);
                            $unreadCount = (int) $stmtN->fetchColumn();
                        } catch (Throwable $e) {
                            error_log('Lỗi đếm thông báo chưa đọc: ' . $e->getMessage());
                        }
                    ?>

                    <a href="<?= e(url('notifications.php')) ?>" class="nav-link position-relative me-1" title="Thông báo">
                        <i class="bi bi-bell-fill fs-5"></i>
                        <?php if ($unreadCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:10px;">
                                <?= $unreadCount ?>
                            </span>
                        <?php endif; ?>
                    </a>

                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?= e($_SESSION['username'] ?? '') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="max-height: 400px; overflow-y: auto;">
                            <li><a class="dropdown-item text-danger fw-bold" href="<?= e(url('logout.php')) ?>"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php if ((function_exists('is_admin') && is_admin()) || (($_SESSION['role'] ?? '') === 'quan_tri_vien')): ?>
                                <li><h6 class="dropdown-header text-danger fw-bold">QUẢN TRỊ VIÊN</h6></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_users.php')) ?>"><i class="bi bi-people-fill me-2"></i>Quản lý Người dùng</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_foods.php')) ?>"><i class="bi bi-egg-fried me-2"></i>Quản lý Món ăn</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_categories.php')) ?>"><i class="bi bi-tags me-2"></i>Danh mục & Vùng miền</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_moderation.php')) ?>"><i class="bi bi-shield-check me-2"></i>Duyệt bài & Báo cáo</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_data_quality.php')) ?>"><i class="bi bi-database-check me-2"></i>Chất lượng dữ liệu</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_ai_dashboard.php')) ?>"><i class="bi bi-robot me-2"></i>Quản trị AI</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_ai_rules.php')) ?>"><i class="bi bi-shield-slash me-2"></i>Quy tắc Gợi ý</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_ai_metrics.php')) ?>"><i class="bi bi-graph-up-arrow me-2"></i>Đo lường AI</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_ai_chatbot.php')) ?>"><i class="bi bi-chat-square-text me-2"></i>Quản lý Chatbot</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_ingredients.php')) ?>"><i class="bi bi-basket me-2"></i>Quản lý Nguyên liệu</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_restaurants.php')) ?>"><i class="bi bi-shop me-2"></i>Quản lý Quán ăn</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_import_foods.php')) ?>"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Nhập dữ liệu CSV</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><h6 class="dropdown-header fw-bold">HỆ THỐNG</h6></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_statistics.php')) ?>"><i class="bi bi-bar-chart-line me-2"></i>Thống kê Báo cáo</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_settings.php')) ?>"><i class="bi bi-gear me-2"></i>Cấu hình Hệ thống</a></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin_logs.php')) ?>"><i class="bi bi-clock-history me-2"></i>Nhật ký Hoạt động</a></li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="<?= e(url('profile.php')) ?>"><i class="bi bi-person me-2"></i>Hồ sơ cá nhân</a></li>
                            <li><a class="dropdown-item" href="<?= e(url('privacy.php')) ?>"><i class="bi bi-shield-lock me-2"></i>Quyền riêng tư</a></li>
                            <li><a class="dropdown-item" href="<?= e(url('submit_recipe.php')) ?>"><i class="bi bi-journal-plus me-2"></i>Đóng góp công thức</a></li>
                            <li><a class="dropdown-item" href="<?= e(url('my_recipes.php')) ?>"><i class="bi bi-book me-2"></i>Công thức của tôi</a></li>
                            <li><a class="dropdown-item" href="<?= e(url('preferences.php')) ?>"><i class="bi bi-sliders me-2"></i>Hồ sơ khẩu vị & Sức khỏe</a></li>
                            <li><a class="dropdown-item" href="<?= e(url('onboarding.php')) ?>"><i class="bi bi-stars me-2"></i>Khảo sát lại gu ăn uống</a></li>
                            <li><a class="dropdown-item" href="<?= e(url('change_password.php')) ?>"><i class="bi bi-key me-2"></i>Đổi mật khẩu</a></li>
                            <li><a class="dropdown-item" href="<?= e(url('notification_settings.php')) ?>"><i class="bi bi-gear me-2"></i>Cài đặt thông báo</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= e(url('login.php')) ?>" class="btn btn-outline-success">Đăng nhập</a>
                    <a href="<?= e(url('register.php')) ?>" class="btn btn-primary">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
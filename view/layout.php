<?php
// Thực thi route trước để lấy PAGE_TITLE, xử lý redirect/download và tránh lỗi headers already sent
ob_start();
require_once __DIR__ . '/route.php';
$pageContent = ob_get_clean();

$flash = getFlash();
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int)($item['quantity'] ?? 1);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('PAGE_TITLE') ? PAGE_TITLE . ' - ' : ''; echo SITE_NAME; ?></title>
    <!-- Bootstrap 5 (local - không cần internet) -->
    <link href="<?= BASE_URL ?>public/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome (local) -->
    <link href="<?= BASE_URL ?>public/css/font-awesome.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css?v=5">
    <!-- Catalog CSS (từ nhánh Danh-muc-san-pham, scoped .rpg-catalog) -->
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/catalog.css?v=4">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>">
            <i class="fa fa-gamepad text-danger me-2"></i>RPGViệt
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($controller === 'home') ? 'active fw-semibold' : '' ?>" href="<?= BASE_URL ?>trang-chu">
                        <i class="fa fa-home me-1"></i>Trang chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($controller === 'game') ? 'active fw-semibold' : '' ?>" href="<?= BASE_URL ?>game">
                        <i class="fa fa-dice-d6 me-1"></i>Danh sách Game
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($controller === 'translation' && !isset($_GET['free'])) ? 'active fw-semibold' : '' ?>" href="<?= BASE_URL ?>ban-dich">
                        <i class="fa fa-language me-1"></i>Bản Dịch
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($controller === 'catalog') ? 'active fw-semibold' : '' ?>" href="<?= BASE_URL ?>danh-muc">
                        <i class="fa fa-th-list me-1 text-info"></i>Danh mục
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($controller === 'translation' && isset($_GET['free'])) ? 'active fw-semibold' : '' ?>" href="<?= BASE_URL ?>ban-dich?free=1">
                        <i class="fa fa-gift me-1 text-warning"></i>Miễn Phí
                    </a>
                </li>
                <?php if (isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link text-warning fw-semibold <?= ($controller === 'admin') ? 'active' : '' ?>" href="<?= BASE_URL ?>admin">
                        <i class="fa fa-shield-alt me-1"></i>Quản trị
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Thanh tìm kiếm -->
            <form class="d-flex js-search-form" action="<?= BASE_URL ?>game" method="GET" novalidate>
                <input class="form-control form-control-sm me-2" type="search" name="q"
                       placeholder="Tìm game, tên dịch, mã RJ..."
                       value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                <button class="btn btn-sm btn-danger" type="submit" aria-label="Tìm kiếm">
                    <i class="fa fa-search"></i>
                </button>
            </form>

            <!-- Giỏ hàng & Tài khoản -->
            <ul class="navbar-nav ms-lg-3 align-items-lg-center">
                <li class="nav-item me-lg-2">
                    <a class="nav-link position-relative" href="<?= BASE_URL ?>gio-hang">
                        <i class="fa fa-shopping-cart me-1"></i>Giỏ hàng
                        <?php if ($cartCount > 0): ?>
                        <span class="badge rounded-pill bg-danger ms-1"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fa fa-user-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['user']['username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="px-3 py-1 small text-muted">
                                Số dư: <strong class="text-success"><?= number_format((float)($_SESSION['user']['balance'] ?? 0), 0, ',', '.') ?>đ</strong>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                            <li><a class="dropdown-item text-warning fw-semibold" href="<?= BASE_URL ?>admin">
                                <i class="fa fa-shield-alt me-2"></i>Trang Admin
                            </a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>gio-hang/history">
                                <i class="fa fa-history me-2"></i>Lịch sử đơn hàng
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>dang-xuat">
                                <i class="fa fa-sign-out-alt me-2"></i>Đăng xuất
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>dang-nhap">
                            <i class="fa fa-sign-in-alt me-1"></i>Đăng nhập
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== FLASH MESSAGE ===== -->
<?php if ($flash): ?>
<div class="container mt-3">
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show shadow-sm mb-0" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php endif; ?>

<!-- ===== NỘI DUNG TRANG ===== -->
<main class="py-4 flex-grow-1">
<?= $pageContent ?>
</main>

<!-- ===== FOOTER ===== -->
<footer class="bg-dark text-light py-4 mt-auto">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5 class="text-danger fw-bold"><i class="fa fa-gamepad me-2"></i>RPGViệt</h5>
                <p class="text-secondary small">Kho patch Việt hóa game RPG Maker lớn nhất Việt Nam. Hỗ trợ MZ, MV, VX Ace, XP, Wolf RPG.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="text-warning">Engine hỗ trợ</h6>
                <ul class="list-unstyled text-secondary small">
                    <li><i class="fa fa-angle-right me-1"></i>RPG Maker MZ / MV</li>
                    <li><i class="fa fa-angle-right me-1"></i>RPG Maker VX Ace / XP</li>
                    <li><i class="fa fa-angle-right me-1"></i>Wolf RPG Editor</li>
                    <li><i class="fa fa-angle-right me-1"></i>JoiPlay (Android)</li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="text-warning">Liên hệ nhóm dịch</h6>
                <p class="text-secondary small mb-0">
                    <i class="fa fa-envelope me-2"></i>contact@rpgviet.com<br>
                    <i class="fab fa-discord me-2"></i>Discord: RPGViệt Server
                </p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center text-secondary small mb-0">
            &copy; <?= date('Y') ?> RPGViệt. Website đồ án môn học - PHP MVC.
        </p>
    </div>
</footer>

<!-- Bootstrap JS (local) -->
<script src="<?= BASE_URL ?>public/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>public/js/main.js?v=4"></script>
</body>
</html>

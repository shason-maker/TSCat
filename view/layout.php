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
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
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
                    <a class="nav-link" href="<?= BASE_URL ?>">
                        <i class="fa fa-home me-1"></i>Trang chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>?controller=game&action=index">
                        <i class="fa fa-dice-d6 me-1"></i>Danh sách Game
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>?controller=translation&action=index">
                        <i class="fa fa-language me-1"></i>Bản Dịch
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>?controller=translation&action=index&free=1">
                        <i class="fa fa-gift me-1 text-warning"></i>Miễn Phí
                    </a>
                </li>
            </ul>
            <!-- Thanh tìm kiếm -->
            <form class="d-flex" action="<?= BASE_URL ?>" method="GET">
                <input type="hidden" name="controller" value="game">
                <input type="hidden" name="action" value="index">
                <input class="form-control form-control-sm me-2" type="search" name="q"
                       placeholder="Tìm game, tên dịch, mã RJ..."
                       value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                <button class="btn btn-sm btn-danger" type="submit">
                    <i class="fa fa-search"></i>
                </button>
            </form>
            <!-- Trạng thái login -->
            <ul class="navbar-nav ms-3">
                <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fa fa-user-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['user']['username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fa fa-download me-2"></i>Lịch sử tải</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>?controller=auth&action=logout">
                                <i class="fa fa-sign-out-alt me-2"></i>Đăng xuất
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>?controller=auth&action=login">
                            <i class="fa fa-sign-in-alt me-1"></i>Đăng nhập
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== NỘI DUNG TRANG ===== -->
<main class="py-4">
<?php require_once __DIR__ . '/route.php'; ?>
</main>

<!-- ===== FOOTER ===== -->
<footer class="bg-dark text-light py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5 class="text-danger fw-bold"><i class="fa fa-gamepad me-2"></i>RPGViệt</h5>
                <p class="text-muted small">Kho patch Việt hóa game RPG Maker lớn nhất Việt Nam. Hỗ trợ MZ, MV, VX Ace, XP, Wolf RPG.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="text-warning">Engine hỗ trợ</h6>
                <ul class="list-unstyled text-muted small">
                    <li><i class="fa fa-angle-right me-1"></i>RPG Maker MZ / MV</li>
                    <li><i class="fa fa-angle-right me-1"></i>RPG Maker VX Ace / XP</li>
                    <li><i class="fa fa-angle-right me-1"></i>Wolf RPG Editor</li>
                    <li><i class="fa fa-angle-right me-1"></i>JoiPlay (Android)</li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="text-warning">Liên hệ nhóm dịch</h6>
                <p class="text-muted small">
                    <i class="fa fa-envelope me-2"></i>contact@rpgviet.com<br>
                    <i class="fab fa-discord me-2"></i>Discord: RPGViệt Server
                </p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center text-muted small mb-0">
            &copy; <?= date('Y') ?> RPGViệt. Website đồ án môn học - PHP MVC.
        </p>
    </div>
</footer>

<!-- Bootstrap JS (local) -->
<script src="<?= BASE_URL ?>public/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>public/js/main.js"></script>
</body>
</html>

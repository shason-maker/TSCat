<?php
// Giúp layout biết tên trang
define('PAGE_TITLE', 'Trang chủ');

$heroFiles = glob(__DIR__ . '/../../public/images/hero/*.{webp,jpg,jpeg,png}', GLOB_BRACE) ?: [];
sort($heroFiles);
?>

<!-- ===== HERO BANNER (SLIDESHOW NỀN 5 ẢNH) ===== -->
<section class="hero-banner text-white text-center py-5 mb-4">
    <div class="hero-slides" aria-hidden="true">
        <?php foreach ($heroFiles as $idx => $hf): ?>
        <div class="hero-slide <?= $idx === 0 ? 'active' : '' ?>"
             style="background-image: url('<?= BASE_URL ?>public/images/hero/<?= htmlspecialchars(basename($hf)) ?>?v=<?= filemtime($hf) ?>');"></div>
        <?php endforeach; ?>
    </div>
    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="container position-relative" style="z-index: 2;">
        <h1 class="display-5 fw-bold">
            <i class="fa fa-gamepad text-danger me-2"></i>
            Kho Patch Việt Hóa RPG Maker
        </h1>
        <p class="lead text-light">
            Hỗ trợ RPG Maker MZ · MV · VX Ace · XP · Wolf RPG<br>
            Có Font Tiếng Việt · Hỗ trợ JoiPlay (Android)
        </p>
        <div class="row justify-content-center mt-3">
            <div class="col-md-6">
                <form action="<?= BASE_URL ?>game" method="GET" class="d-flex gap-2 js-search-form" novalidate>
                    <input class="form-control" type="text" name="q" placeholder="Tìm game theo tên, mã RJ, Circle...">
                    <button class="btn btn-danger px-4" type="submit">
                        <i class="fa fa-search me-1"></i>Tìm
                    </button>
                </form>
            </div>
        </div>
        <!-- Filter nhanh theo Engine -->
        <div class="mt-3 d-flex flex-wrap justify-content-center gap-2">
            <a href="<?= BASE_URL ?>ban-dich" class="btn btn-sm btn-outline-light">
                Tất cả
            </a>
            <?php foreach ($engines as $eng): ?>
            <a href="<?= BASE_URL ?>ban-dich?engine=<?= (int)$eng['id'] ?>"
               class="btn btn-sm btn-outline-warning">
                <?= htmlspecialchars($eng['name']) ?>
            </a>
            <?php endforeach; ?>
            <a href="<?= BASE_URL ?>ban-dich?joiplay=1"
               class="btn btn-sm btn-outline-success">
                <i class="fa fa-mobile-alt me-1"></i>JoiPlay
            </a>
            <a href="<?= BASE_URL ?>ban-dich?free=1"
               class="btn btn-sm btn-outline-info">
                <i class="fa fa-gift me-1"></i>Miễn phí
            </a>
        </div>
    </div>
</section>

<!-- ===== BẢN DỊCH MỚI NHẤT ===== -->
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">
            <i class="fa fa-fire text-danger me-2"></i>Bản Dịch Mới Nhất
        </h4>
        <a href="<?= BASE_URL ?>ban-dich" class="btn btn-sm btn-outline-danger">
            Xem tất cả <i class="fa fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-3">
        <?php if (empty($latest)): ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="fa fa-box-open fa-3x mb-3"></i>
                <p>Chưa có bản dịch nào. Hãy import database mẫu!</p>
            </div>
        <?php else: ?>
            <?php foreach ($latest as $t): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm translation-card">
                    <!-- Ảnh game -->
                    <div class="position-relative">
                        <img src="<?= $t['cover_image'] ? BASE_URL.'public/images/covers/'.htmlspecialchars($t['cover_image']) : BASE_URL.'public/images/no-image.svg' ?>"
                             class="card-img-top" alt="<?= htmlspecialchars($t['game_title']) ?>"
                             style="height:180px;object-fit:cover;"
                             onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                        <!-- Badge giá -->
                        <span class="badge position-absolute top-0 end-0 m-2 <?= $t['price'] == 0 ? 'bg-success' : 'bg-danger' ?>">
                            <?= formatVnd($t['price']) ?>
                        </span>
                        <!-- Badge JoiPlay -->
                        <?php if ($t['is_joiplay_supported']): ?>
                        <span class="badge bg-primary position-absolute bottom-0 start-0 m-2">
                            <i class="fa fa-mobile-alt me-1"></i>JoiPlay
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-2">
                        <small class="text-muted">
                            <i class="fa fa-cog me-1"></i><?= htmlspecialchars($t['engine_name']) ?>
                        </small>
                        <h6 class="card-title mt-1 mb-1 fw-semibold" style="font-size:0.85rem;line-height:1.3">
                            <?= htmlspecialchars($t['vietnamese_title'] ?? $t['game_title']) ?>
                        </h6>
                        <p class="card-text small text-muted mb-2" style="font-size:0.78rem;">
                            <?= htmlspecialchars($t['title']) ?>
                        </p>
                        <!-- Tiến độ dịch -->
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="progress flex-grow-1" style="height:5px;">
                                <div class="progress-bar bg-success" style="width:<?= (int)$t['completion_percent'] ?>%"></div>
                            </div>
                            <small class="text-success fw-bold"><?= (int)$t['completion_percent'] ?>%</small>
                        </div>
                        <div class="d-flex gap-1 flex-wrap">
                            <?php if ($t['has_font_fix']): ?>
                            <span class="badge bg-secondary" style="font-size:0.65rem;">Font ✓</span>
                            <?php endif; ?>
                            <?php if ($t['has_image_translated']): ?>
                            <span class="badge bg-info text-dark" style="font-size:0.65rem;">Dịch ảnh ✓</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer p-2 bg-transparent border-top-0 d-flex gap-1">
                        <a href="<?= BASE_URL ?>ban-dich/<?= htmlspecialchars($t['slug']) ?>"
                           class="btn btn-sm btn-danger flex-grow-1 stretched-link">
                            <i class="fa fa-info-circle me-1"></i>Chi tiết
                        </a>
                        <?php if ($t['price'] > 0): ?>
                        <a href="<?= BASE_URL ?>gio-hang/add/<?= (int)$t['id'] ?>"
                           class="btn btn-sm btn-outline-danger position-relative z-2" title="Thêm vào giỏ hàng">
                            <i class="fa fa-cart-plus"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- ===== BẢN DỊCH MIỄN PHÍ ===== -->
    <?php if (!empty($free)): ?>
    <hr class="my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">
            <i class="fa fa-gift text-success me-2"></i>Bản Dịch Miễn Phí Nổi Bật
        </h4>
        <a href="<?= BASE_URL ?>ban-dich?free=1" class="btn btn-sm btn-outline-success">
            Xem tất cả <i class="fa fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="row g-3">
        <?php foreach ($free as $t): ?>
        <div class="col-6 col-md-3">
            <div class="card border-success border-2 h-100 translation-card position-relative">
                <div class="card-body text-center p-3 d-flex flex-column justify-content-between">
                    <div>
                        <i class="fa fa-gift fa-2x text-success mb-2"></i>
                        <h6 class="fw-bold" style="font-size:0.85rem;">
                            <?= htmlspecialchars($t['game_title']) ?>
                        </h6>
                        <small class="text-muted d-block mb-2"><?= htmlspecialchars($t['title']) ?></small>
                        <span class="badge bg-success mb-2">MIỄN PHÍ</span>
                    </div>
                    <div>
                        <a href="<?= BASE_URL ?>ban-dich/<?= htmlspecialchars($t['slug']) ?>"
                           class="btn btn-sm btn-success stretched-link">Xem &amp; Tải</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

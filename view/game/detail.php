<?php define('PAGE_TITLE', htmlspecialchars($game['title'] ?? 'Chi tiết Game')); ?>

<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>game">Danh sách Game</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($game['title']) ?></li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-4 align-items-start">
                <div class="col-md-5">
                    <?php
                    $coverImageForGallery = $game['cover_image'] ?? '';
                    $hideGalleryHeading   = true;
                    require __DIR__ . '/../partials/screenshots_gallery.php';
                    ?>
                </div>
                <div class="col-md-7">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge bg-dark"><?= htmlspecialchars($game['engine_name']) ?></span>
                        <span class="badge bg-secondary"><?= htmlspecialchars($game['age_rating']) ?></span>
                        <?php if (!empty($game['product_code'])): ?>
                            <span class="badge bg-info text-dark"><?= htmlspecialchars($game['product_code']) ?></span>
                        <?php endif; ?>
                    </div>
                    <h2 class="fw-bold mb-1"><?= htmlspecialchars($game['title']) ?></h2>
                    <?php if (!empty($game['vietnamese_title'])): ?>
                        <h5 class="text-danger mb-3"><?= htmlspecialchars($game['vietnamese_title']) ?></h5>
                    <?php endif; ?>
                    <p class="text-muted mb-2">
                        <i class="fa fa-users me-1"></i>Tác giả / Circle:
                        <strong><?= htmlspecialchars($game['circle_author'] ?? 'Đang cập nhật') ?></strong>
                    </p>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($game['description'] ?? 'Chưa có mô tả cho tựa game này.')) ?></p>
                </div>
            </div>
        </div>
    </div>

    <h4 class="fw-bold mb-3">
        <i class="fa fa-language text-danger me-2"></i>Các bản Việt hóa của game này (<?= count($translations) ?>)
    </h4>

    <?php if (empty($translations)): ?>
        <div class="alert alert-light border text-muted">
            Hiện chưa có bản dịch nào cho tựa game này.
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($translations as $t): ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($t['title']) ?></h6>
                                <span class="badge <?= $t['price'] == 0 ? 'bg-success' : 'bg-danger' ?>">
                                    <?= formatVnd($t['price']) ?>
                                </span>
                            </div>
                            <p class="small text-muted mb-2">
                                Phiên bản: <strong>v<?= htmlspecialchars($t['patch_version']) ?></strong> ·
                                Tiến độ: <strong class="text-success"><?= (int)$t['completion_percent'] ?>%</strong> ·
                                Dung lượng: <?= htmlspecialchars($t['file_size'] ?? 'N/A') ?>
                            </p>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <a href="<?= BASE_URL ?>ban-dich/<?= htmlspecialchars($t['slug']) ?>" class="btn btn-sm btn-danger stretched-link">
                                <i class="fa fa-info-circle me-1"></i>Xem chi tiết
                            </a>
                            <?php if ($t['price'] > 0): ?>
                                <a href="<?= BASE_URL ?>gio-hang/add/<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-danger position-relative z-2">
                                    <i class="fa fa-cart-plus me-1"></i>Thêm vào giỏ
                                </a>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>ban-dich/tai-xuong/<?= (int)$t['id'] ?>" class="btn btn-sm btn-success position-relative z-2">
                                    <i class="fa fa-download me-1"></i>Tải miễn phí
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

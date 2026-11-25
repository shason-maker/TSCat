<?php define('PAGE_TITLE', htmlspecialchars($trans['game_title'] ?? 'Chi tiết bản dịch')); ?>

<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?controller=translation&action=index">Bản dịch</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($trans['title']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Cột trái: ảnh + thông tin nhanh -->
        <div class="col-md-4">
            <img src="<?= $trans['cover_image'] ? BASE_URL.'public/images/covers/'.htmlspecialchars($trans['cover_image']) : BASE_URL.'public/images/no-image.svg' ?>"
                 class="img-fluid rounded shadow" alt="<?= htmlspecialchars($trans['game_title']) ?>"
                 onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">

            <!-- Thông tin kỹ thuật -->
            <div class="card mt-3 border-0 shadow-sm">
                <div class="card-header bg-dark text-white fw-bold py-2">
                    <i class="fa fa-info-circle me-2"></i>Thông tin kỹ thuật
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Engine</small>
                        <span class="badge bg-dark"><?= htmlspecialchars($trans['engine_name']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Phiên bản patch</small>
                        <span class="badge bg-secondary">v<?= htmlspecialchars($trans['patch_version']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Tương thích game</small>
                        <small><?= htmlspecialchars($trans['game_version_compat'] ?? 'Tất cả') ?></small>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Loại patch</small>
                        <?php
                        $patchLabels = [
                            'patch_only'  => '<span class="badge bg-info text-dark">Chép đè</span>',
                            'full_game'   => '<span class="badge bg-success">Full game</span>',
                            'apk_joiplay' => '<span class="badge bg-primary">APK JoiPlay</span>',
                        ];
                        echo $patchLabels[$trans['patch_type']] ?? $trans['patch_type'];
                        ?>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Tiến độ dịch</small>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress" style="width:60px;height:6px;">
                                <div class="progress-bar bg-success" style="width:<?= $trans['completion_percent'] ?>%"></div>
                            </div>
                            <span class="text-success fw-bold small"><?= $trans['completion_percent'] ?>%</span>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">JoiPlay (Android)</small>
                        <?= $trans['is_joiplay_supported'] 
                            ? '<span class="text-success"><i class="fa fa-check-circle"></i> Có</span>' 
                            : '<span class="text-danger"><i class="fa fa-times-circle"></i> Không</span>' ?>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Font tiếng Việt</small>
                        <?= $trans['has_font_fix'] 
                            ? '<span class="text-success"><i class="fa fa-check-circle"></i> Đã fix</span>' 
                            : '<span class="text-warning"><i class="fa fa-exclamation-circle"></i> Chưa</span>' ?>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Dịch ảnh/UI</small>
                        <?= $trans['has_image_translated'] 
                            ? '<span class="text-success"><i class="fa fa-check-circle"></i> Có</span>' 
                            : '<span class="text-muted"><i class="fa fa-minus-circle"></i> Chưa</span>' ?>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Dung lượng</small>
                        <small><?= htmlspecialchars($trans['file_size'] ?? 'N/A') ?></small>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Lượt tải</small>
                        <small><i class="fa fa-download me-1"></i><?= number_format($trans['downloads_count']) ?></small>
                    </li>
                    <?php if ($trans['product_code']): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <small class="text-muted">Mã game</small>
                        <code><?= htmlspecialchars($trans['product_code']) ?></code>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Cột phải: chi tiết + nút tải -->
        <div class="col-md-8">
            <h3 class="fw-bold"><?= htmlspecialchars($trans['title']) ?></h3>
            <p class="text-muted">
                <i class="fa fa-gamepad me-1"></i><?= htmlspecialchars($trans['game_title']) ?>
                <?php if ($trans['vietnamese_title']): ?>
                (<?= htmlspecialchars($trans['vietnamese_title']) ?>)
                <?php endif; ?>
                &nbsp;|&nbsp;
                <i class="fa fa-user me-1"></i>Dịch bởi: <strong><?= htmlspecialchars($trans['translator_name'] ?? 'Ẩn danh') ?></strong>
                <?php if ($trans['age_rating'] !== 'all_ages'): ?>
                &nbsp;<span class="badge bg-danger"><?= $trans['age_rating'] ?></span>
                <?php endif; ?>
            </p>

            <!-- Giá & nút tải -->
            <div class="card border-0 bg-light mb-4 p-3">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <?php if ($trans['price'] == 0): ?>
                        <h4 class="text-success fw-bold mb-0">
                            <i class="fa fa-gift me-2"></i>Miễn phí
                        </h4>
                        <a href="<?= BASE_URL ?>patches/<?= htmlspecialchars(basename($trans['file_download_url'])) ?>"
                           class="btn btn-success btn-lg">
                            <i class="fa fa-download me-2"></i>Tải xuống ngay
                        </a>
                    <?php else: ?>
                        <h4 class="text-danger fw-bold mb-0">
                            <?= number_format($trans['price'], 0, ',', '.') ?> VNĐ
                        </h4>
                        <?php if (isset($_SESSION['user'])): ?>
                            <a href="#" class="btn btn-danger btn-lg">
                                <i class="fa fa-shopping-cart me-2"></i>Mua & Tải ngay
                            </a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>?controller=auth&action=login" class="btn btn-outline-danger btn-lg">
                                <i class="fa fa-sign-in-alt me-2"></i>Đăng nhập để mua
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if ($trans['demo_link']): ?>
                    <a href="<?= htmlspecialchars($trans['demo_link']) ?>" class="btn btn-outline-secondary" target="_blank">
                        <i class="fa fa-eye me-1"></i>Xem thử
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Giới thiệu game -->
            <?php if ($trans['game_description']): ?>
            <h5 class="fw-bold border-bottom pb-2">Giới thiệu game</h5>
            <p><?= nl2br(htmlspecialchars($trans['game_description'])) ?></p>
            <?php endif; ?>

            <!-- Hướng dẫn cài đặt -->
            <?php if ($trans['installation_guide']): ?>
            <h5 class="fw-bold border-bottom pb-2 mt-4">
                <i class="fa fa-tools me-2 text-warning"></i>Hướng dẫn cài đặt
            </h5>
            <div class="alert alert-warning">
                <i class="fa fa-info-circle me-2"></i>
                <?= nl2br(htmlspecialchars($trans['installation_guide'])) ?>
            </div>
            <?php endif; ?>

            <!-- Đánh giá -->
            <h5 class="fw-bold border-bottom pb-2 mt-4">
                <i class="fa fa-star me-2 text-warning"></i>Đánh giá (<?= count($reviews) ?>)
            </h5>
            <?php if (empty($reviews)): ?>
                <p class="text-muted">Chưa có đánh giá nào. Hãy là người đầu tiên!</p>
            <?php else: ?>
                <?php foreach ($reviews as $r): ?>
                <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                    <div>
                        <div class="fw-semibold"><?= htmlspecialchars($r['username']) ?></div>
                        <div class="text-warning">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fa fa-star<?= $i <= $r['rating'] ? '' : '-o' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <small class="text-muted"><?= date('d/m/Y', strtotime($r['created_at'])) ?></small>
                        <p class="mb-0 mt-1"><?= htmlspecialchars($r['comment']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bản dịch liên quan -->
    <?php if (!empty($related)): ?>
    <hr class="my-5">
    <h5 class="fw-bold mb-3"><i class="fa fa-th-large me-2"></i>Bản dịch liên quan</h5>
    <div class="row g-3">
        <?php foreach ($related as $r): ?>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-2 text-center">
                    <small class="text-muted d-block"><?= htmlspecialchars($r['game_title']) ?></small>
                    <p class="small fw-semibold mt-1"><?= htmlspecialchars($r['title']) ?></p>
                    <a href="<?= BASE_URL ?>?controller=translation&action=detail&slug=<?= htmlspecialchars($r['slug']) ?>"
                       class="btn btn-sm btn-outline-danger">Chi tiết</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>




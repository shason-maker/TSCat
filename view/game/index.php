<?php define('PAGE_TITLE', 'Danh sách Game RPG Maker'); ?>

<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h4 class="fw-bold mb-0">
            <i class="fa fa-dice-d6 text-danger me-2"></i>Danh sách Game RPG
        </h4>
        <span class="badge bg-dark"><?= count($games) ?> tựa game</span>
    </div>

    <!-- Bộ lọc Engine + Tìm kiếm -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="<?= BASE_URL ?>game" class="row g-2 align-items-end js-search-form" novalidate>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Tìm kiếm Game</label>
                    <input type="text" name="q" class="form-control form-control-sm"
                           placeholder="Nhập tên game, tên Việt hóa, tác giả, mã RJ/Steam..."
                           value="<?= htmlspecialchars($keyword ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Lọc theo Engine</label>
                    <select name="engine" class="form-select form-select-sm">
                        <option value="">Tất cả Engine</option>
                        <?php foreach ($engines as $eng): ?>
                        <option value="<?= $eng['id'] ?>" <?= (isset($engine_id) && $engine_id == $eng['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($eng['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-danger w-100">
                        <i class="fa fa-search me-1"></i>Tìm kiếm
                    </button>
                    <a href="<?= BASE_URL ?>game" class="btn btn-sm btn-outline-secondary">Đặt lại</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3">
        <?php if (empty($games)): ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="fa fa-gamepad fa-3x mb-3 d-block"></i>
                <p class="mb-2">Không tìm thấy tựa game nào phù hợp với điều kiện lọc.</p>
                <a href="<?= BASE_URL ?>game" class="btn btn-sm btn-outline-danger">Xem tất cả game</a>
            </div>
        <?php else: ?>
            <?php foreach ($games as $g): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm translation-card">
                    <div class="position-relative">
                        <img src="<?= $g['cover_image'] ? BASE_URL.'public/images/covers/'.htmlspecialchars($g['cover_image']) : BASE_URL.'public/images/no-image.svg' ?>"
                             class="card-img-top" alt="<?= htmlspecialchars($g['title']) ?>"
                             style="height:175px;object-fit:cover;"
                             onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                        <span class="badge bg-dark position-absolute top-0 start-0 m-2">
                            <?= htmlspecialchars($g['engine_name']) ?>
                        </span>
                        <?php if ($g['age_rating'] !== 'all_ages'): ?>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                            <?= htmlspecialchars($g['age_rating']) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($g['title']) ?></h6>
                        <?php if (!empty($g['vietnamese_title'])): ?>
                            <div class="small text-danger fw-semibold mb-1"><?= htmlspecialchars($g['vietnamese_title']) ?></div>
                        <?php endif; ?>
                        <small class="text-muted d-block mb-2">
                            <i class="fa fa-user-edit me-1"></i><?= htmlspecialchars($g['circle_author'] ?? 'Chưa rõ') ?>
                        </small>
                        <p class="small text-muted mb-0" style="font-size:0.78rem;">
                            <?= htmlspecialchars(mb_strimwidth($g['description'] ?? '', 0, 85, '...', 'UTF-8')) ?>
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 p-3 pt-0 d-flex justify-content-between align-items-center">
                        <small class="text-success fw-semibold">
                            <i class="fa fa-language me-1"></i><?= (int)$g['translation_count'] ?> bản dịch
                        </small>
                        <?php $targetUrl = !empty($g['primary_trans_slug']) ? BASE_URL . 'ban-dich/' . htmlspecialchars($g['primary_trans_slug']) : BASE_URL . 'game/' . htmlspecialchars($g['slug']); ?>
                        <a href="<?= $targetUrl ?>" class="btn btn-sm btn-danger stretched-link">
                            Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

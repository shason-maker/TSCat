<?php define('PAGE_TITLE', 'Danh sách Bản Dịch'); ?>

<div class="container">
    <h4 class="fw-bold mb-3">
        <i class="fa fa-language text-danger me-2"></i>Tất cả Bản Dịch
    </h4>

    <!-- Bộ lọc -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body py-2">
            <form method="GET" action="<?= BASE_URL ?>ban-dich" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Engine RPG Maker</label>
                    <select name="engine" class="form-select form-select-sm">
                        <option value="">Tất cả Engine</option>
                        <?php foreach ($engines as $eng): ?>
                        <option value="<?= (int)$eng['id'] ?>" <?= (isset($_GET['engine']) && $_GET['engine'] == $eng['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($eng['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Độ tuổi</label>
                    <select name="age" class="form-select form-select-sm">
                        <option value="">Tất cả</option>
                        <option value="all_ages" <?= (isset($_GET['age']) && $_GET['age']=='all_ages') ? 'selected' : '' ?>>All Ages</option>
                        <option value="16+" <?= (isset($_GET['age']) && $_GET['age']=='16+') ? 'selected' : '' ?>>16+</option>
                        <option value="18+" <?= (isset($_GET['age']) && $_GET['age']=='18+') ? 'selected' : '' ?>>18+</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="joiplay" value="1" id="chkJoiplay"
                               <?= isset($_GET['joiplay']) ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="chkJoiplay">
                            <i class="fa fa-mobile-alt text-primary me-1"></i>JoiPlay
                        </label>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="free" value="1" id="chkFree"
                               <?= isset($_GET['free']) ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="chkFree">
                            <i class="fa fa-gift text-success me-1"></i>Miễn phí
                        </label>
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-danger w-100">
                        <i class="fa fa-filter me-1"></i>Lọc
                    </button>
                    <a href="<?= BASE_URL ?>ban-dich" class="btn btn-sm btn-outline-secondary">
                        Xóa lọc
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách bản dịch -->
    <div class="row g-3">
        <?php if (empty($translations)): ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="fa fa-search fa-3x mb-3 d-block"></i>
                Không tìm thấy bản dịch nào phù hợp.
            </div>
        <?php else: ?>
            <?php foreach ($translations as $t): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm translation-card">
                    <div class="position-relative">
                        <img src="<?= $t['cover_image'] ? BASE_URL.'public/images/covers/'.htmlspecialchars($t['cover_image']) : BASE_URL.'public/images/no-image.svg' ?>"
                             class="card-img-top" alt="<?= htmlspecialchars($t['game_title']) ?>"
                             style="height:170px;object-fit:cover;"
                             onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                        <span class="badge position-absolute top-0 end-0 m-2 <?= $t['price']==0 ? 'bg-success':'bg-danger' ?>">
                            <?= $t['price']==0 ? 'Free' : number_format($t['price'],0,',','.') . 'đ' ?>
                        </span>
                        <?php if ($t['is_joiplay_supported']): ?>
                        <span class="badge bg-primary position-absolute bottom-0 start-0 m-2" style="font-size:0.65rem;">
                            <i class="fa fa-mobile-alt me-1"></i>JoiPlay
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-2">
                        <small class="text-muted"><i class="fa fa-cog me-1"></i><?= htmlspecialchars($t['engine_name']) ?></small>
                        <h6 class="mt-1 mb-1 fw-semibold" style="font-size:0.85rem;line-height:1.3">
                            <?= htmlspecialchars($t['vietnamese_title'] ?? $t['game_title']) ?>
                        </h6>
                        <small class="text-muted"><?= htmlspecialchars($t['title']) ?></small>
                        <!-- Tiến độ -->
                        <div class="d-flex align-items-center gap-1 mt-2 mb-1">
                            <div class="progress flex-grow-1" style="height:4px;">
                                <div class="progress-bar bg-success" style="width:<?= (int)$t['completion_percent'] ?>%"></div>
                            </div>
                            <small class="text-success" style="font-size:0.7rem;"><?= (int)$t['completion_percent'] ?>%</small>
                        </div>
                        <div class="d-flex gap-1 flex-wrap">
                            <?php if ($t['age_rating'] === '18+'): ?>
                            <span class="badge bg-danger" style="font-size:0.6rem;">18+</span>
                            <?php endif; ?>
                            <?php if ($t['has_font_fix']): ?>
                            <span class="badge bg-secondary" style="font-size:0.6rem;">Font ✓</span>
                            <?php endif; ?>
                            <?php if ($t['has_image_translated']): ?>
                            <span class="badge bg-info text-dark" style="font-size:0.6rem;">Ảnh ✓</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer p-2 bg-transparent d-flex gap-1">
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
</div>

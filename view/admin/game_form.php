<?php
$isEdit = !empty($id);
define('PAGE_TITLE', $isEdit ? 'Chỉnh sửa Game' : 'Thêm Game mới');
?>

<div class="container">
    <?php require __DIR__ . '/_nav.php'; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span class="fw-bold"><?= $isEdit ? 'Chỉnh sửa Game #' . (int)$id : 'Thêm Game RPG mới' ?></span>
            <a href="<?= BASE_URL ?>admin/games" class="btn btn-sm btn-outline-light">Quay lại</a>
        </div>
        <div class="card-body p-4">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>admin/gameForm<?= $isEdit ? '/' . (int)$id : '' ?>"
                  enctype="multipart/form-data" id="formAdminGame" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="gameTitle">Tên Game gốc *</label>
                        <input type="text" class="form-control" id="gameTitle" name="title"
                               value="<?= htmlspecialchars($game['title'] ?? '') ?>" required>
                        <div class="invalid-feedback">Tên game phải có ít nhất 2 ký tự.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="gameVnTitle">Tên Tiếng Việt</label>
                        <input type="text" class="form-control" id="gameVnTitle" name="vietnamese_title"
                               value="<?= htmlspecialchars($game['vietnamese_title'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="gameEngine">Engine *</label>
                        <select class="form-select" id="gameEngine" name="engine_id" required>
                            <option value="">-- Chọn Engine --</option>
                            <?php foreach ($engines as $eng): ?>
                            <option value="<?= (int)$eng['id'] ?>" <?= (isset($game['engine_id']) && (int)$game['engine_id'] === (int)$eng['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($eng['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Vui lòng chọn Engine cho game.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="gameSlug">Slug URL (tự tạo nếu để trống)</label>
                        <input type="text" class="form-control" id="gameSlug" name="slug"
                               value="<?= htmlspecialchars($game['slug'] ?? '') ?>" placeholder="vd: ib-remake">
                        <div class="invalid-feedback">Slug chỉ chứa chữ thường, số và dấu gạch ngang.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="gameAge">Độ tuổi</label>
                        <select class="form-select" id="gameAge" name="age_rating">
                            <option value="all_ages" <?= (($game['age_rating'] ?? '') === 'all_ages') ? 'selected' : '' ?>>All Ages</option>
                            <option value="16+" <?= (($game['age_rating'] ?? '') === '16+') ? 'selected' : '' ?>>16+</option>
                            <option value="18+" <?= (($game['age_rating'] ?? '') === '18+') ? 'selected' : '' ?>>18+</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="gameAuthor">Tác giả / Circle</label>
                        <input type="text" class="form-control" id="gameAuthor" name="circle_author"
                               value="<?= htmlspecialchars($game['circle_author'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="gameCode">Mã sản phẩm (Steam / RJ)</label>
                        <input type="text" class="form-control" id="gameCode" name="product_code"
                               value="<?= htmlspecialchars($game['product_code'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="gameCover">Tên file ảnh bìa hiện tại</label>
                        <input type="text" class="form-control" id="gameCover" name="cover_image"
                               value="<?= htmlspecialchars($game['cover_image'] ?? '') ?>" placeholder="vd: ib.svg">
                    </div>

                    <div class="col-md-8">
                        <label class="form-label fw-semibold" for="gameCoverFile">
                            <i class="fa fa-image text-danger me-1"></i>Tải lên ảnh bìa mới (JPG, PNG, WEBP, SVG - tối đa 2MB)
                        </label>
                        <input type="file" class="form-control" id="gameCoverFile" name="cover_file"
                               accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
                        <div class="invalid-feedback">Ảnh bìa phải là jpg/png/webp/gif/svg và dung lượng tối đa 2MB.</div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <?php if (!empty($game['cover_image'])): ?>
                        <div class="d-flex align-items-center gap-2">
                            <img src="<?= BASE_URL ?>public/images/covers/<?= htmlspecialchars($game['cover_image']) ?>"
                                 alt="" class="rounded border" style="height:46px;width:68px;object-fit:cover;"
                                 onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                            <small class="text-muted">Ảnh hiện tại</small>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold" for="gameDesc">Mô tả game</label>
                        <textarea class="form-control" id="gameDesc" name="description" rows="4"><?= htmlspecialchars($game['description'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-danger fw-semibold">
                        <i class="fa fa-save me-1"></i><?= $isEdit ? 'Lưu thay đổi' : 'Thêm Game' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

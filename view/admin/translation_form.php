<?php
$isEdit = !empty($id);
define('PAGE_TITLE', $isEdit ? 'Chỉnh sửa Bản dịch' : 'Thêm Bản dịch mới');
?>

<div class="container">
    <?php require __DIR__ . '/_nav.php'; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span class="fw-bold"><?= $isEdit ? 'Chỉnh sửa Bản dịch #' . (int)$id : 'Thêm Bản dịch mới' ?></span>
            <a href="<?= BASE_URL ?>admin/translations" class="btn btn-sm btn-outline-light">Quay lại</a>
        </div>
        <div class="card-body p-4">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>admin/translationForm<?= $isEdit ? '/' . (int)$id : '' ?>"
                  enctype="multipart/form-data" id="formAdminTranslation" novalidate>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold" for="transTitle">Tiêu đề bản dịch *</label>
                        <input type="text" class="form-control" id="transTitle" name="title"
                               value="<?= htmlspecialchars($trans['title'] ?? '') ?>" required>
                        <div class="invalid-feedback">Tiêu đề bản dịch phải có ít nhất 5 ký tự.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="transGame">Tựa game *</label>
                        <select class="form-select" id="transGame" name="game_id" required>
                            <option value="">-- Chọn Game --</option>
                            <?php foreach ($games as $g): ?>
                            <option value="<?= (int)$g['id'] ?>" <?= (isset($trans['game_id']) && (int)$trans['game_id'] === (int)$g['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($g['title']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Vui lòng chọn game cho bản dịch.</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="transSlug">Slug URL (tự tạo nếu trống)</label>
                        <input type="text" class="form-control" id="transSlug" name="slug"
                               value="<?= htmlspecialchars($trans['slug'] ?? '') ?>">
                        <div class="invalid-feedback">Slug chỉ chứa chữ thường, số và dấu gạch ngang.</div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold" for="transVersion">Phiên bản</label>
                        <input type="text" class="form-control" id="transVersion" name="patch_version"
                               value="<?= htmlspecialchars($trans['patch_version'] ?? '1.0') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="transCompat">Tương thích game</label>
                        <input type="text" class="form-control" id="transCompat" name="game_version_compat"
                               value="<?= htmlspecialchars($trans['game_version_compat'] ?? 'Latest') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="transType">Loại Patch</label>
                        <select class="form-select" id="transType" name="patch_type">
                            <option value="patch_only" <?= (($trans['patch_type'] ?? '') === 'patch_only') ? 'selected' : '' ?>>Chép đè (Patch Only)</option>
                            <option value="full_game" <?= (($trans['patch_type'] ?? '') === 'full_game') ? 'selected' : '' ?>>Full Game</option>
                            <option value="apk_joiplay" <?= (($trans['patch_type'] ?? '') === 'apk_joiplay') ? 'selected' : '' ?>>APK JoiPlay</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="transPrice">Giá bán (VNĐ, 0 = Miễn phí) *</label>
                        <input type="number" class="form-control" id="transPrice" name="price" min="0" step="1000"
                               value="<?= htmlspecialchars($trans['price'] ?? '0') ?>" required>
                        <div class="invalid-feedback">Giá bán phải >= 0.</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="transProgress">Tiến độ (%) *</label>
                        <input type="number" class="form-control" id="transProgress" name="completion_percent" min="0" max="100"
                               value="<?= htmlspecialchars($trans['completion_percent'] ?? '100') ?>" required>
                        <div class="invalid-feedback">Tiến độ phải từ 0 đến 100%.</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="transFile">Tên file tải hiện tại</label>
                        <input type="text" class="form-control" id="transFile" name="file_download_url"
                               value="<?= htmlspecialchars($trans['file_download_url'] ?? '') ?>" placeholder="vd: patch_vn.zip">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" for="transSize">Dung lượng</label>
                        <input type="text" class="form-control" id="transSize" name="file_size"
                               value="<?= htmlspecialchars($trans['file_size'] ?? '') ?>" placeholder="Tự tính khi upload">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="transPatchFile">
                            <i class="fa fa-file-archive text-danger me-1"></i>Tải lên file Patch mới (.zip, .rar, .7z, .txt, .apk - tối đa 50MB)
                        </label>
                        <input type="file" class="form-control" id="transPatchFile" name="patch_file"
                               accept=".zip,.rar,.7z,.txt,.apk">
                        <div class="invalid-feedback">File patch phải là zip/rar/7z/txt/apk và dung lượng tối đa 50MB.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="transDemo">Link xem thử (nếu có)</label>
                        <input type="url" class="form-control" id="transDemo" name="demo_link"
                               value="<?= htmlspecialchars($trans['demo_link'] ?? '') ?>" placeholder="https://...">
                        <div class="invalid-feedback">Link xem thử phải là URL hợp lệ (bắt đầu bằng http:// hoặc https://).</div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold" for="transStatus">Trạng thái</label>
                        <select class="form-select" id="transStatus" name="status">
                            <option value="active" <?= (($trans['status'] ?? 'active') === 'active') ? 'selected' : '' ?>>Active</option>
                            <option value="pending" <?= (($trans['status'] ?? '') === 'pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="hidden" <?= (($trans['status'] ?? '') === 'hidden') ? 'selected' : '' ?>>Hidden</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-4 py-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="chkTransJoiplay" name="is_joiplay_supported"
                                   <?= (!isset($trans) || !empty($trans['is_joiplay_supported'])) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="chkTransJoiplay">Hỗ trợ JoiPlay (Android)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="chkTransFont" name="has_font_fix"
                                   <?= (!isset($trans) || !empty($trans['has_font_fix'])) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="chkTransFont">Đã fix Font tiếng Việt</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="chkTransImage" name="has_image_translated"
                                   <?= !empty($trans['has_image_translated']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="chkTransImage">Đã dịch Ảnh / UI</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold" for="transGuide">Hướng dẫn cài đặt</label>
                        <textarea class="form-control" id="transGuide" name="installation_guide" rows="4"><?= htmlspecialchars($trans['installation_guide'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-danger fw-semibold">
                        <i class="fa fa-save me-1"></i><?= $isEdit ? 'Lưu thay đổi' : 'Thêm Bản dịch' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

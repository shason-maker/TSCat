<?php
$galleryItems = [];
if (!empty($coverImageForGallery)) {
    $galleryItems[] = [
        'src'     => BASE_URL . 'public/images/covers/' . htmlspecialchars($coverImageForGallery),
        'caption' => 'Ảnh bìa chính thức',
    ];
}
if (!empty($screenshots)) {
    foreach ($screenshots as $s) {
        $rel = ltrim((string)$s['image_path'], '/');
        $src = (strpos($rel, '/') !== false)
            ? BASE_URL . 'image/' . $rel
            : BASE_URL . 'public/images/screenshots/' . $rel;
        $galleryItems[] = [
            'src'     => htmlspecialchars($src),
            'caption' => $s['caption'] ?: 'Ảnh giới thiệu trong game',
        ];
    }
}
?>
<?php if (!empty($galleryItems)): ?>
<div class="<?= !empty($hideGalleryHeading) ? 'mb-3' : 'mt-4 mb-4' ?>">
    <?php if (empty($hideGalleryHeading)): ?>
    <h5 class="fw-bold border-bottom pb-2 mb-3">
        <i class="fa fa-images text-danger me-2"></i>Ảnh giới thiệu trong game (<?= count($galleryItems) ?>)
    </h5>
    <?php endif; ?>

    <div class="cg-slider shadow-sm" id="cgSlider" tabindex="0">
        <!-- Khung ảnh chính + 2 nút mũi tên trái/phải -->
        <div class="cg-slider-main">
            <img src="<?= $galleryItems[0]['src'] ?>"
                 alt="<?= htmlspecialchars($galleryItems[0]['caption']) ?>"
                 id="cgMainImg"
                 role="button"
                 data-bs-toggle="modal"
                 data-bs-target="#screenshotPreviewModal"
                 onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">

            <?php if (count($galleryItems) > 1): ?>
            <button type="button" class="cg-arrow cg-arrow-prev js-cg-prev" aria-label="Ảnh trước">
                <i class="fa fa-chevron-left"></i>
            </button>
            <button type="button" class="cg-arrow cg-arrow-next js-cg-next" aria-label="Ảnh tiếp theo">
                <i class="fa fa-chevron-right"></i>
            </button>
            <?php endif; ?>

            <span class="cg-counter" id="cgCounter">1 / <?= count($galleryItems) ?></span>
        </div>

        <!-- Thanh thumbnail bên dưới giống ảnh mẫu -->
        <?php if (count($galleryItems) > 1): ?>
        <div class="cg-thumbs-bar">
            <button type="button" class="cg-thumb-nav js-cg-prev" aria-label="Ảnh trước">
                <i class="fa fa-chevron-left"></i>
            </button>

            <div class="cg-thumb-track" id="cgThumbTrack">
                <?php foreach ($galleryItems as $idx => $item): ?>
                <button type="button"
                        class="cg-thumb-item <?= $idx === 0 ? 'active' : '' ?>"
                        data-index="<?= $idx ?>"
                        data-src="<?= $item['src'] ?>"
                        data-caption="<?= htmlspecialchars($item['caption']) ?>"
                        aria-label="Xem ảnh <?= $idx + 1 ?>">
                    <img src="<?= $item['src'] ?>"
                         alt="<?= htmlspecialchars($item['caption']) ?>"
                         onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                </button>
                <?php endforeach; ?>
            </div>

            <button type="button" class="cg-thumb-nav js-cg-next" aria-label="Ảnh tiếp theo">
                <i class="fa fa-chevron-right"></i>
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal phóng to ảnh khi bấm vào khung ảnh chính -->
<div class="modal fade" id="screenshotPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark text-white border-0">
            <div class="modal-header border-secondary py-2">
                <h6 class="modal-title mb-0" id="screenshotModalCaption"><?= htmlspecialchars($galleryItems[0]['caption']) ?></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-2 text-center bg-black">
                <img src="<?= $galleryItems[0]['src'] ?>" id="screenshotModalImg" alt="" class="img-fluid rounded" style="max-height:82vh;">
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

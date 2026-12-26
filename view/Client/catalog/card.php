<?php
$ageClass = $it['age_rating'] === '18+' ? 'age-18' : ($it['age_rating'] === '16+' ? 'age-16' : '');
$initial  = mb_strtoupper(mb_substr($it['game_title'], 0, 2));
$percent  = (int)$it['completion_percent'];
$detailUrl = BASE_URL . 'ban-dich/' . urlencode($it['slug']);
?>
<div class="cat-card position-relative">
    <div class="cover">
        <?php if ($it['cover_image']): ?>
            <img src="<?= BASE_URL ?>public/images/covers/<?= e($it['cover_image']) ?>" alt="<?= e($it['game_title']) ?>"
                 onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
        <?php else: ?>
            <?= e($initial) ?>
        <?php endif; ?>
        <div class="badges">
            <span class="cat-badge"><?= e($it['engine_name']) ?></span>
            <span class="cat-badge type"><?= e(Catalog::$typeLabel[$it['patch_type']] ?? $it['patch_type']) ?></span>
            <?php if ($it['age_rating'] !== 'all_ages'): ?>
                <span class="cat-badge <?= $ageClass ?>"><?= e($it['age_rating']) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-body">
        <div class="card-title"><?= e($it['vietnamese_title'] ?: $it['game_title']) ?></div>
        <div class="card-sub"><?= e($it['title']) ?></div>
        <div class="meta">Tác giả: <b><?= e($it['circle_author'] ?: '—') ?></b></div>
        <div class="meta">Nhóm dịch: <b><?= e($it['translator_name']) ?></b> · v<?= e($it['patch_version']) ?></div>
        <div class="meta">
            Tiến độ <?= $percent ?>%
            <?= $it['is_joiplay_supported'] ? ' · 📱 JoiPlay' : '' ?>
            <?= $it['has_image_translated'] ? ' · 🖼 Dịch ảnh' : '' ?>
        </div>
        <div class="cat-progress"><div style="width:<?= $percent ?>%"></div></div>

        <div class="card-foot">
            <span class="price <?= $it['price'] > 0 ? '' : 'free' ?>"><?= money($it['price']) ?></span>
            <span>
                <?php if ($it['review_count']): ?>
                    <span class="stars">★</span> <?= e($it['avg_rating']) ?> (<?= (int)$it['review_count'] ?>) ·
                <?php endif; ?>
                ⬇ <?= number_format($it['downloads_count']) ?>
            </span>
        </div>

        <div class="d-flex gap-2 mt-2">
            <a href="<?= $detailUrl ?>" class="btn btn-sm btn-danger flex-grow-1 stretched-link">Chi tiết</a>
            <?php if ((float)$it['price'] > 0): ?>
                <a href="<?= BASE_URL ?>gio-hang/add/<?= (int)$it['id'] ?>" class="btn btn-sm btn-outline-light position-relative z-2" title="Thêm vào giỏ hàng">
                    <i class="fa fa-cart-plus"></i>
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>ban-dich/tai-xuong/<?= (int)$it['id'] ?>" class="btn btn-sm btn-success position-relative z-2" title="Tải miễn phí">
                    <i class="fa fa-download"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

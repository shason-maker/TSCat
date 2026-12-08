<?php
// Các nhóm checkbox: [tiêu đề, name, danh sách value => nhãn, mảng đang chọn]
$groups = [
    ['Loại bản dịch', 'type[]',    Catalog::$typeLabel,    $filters['types']],
    ['Độ tuổi',       'age[]',     Catalog::$ageLabel,     $filters['ages']],
    ['Giá',           'price[]',   Catalog::$priceLabel,   $filters['prices']],
    ['Tính năng',     'feature[]', Catalog::$featureLabel, $filters['features']],
];
?>
<!-- Bộ lọc dạng danh sách checkbox (giống ảnh mẫu) -->
<p class="filter-title">Thể loại &amp; bộ lọc:</p>
<input class="input filter-find" type="text" id="findOpt" placeholder="Find..." autocomplete="off">

<div class="filter-box" id="filterBox">
    <div class="group" data-group>
        <div class="group-label">Engine</div>
        <?php foreach ($engineList as $en): ?>
            <label class="opt">
                <input type="checkbox" name="engine[]" value="<?= (int)$en['id'] ?>" <?= checked($filters['engines'], $en['id']) ?>>
                <span class="opt-text"><?= e($en['name']) ?></span>
                <span class="count"><?= (int)$en['total'] ?></span>
            </label>
        <?php endforeach; ?>
    </div>

    <?php foreach ($groups as [$label, $name, $options, $selected]): ?>
        <div class="group" data-group>
            <div class="group-label"><?= e($label) ?></div>
            <?php foreach ($options as $value => $text): ?>
                <label class="opt">
                    <input type="checkbox" name="<?= e($name) ?>" value="<?= e($value) ?>" <?= checked($selected, $value) ?>>
                    <span class="opt-text"><?= e($text) ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <div class="no-match" id="noMatch">Không tìm thấy mục nào.</div>
</div>

<div class="filter-actions">
    <button class="btn" type="submit">Lọc<?= $activeCount ? " ($activeCount)" : '' ?></button>
    <a class="btn btn-ghost" href="index.php?controller=catalog">Xóa lọc</a>
</div>

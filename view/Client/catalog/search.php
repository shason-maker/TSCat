<!-- Thanh tìm kiếm: tên game, tác giả, sắp xếp -->
<div class="search-bar">
    <input class="input" type="text" name="q" value="<?= e($filters['q']) ?>"
           placeholder="Tên game (Ib, Omori, Mad Father...)">
    <input class="input" type="text" name="author" value="<?= e($filters['author']) ?>"
           placeholder="Tác giả / Circle / Nhóm dịch">
    <select name="sort" class="auto-submit">
        <?php foreach ($sorts as $key => $s): ?>
            <option value="<?= e($key) ?>" <?= $filters['sort'] === $key ? 'selected' : '' ?>><?= e($s[0]) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn-cat" type="submit">Tìm kiếm</button>
</div>

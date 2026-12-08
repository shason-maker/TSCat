<?php
/* Trang danh mục - biến nhận từ controller/Catalog.php:
 * $filters, $items, $engineList, $sorts, $activeCount */
?>
<h1 class="page-title">Danh mục <span>Việt hóa</span> RPG Maker</h1>

<form method="get" action="index.php" id="filterForm">
    <input type="hidden" name="controller" value="catalog">

    <?php require __DIR__ . '/search.php'; ?>

    <div class="layout">
        <aside>
            <?php require __DIR__ . '/filter.php'; ?>
        </aside>

        <main>
            <div class="result-head">
                Tìm thấy <b><?= count($items) ?></b> bản Việt hóa
            </div>

            <?php if (!$items): ?>
                <div class="empty">Không có bản dịch nào khớp với bộ lọc. Thử bỏ bớt điều kiện nhé.</div>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($items as $it): ?>
                        <?php require __DIR__ . '/card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</form>

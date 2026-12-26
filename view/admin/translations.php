<?php define('PAGE_TITLE', 'Quản lý Bản dịch'); ?>

<div class="container">
    <?php require __DIR__ . '/_nav.php'; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Danh sách Bản dịch (<?= count($translations) ?>)</h5>
        <a href="<?= BASE_URL ?>admin/translationForm" class="btn btn-sm btn-danger">
            <i class="fa fa-plus me-1"></i>Thêm Bản dịch mới
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tiêu đề bản dịch</th>
                        <th>Game</th>
                        <th>Phiên bản</th>
                        <th>Tiến độ</th>
                        <th>Giá bán</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($translations as $t): ?>
                    <tr>
                        <td>#<?= (int)$t['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($t['title']) ?></strong><br>
                            <small class="text-muted"><?= htmlspecialchars($t['engine_name']) ?> · <?= (int)$t['downloads_count'] ?> lượt tải</small>
                        </td>
                        <td class="small"><?= htmlspecialchars($t['game_title']) ?></td>
                        <td><span class="badge bg-secondary">v<?= htmlspecialchars($t['patch_version']) ?></span></td>
                        <td class="text-success fw-bold"><?= (int)$t['completion_percent'] ?>%</td>
                        <td class="fw-semibold <?= $t['price'] == 0 ? 'text-success' : 'text-danger' ?>">
                            <?= formatVnd($t['price']) ?>
                        </td>
                        <td>
                            <span class="badge <?= $t['status'] === 'active' ? 'bg-success' : ($t['status'] === 'pending' ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                                <?= htmlspecialchars($t['status']) ?>
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?= BASE_URL ?>admin/translationForm/<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                            <a href="<?= BASE_URL ?>admin/translationDelete/<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Bạn chắc chắn muốn xóa bản dịch này?')">
                                <i class="fa fa-trash"></i> Xóa
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

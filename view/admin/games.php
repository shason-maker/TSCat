<?php define('PAGE_TITLE', 'Quản lý Game'); ?>

<div class="container">
    <?php require __DIR__ . '/_nav.php'; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Danh sách Game (<?= count($games) ?>)</h5>
        <a href="<?= BASE_URL ?>admin/gameForm" class="btn btn-sm btn-danger">
            <i class="fa fa-plus me-1"></i>Thêm Game mới
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên Game</th>
                        <th>Engine</th>
                        <th>Tác giả</th>
                        <th>Độ tuổi</th>
                        <th>Bản dịch</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($games as $g): ?>
                    <tr>
                        <td>#<?= (int)$g['id'] ?></td>
                        <td>
                            <img src="<?= $g['cover_image'] ? BASE_URL.'public/images/covers/'.htmlspecialchars($g['cover_image']) : BASE_URL.'public/images/no-image.svg' ?>"
                                 alt="" class="rounded" style="width:52px;height:36px;object-fit:cover;"
                                 onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($g['title']) ?></strong><br>
                            <small class="text-muted"><?= htmlspecialchars($g['vietnamese_title'] ?? '') ?></small>
                        </td>
                        <td><span class="badge bg-dark"><?= htmlspecialchars($g['engine_name']) ?></span></td>
                        <td class="small"><?= htmlspecialchars($g['circle_author'] ?? '-') ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($g['age_rating']) ?></span></td>
                        <td><?= (int)$g['translation_count'] ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= BASE_URL ?>admin/gameForm/<?= (int)$g['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                            <a href="<?= BASE_URL ?>admin/gameDelete/<?= (int)$g['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Xóa game này sẽ xóa tất cả bản dịch của game. Bạn chắc chắn chứ?')">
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

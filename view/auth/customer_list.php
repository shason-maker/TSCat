<?php define('PAGE_TITLE', 'Quản lý Khách hàng'); ?>

<div class="container">
    <?php require __DIR__ . '/../admin/_nav.php'; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="fw-bold mb-0">
            <i class="fa fa-user-tag text-danger me-2"></i>Quản lý Khách hàng (<?= count($customers) ?>)
        </h5>
        <div class="d-flex gap-2">
            <form method="GET" action="<?= BASE_URL ?>khach-hang" class="d-flex gap-2">
                <input type="number" name="id" class="form-control form-control-sm" placeholder="Tìm theo mã KH (ID)"
                       value="<?= htmlspecialchars($_GET['id'] ?? ($_GET['customer_id'] ?? '')) ?>" min="1" style="width:180px;">
                <button type="submit" class="btn btn-sm btn-outline-dark">Tìm</button>
                <a href="<?= BASE_URL ?>khach-hang" class="btn btn-sm btn-outline-secondary">Tất cả</a>
            </form>
            <a href="<?= BASE_URL ?>khach-hang/them" class="btn btn-sm btn-danger">
                <i class="fa fa-plus me-1"></i>Thêm khách hàng
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Mã KH</th>
                        <th>Tài khoản</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số dư ví</th>
                        <th>Ngày tạo</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Không tìm thấy khách hàng nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                        <tr>
                            <td class="fw-semibold">#<?= (int)$c['id'] ?></td>
                            <td><?= htmlspecialchars($c['username']) ?></td>
                            <td><?= htmlspecialchars($c['full_name'] ?? '-') ?></td>
                            <td class="small"><?= htmlspecialchars($c['email']) ?></td>
                            <td class="text-success fw-semibold"><?= number_format((float)$c['balance'], 0, ',', '.') ?>đ</td>
                            <td class="small text-muted"><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= BASE_URL ?>khach-hang/sua/<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-edit"></i> Sửa
                                </a>
                                <a href="<?= BASE_URL ?>khach-hang/xoa/<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Xóa khách hàng <?= htmlspecialchars($c['username']) ?>?')">
                                    <i class="fa fa-trash"></i> Xóa
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

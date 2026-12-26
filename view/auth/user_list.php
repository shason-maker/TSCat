<?php define('PAGE_TITLE', 'Quản lý Người dùng (Auth)'); ?>

<div class="container">
    <?php require __DIR__ . '/../admin/_nav.php'; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="fw-bold mb-0">
            <i class="fa fa-users-cog text-danger me-2"></i>Quản lý Người dùng (<?= count($users) ?>)
        </h5>
        <div class="d-flex gap-2">
            <form method="GET" action="<?= BASE_URL ?>nguoi-dung" class="d-flex gap-2">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Tìm ID, username, email, tên..."
                       value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" style="width:220px;">
                <button type="submit" class="btn btn-sm btn-outline-dark">Tìm</button>
                <a href="<?= BASE_URL ?>nguoi-dung" class="btn btn-sm btn-outline-secondary">Tất cả</a>
            </form>
            <a href="<?= BASE_URL ?>nguoi-dung/them" class="btn btn-sm btn-danger">
                <i class="fa fa-plus me-1"></i>Thêm người dùng
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tài khoản</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Số dư ví</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Không tìm thấy người dùng nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="fw-semibold">#<?= (int)$u['id'] ?></td>
                            <td><?= htmlspecialchars($u['username']) ?></td>
                            <td><?= htmlspecialchars($u['full_name'] ?? '-') ?></td>
                            <td class="small"><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : ($u['role'] === 'translator' ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                                    <?= htmlspecialchars($u['role']) ?>
                                </span>
                            </td>
                            <td class="text-success fw-semibold"><?= number_format((float)$u['balance'], 0, ',', '.') ?>đ</td>
                            <td class="text-end text-nowrap">
                                <a href="<?= BASE_URL ?>nguoi-dung/sua/<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-edit"></i> Sửa
                                </a>
                                <?php if ((int)$u['id'] !== (int)($_SESSION['user']['id'] ?? 0)): ?>
                                <a href="<?= BASE_URL ?>nguoi-dung/xoa/<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Xóa tài khoản <?= htmlspecialchars($u['username']) ?>?')">
                                    <i class="fa fa-trash"></i> Xóa
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

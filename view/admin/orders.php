<?php define('PAGE_TITLE', 'Quản lý Đơn hàng'); ?>

<div class="container">
    <?php require __DIR__ . '/_nav.php'; ?>

    <h5 class="fw-bold mb-3">Danh sách Đơn hàng (<?= count($orders) ?>)</h5>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>SL</th>
                        <th>Tổng tiền</th>
                        <th>Phương thức</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Cập nhật</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="fw-semibold">
                            <a href="<?= BASE_URL ?>gio-hang/success?code=<?= urlencode($o['order_code']) ?>" class="text-decoration-none">
                                <?= htmlspecialchars($o['order_code']) ?>
                            </a>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($o['customer_name']) ?></strong><br>
                            <small class="text-muted"><?= htmlspecialchars($o['customer_email']) ?></small>
                        </td>
                        <td><?= (int)$o['item_count'] ?></td>
                        <td class="text-danger fw-bold"><?= number_format($o['total_amount'], 0, ',', '.') ?>đ</td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars(strtoupper($o['payment_method'])) ?></span></td>
                        <td>
                            <span class="badge <?= $o['payment_status'] === 'completed' ? 'bg-success' : ($o['payment_status'] === 'pending' ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                <?= htmlspecialchars($o['payment_status']) ?>
                            </span>
                        </td>
                        <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                        <td>
                            <form method="POST" action="<?= BASE_URL ?>admin/orderStatus" class="d-flex gap-1">
                                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                                <select name="payment_status" class="form-select form-select-sm" style="width:125px;">
                                    <option value="pending" <?= $o['payment_status'] === 'pending' ? 'selected' : '' ?>>pending</option>
                                    <option value="completed" <?= $o['payment_status'] === 'completed' ? 'selected' : '' ?>>completed</option>
                                    <option value="failed" <?= $o['payment_status'] === 'failed' ? 'selected' : '' ?>>failed</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-dark">Lưu</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

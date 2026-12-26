<?php define('PAGE_TITLE', 'Quản trị hệ thống'); ?>

<div class="container">
    <?php require __DIR__ . '/_nav.php'; ?>

    <!-- Thống kê tổng quan -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm border-start border-4 border-primary h-100">
                <div class="card-body">
                    <small class="text-muted">Tổng số Game</small>
                    <h3 class="fw-bold mb-0"><?= (int)$stats['games'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm border-start border-4 border-danger h-100">
                <div class="card-body">
                    <small class="text-muted">Bản Việt hóa</small>
                    <h3 class="fw-bold mb-0"><?= (int)$stats['translations'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm border-start border-4 border-warning h-100">
                <div class="card-body">
                    <small class="text-muted">Đơn hàng</small>
                    <h3 class="fw-bold mb-0"><?= (int)$stats['orders'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm border-start border-4 border-success h-100">
                <div class="card-body">
                    <small class="text-muted">Doanh thu (đã TT)</small>
                    <h4 class="fw-bold text-success mb-0"><?= number_format($stats['revenue'], 0, ',', '.') ?>đ</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Đơn hàng gần đây -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="fa fa-receipt me-2 text-danger"></i>Đơn hàng mới nhất</span>
            <a href="<?= BASE_URL ?>admin/orders" class="btn btn-sm btn-outline-light">Xem tất cả</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Thanh toán</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">Chưa có đơn hàng nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $o): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($o['order_code']) ?></td>
                            <td>
                                <?= htmlspecialchars($o['customer_name']) ?><br>
                                <small class="text-muted"><?= htmlspecialchars($o['customer_email']) ?></small>
                            </td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars(strtoupper($o['payment_method'])) ?></span></td>
                            <td class="text-danger fw-bold"><?= number_format($o['total_amount'], 0, ',', '.') ?>đ</td>
                            <td>
                                <span class="badge <?= $o['payment_status'] === 'completed' ? 'bg-success' : ($o['payment_status'] === 'pending' ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                    <?= htmlspecialchars($o['payment_status']) ?>
                                </span>
                            </td>
                            <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

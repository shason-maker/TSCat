<?php define('PAGE_TITLE', 'Lịch sử đơn hàng'); ?>

<div class="container">
    <h4 class="fw-bold mb-3">
        <i class="fa fa-history text-danger me-2"></i>Lịch sử đơn hàng của bạn
    </h4>

    <?php if (empty($orders)): ?>
        <div class="alert alert-light border text-center py-4">
            <p class="text-muted mb-2">Bạn chưa có đơn hàng nào.</p>
            <a href="<?= BASE_URL ?>ban-dich" class="btn btn-sm btn-danger">Xem danh sách bản dịch</a>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Số sản phẩm</th>
                            <th>Phương thức</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($o['order_code']) ?></td>
                            <td><?= (int)$o['item_count'] ?> bản dịch</td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars(strtoupper($o['payment_method'])) ?></span></td>
                            <td class="text-danger fw-bold"><?= number_format($o['total_amount'], 0, ',', '.') ?>đ</td>
                            <td>
                                <?php if ($o['payment_status'] === 'completed'): ?>
                                    <span class="badge bg-success">Hoàn thành</span>
                                <?php elseif ($o['payment_status'] === 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Chờ duyệt</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Thất bại</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>gio-hang/success?code=<?= urlencode($o['order_code']) ?>" class="btn btn-sm btn-outline-danger">
                                    Chi tiết
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

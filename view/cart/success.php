<?php define('PAGE_TITLE', 'Đặt hàng thành công'); ?>

<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <i class="fa fa-check-circle fa-4x text-success mb-3"></i>
                    <h3 class="fw-bold text-success">Đơn hàng đã được ghi nhận!</h3>
                    <p class="text-muted mb-3">
                        Mã đơn hàng: <strong class="text-dark"><?= htmlspecialchars($order['order_code']) ?></strong>
                    </p>

                    <div class="row text-start bg-light rounded p-3 mb-4 g-2 small">
                        <div class="col-sm-6"><strong>Khách hàng:</strong> <?= htmlspecialchars($order['customer_name']) ?></div>
                        <div class="col-sm-6"><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']) ?></div>
                        <div class="col-sm-6"><strong>Thanh toán:</strong> <?= htmlspecialchars(strtoupper($order['payment_method'])) ?></div>
                        <div class="col-sm-6">
                            <strong>Trạng thái:</strong>
                            <?php if ($order['payment_status'] === 'completed'): ?>
                                <span class="badge bg-success">Đã thanh toán</span>
                            <?php elseif ($order['payment_status'] === 'pending'): ?>
                                <span class="badge bg-warning text-dark">Chờ xác nhận</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Thất bại</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <h6 class="fw-bold text-start mb-2">Chi tiết bản dịch đã đặt:</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-sm text-start mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Game / Bản dịch</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end">Thành tiền</th>
                                    <th class="text-center">Tải patch</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($details as $d): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($d['game_title']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($d['translation_title']) ?></small>
                                    </td>
                                    <td class="text-center"><?= (int)$d['quantity'] ?></td>
                                    <td class="text-end fw-semibold"><?= formatVnd($d['price'] * $d['quantity']) ?></td>
                                    <td class="text-center">
                                        <?php if ($order['payment_status'] === 'completed' || (float)$d['price'] == 0): ?>
                                            <a href="<?= BASE_URL ?>ban-dich/tai-xuong/<?= (int)$d['translation_id'] ?>" class="btn btn-sm btn-success">
                                                <i class="fa fa-download me-1"></i>Tải ngay
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Chờ thanh toán</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Tổng thanh toán:</th>
                                    <th class="text-end text-danger"><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center gap-2">
                        <a href="<?= BASE_URL ?>" class="btn btn-danger">
                            <i class="fa fa-home me-1"></i>Về trang chủ
                        </a>
                        <?php if (isset($_SESSION['user'])): ?>
                        <a href="<?= BASE_URL ?>gio-hang/history" class="btn btn-outline-dark">
                            <i class="fa fa-history me-1"></i>Lịch sử đơn hàng
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

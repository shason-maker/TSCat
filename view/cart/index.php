<?php define('PAGE_TITLE', 'Giỏ hàng'); ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">
            <i class="fa fa-shopping-cart text-danger me-2"></i>Giỏ hàng của bạn
        </h4>
        <a href="<?= BASE_URL ?>ban-dich" class="btn btn-sm btn-outline-secondary">
            <i class="fa fa-arrow-left me-1"></i>Tiếp tục xem bản dịch
        </a>
    </div>

    <?php if (empty($cart)): ?>
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="fa fa-shopping-basket fa-4x text-muted mb-3"></i>
                <h5 class="fw-semibold">Giỏ hàng đang trống</h5>
                <p class="text-muted mb-3">Hãy chọn thêm các bản Việt hóa game RPG Maker để ủng hộ nhóm dịch nhé!</p>
                <a href="<?= BASE_URL ?>ban-dich" class="btn btn-danger">
                    <i class="fa fa-language me-1"></i>Khám phá bản dịch
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Bảng sản phẩm -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <form method="POST" action="<?= BASE_URL ?>gio-hang/update" id="formCartUpdate">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Bản dịch</th>
                                            <th class="text-end">Đơn giá</th>
                                            <th class="text-center" style="width:110px;">Số lượng</th>
                                            <th class="text-end">Thành tiền</th>
                                            <th class="text-center">Xóa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="<?= !empty($item['cover_image']) ? BASE_URL.'public/images/covers/'.htmlspecialchars($item['cover_image']) : BASE_URL.'public/images/no-image.svg' ?>"
                                                         alt="" class="rounded" style="width:54px;height:40px;object-fit:cover;"
                                                         onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                                                    <div>
                                                        <a href="<?= BASE_URL ?>ban-dich/<?= htmlspecialchars($item['slug']) ?>" class="fw-semibold text-decoration-none text-dark">
                                                            <?= htmlspecialchars($item['title']) ?>
                                                        </a>
                                                        <div class="small text-muted"><?= htmlspecialchars($item['game_title']) ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end fw-semibold"><?= formatVnd($item['price']) ?></td>
                                            <td class="text-center">
                                                <input type="number" name="qty[<?= (int)$item['id'] ?>]"
                                                       value="<?= (int)$item['quantity'] ?>" min="1" max="99"
                                                       class="form-control form-control-sm text-center js-cart-qty">
                                            </td>
                                            <td class="text-end text-danger fw-bold">
                                                <?= formatVnd($item['price'] * $item['quantity']) ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?= BASE_URL ?>gio-hang/remove/<?= (int)$item['id'] ?>"
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Xóa bản dịch này khỏi giỏ hàng?')">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 bg-light d-flex flex-wrap justify-content-between gap-2">
                                <a href="<?= BASE_URL ?>gio-hang/clear" class="btn btn-sm btn-outline-secondary"
                                   onclick="return confirm('Bạn muốn xóa toàn bộ giỏ hàng?')">
                                    <i class="fa fa-times me-1"></i>Xóa tất cả
                                </a>
                                <button type="submit" class="btn btn-sm btn-dark">
                                    <i class="fa fa-sync me-1"></i>Cập nhật giỏ hàng
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Form thanh toán -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">
                        <i class="fa fa-credit-card me-2 text-danger"></i>Thanh toán đơn hàng
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                            <span class="fw-semibold">Tổng cộng:</span>
                            <span class="fs-5 fw-bold text-danger"><?= number_format($totalAmount, 0, ',', '.') ?>đ</span>
                        </div>

                        <?php if (isset($_SESSION['user'])): ?>
                        <div class="alert alert-info py-2 small mb-3">
                            <i class="fa fa-wallet me-1"></i>Số dư ví hiện tại:
                            <strong><?= number_format((float)$_SESSION['user']['balance'], 0, ',', '.') ?>đ</strong>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="<?= BASE_URL ?>gio-hang/checkout" id="formCheckout" novalidate>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold" for="chkName">Họ tên người nhận</label>
                                <input type="text" class="form-control form-control-sm" id="chkName" name="customer_name"
                                       value="<?= htmlspecialchars($_SESSION['user']['full_name'] ?? '') ?>"
                                       placeholder="Nguyễn Văn A" required>
                                <div class="invalid-feedback">Vui lòng nhập họ tên (tối thiểu 2 ký tự).</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold" for="chkEmail">Email nhận link patch</label>
                                <input type="email" class="form-control form-control-sm" id="chkEmail" name="customer_email"
                                       value="<?= htmlspecialchars($_SESSION['user']['email'] ?? '') ?>"
                                       placeholder="email@example.com" required>
                                <div class="invalid-feedback">Vui lòng nhập địa chỉ email hợp lệ.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold" for="chkPayment">Phương thức thanh toán</label>
                                <select class="form-select form-select-sm" id="chkPayment" name="payment_method" required>
                                    <?php if (isset($_SESSION['user'])): ?>
                                    <option value="wallet">Ví tài khoản RPGViệt</option>
                                    <?php endif; ?>
                                    <option value="momo">Ví điện tử MoMo</option>
                                    <option value="vnpay">Cổng thanh toán VNPay</option>
                                    <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold" for="chkNote">Ghi chú (không bắt buộc)</label>
                                <textarea class="form-control form-control-sm" id="chkNote" name="note" rows="2"
                                          placeholder="Ghi chú cho nhóm dịch..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-danger w-100 fw-semibold">
                                <i class="fa fa-check-circle me-1"></i>Xác nhận thanh toán
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

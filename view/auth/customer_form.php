<?php define('PAGE_TITLE', $isEdit ? 'Sửa Khách hàng' : 'Thêm Khách hàng'); ?>

<div class="container">
    <?php require __DIR__ . '/../admin/_nav.php'; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span class="fw-bold"><?= $isEdit ? 'Chỉnh sửa Khách hàng #' . (int)($customer['id'] ?? 0) : 'Thêm Khách hàng mới' ?></span>
            <a href="<?= BASE_URL ?>khach-hang" class="btn btn-sm btn-outline-light">Quay lại</a>
        </div>
        <div class="card-body p-4">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST"
                  action="<?= BASE_URL ?><?= $isEdit ? 'khach-hang/sua/' . (int)($customer['id'] ?? 0) : 'khach-hang/them' ?>"
                  class="js-user-form" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tên đăng nhập *</label>
                        <input type="text" class="form-control" name="username"
                               value="<?= htmlspecialchars($customer['username'] ?? '') ?>" required>
                        <div class="invalid-feedback">Username phải từ 3-30 ký tự (chữ, số, _).</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email *</label>
                        <input type="email" class="form-control" name="email"
                               value="<?= htmlspecialchars($customer['email'] ?? '') ?>" required>
                        <div class="invalid-feedback">Email không hợp lệ.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Họ và tên</label>
                        <input type="text" class="form-control" name="full_name"
                               value="<?= htmlspecialchars($customer['full_name'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Số dư ví (VNĐ)</label>
                        <input type="number" class="form-control" name="balance" min="0" step="1000"
                               value="<?= htmlspecialchars($customer['balance'] ?? '0') ?>" required>
                        <div class="invalid-feedback">Số dư phải >= 0.</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Mật khẩu <?= $isEdit ? '(để trống nếu không đổi)' : '*' ?></label>
                        <input type="password" class="form-control" name="password" <?= $isEdit ? '' : 'required' ?>>
                        <div class="invalid-feedback">Mật khẩu tối thiểu 6 ký tự.</div>
                    </div>
                </div>
                <button type="submit" class="btn btn-danger fw-semibold mt-4">
                    <i class="fa fa-save me-1"></i><?= $isEdit ? 'Lưu thay đổi' : 'Thêm khách hàng' ?>
                </button>
            </form>
        </div>
    </div>
</div>

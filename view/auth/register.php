<?php define('PAGE_TITLE', 'Đăng ký tài khoản'); ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">
                        <i class="fa fa-user-plus text-danger me-2"></i>Đăng ký thành viên
                    </h4>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fa fa-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>dang-ky" id="formRegister" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="regUsername">Tên đăng nhập</label>
                                <input type="text" class="form-control" id="regUsername" name="username"
                                       placeholder="vd: gamer_vn"
                                       value="<?= htmlspecialchars($formData['username'] ?? '') ?>" required>
                                <div class="invalid-feedback">3-30 ký tự (chữ cái, số hoặc dấu _).</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="regFullName">Họ và tên</label>
                                <input type="text" class="form-control" id="regFullName" name="full_name"
                                       placeholder="Nguyễn Văn A"
                                       value="<?= htmlspecialchars($formData['full_name'] ?? '') ?>" required>
                                <div class="invalid-feedback">Họ và tên phải có ít nhất 2 ký tự.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold" for="regEmail">Email</label>
                                <input type="email" class="form-control" id="regEmail" name="email"
                                       placeholder="email@example.com"
                                       value="<?= htmlspecialchars($formData['email'] ?? '') ?>" required>
                                <div class="invalid-feedback">Vui lòng nhập đúng định dạng email.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="regPassword">Mật khẩu</label>
                                <input type="password" class="form-control" id="regPassword" name="password"
                                       placeholder="Tối thiểu 6 ký tự" required>
                                <div class="invalid-feedback">Mật khẩu phải có ít nhất 6 ký tự.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="regConfirm">Nhập lại mật khẩu</label>
                                <input type="password" class="form-control" id="regConfirm" name="confirm_password"
                                       placeholder="Nhập lại mật khẩu" required>
                                <div class="invalid-feedback">Mật khẩu nhập lại không khớp.</div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 fw-semibold mt-4">
                            <i class="fa fa-user-plus me-1"></i>Tạo tài khoản
                        </button>
                    </form>

                    <p class="text-center small mt-3 mb-0">
                        Đã có tài khoản?
                        <a href="<?= BASE_URL ?>dang-nhap" class="text-danger fw-semibold">Đăng nhập</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

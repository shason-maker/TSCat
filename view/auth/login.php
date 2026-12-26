<?php define('PAGE_TITLE', 'Đăng nhập'); ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">
                        <i class="fa fa-sign-in-alt text-danger me-2"></i>Đăng nhập RPGViệt
                    </h4>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fa fa-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>dang-nhap" id="formLogin" novalidate>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="loginIdentity">Tên đăng nhập hoặc Email</label>
                            <input type="text" class="form-control" id="loginIdentity" name="username"
                                   placeholder="admin hoặc email@example.com"
                                   value="<?= htmlspecialchars($_POST['username'] ?? ($_POST['email'] ?? '')) ?>" required>
                            <div class="invalid-feedback">Vui lòng nhập tên đăng nhập hoặc email (tối thiểu 3 ký tự).</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="loginPassword">Mật khẩu</label>
                            <input type="password" class="form-control" id="loginPassword" name="password"
                                   placeholder="Nhập mật khẩu" required>
                            <div class="invalid-feedback">Mật khẩu phải có ít nhất 6 ký tự.</div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 fw-semibold">
                            <i class="fa fa-sign-in-alt me-1"></i>Đăng nhập
                        </button>
                    </form>

                    <hr class="my-3">
                    <div class="alert alert-light border small mb-3">
                        <strong>Tài khoản mẫu (mật khẩu: <code>123456</code>):</strong><br>
                        Admin: <code>admin</code> | Thành viên: <code>gamerviet</code>
                    </div>

                    <p class="text-center small mb-0">
                        Chưa có tài khoản?
                        <a href="<?= BASE_URL ?>dang-ky" class="text-danger fw-semibold">Đăng ký ngay</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

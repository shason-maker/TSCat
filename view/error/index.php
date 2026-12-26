<?php
if (!defined('PAGE_TITLE')) {
    define('PAGE_TITLE', 'Lỗi ' . ($errorCode ?? 500));
}
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm text-center p-4">
                <div class="card-body">
                    <i class="fa fa-exclamation-triangle fa-4x text-danger mb-3"></i>
                    <h2 class="fw-bold text-danger"><?= (int)($errorCode ?? 500) ?></h2>
                    <h4 class="fw-semibold mb-2"><?= htmlspecialchars($errorTitle ?? 'Đã xảy ra lỗi') ?></h4>
                    <p class="text-muted mb-4"><?= htmlspecialchars($errorMessage ?? 'Vui lòng thử lại sau.') ?></p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="<?= BASE_URL ?>" class="btn btn-danger">
                            <i class="fa fa-home me-1"></i>Về trang chủ
                        </a>
                        <button type="button" class="btn btn-outline-secondary" onclick="history.back()">
                            <i class="fa fa-arrow-left me-1"></i>Quay lại
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lỗi hệ thống - <?= defined('SITE_NAME') ? SITE_NAME : 'RPGViệt' ?></title>
    <link href="<?= defined('BASE_URL') ? BASE_URL : '/RPGTranslation/' ?>public/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= defined('BASE_URL') ? BASE_URL : '/RPGTranslation/' ?>public/css/font-awesome.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow text-center p-4">
                <div class="card-body">
                    <i class="fa fa-database fa-4x text-danger mb-3"></i>
                    <h3 class="fw-bold text-danger">Lỗi <?= (int)($errorCode ?? 500) ?></h3>
                    <p class="text-muted mb-4"><?= htmlspecialchars($errorMessage ?? 'Không thể xử lý yêu cầu.') ?></p>
                    <a href="<?= defined('BASE_URL') ? BASE_URL : '/RPGTranslation/' ?>" class="btn btn-danger">
                        <i class="fa fa-refresh me-1"></i>Thử lại
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

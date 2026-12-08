<?php require_once __DIR__ . '/helpers.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'RPGViệt') ?></title>
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/css/catalog.css">
</head>
<body>
    <?php require __DIR__ . '/navbar.php'; ?>

    <div class="wrap">
        <?php require $content; ?>
    </div>

    <?php require __DIR__ . '/footer.php'; ?>
    <script src="public/js/catalog.js"></script>
</body>
</html>

<?php
// Session và Output Buffering PHẢI đặt trước khi xuất HTML
session_start();
ob_start();

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/const.php';

try {
    // Khởi tạo kết nối dùng chung
    $connect = new connect();
    $GLOBALS['connect'] = $connect;

    // Routing từ .htaccess hoặc query string
    $controller = isset($_GET['controller']) ? trim($_GET['controller']) : 'home';
    $action     = isset($_GET['action'])     ? trim($_GET['action'])     : 'index';

    require_once __DIR__ . '/view/layout.php';
} catch (Throwable $e) {
    // Làm sạch buffer nếu có lỗi xảy ra giữa chừng khi đang render
    if (ob_get_level() > 0) {
        ob_clean();
    }
    $errorCode    = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
    $errorMessage = $e->getMessage() ?: 'Đã xảy ra lỗi hệ thống ngoài ý muốn.';
    http_response_code($errorCode);
    require __DIR__ . '/view/error/standalone.php';
}

if (ob_get_level() > 0) {
    ob_end_flush();
}

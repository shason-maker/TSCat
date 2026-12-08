<?php
/* ============================================================
 * Router: index.php?controller=<tên>&action=<hàm>
 * Ví dụ:  index.php?controller=catalog&action=index
 * ============================================================ */

// Bảng định tuyến: key trên URL => [file controller, tên class]
$routes = [
    'catalog' => ['controller/Catalog.php', 'Catalog'],
    // 'home'  => ['controller/home.php', 'Home'],   // thêm controller mới ở đây
];

$controller = $_GET['controller'] ?? 'catalog';
$action     = $_GET['action'] ?? 'index';

if (!isset($routes[$controller])) {
    http_response_code(404);
    die('Không tìm thấy trang.');
}

[$file, $class] = $routes[$controller];
require_once __DIR__ . '/' . $file;

$obj = new $class();
if (!method_exists($obj, $action) || !is_callable([$obj, $action])) {
    http_response_code(404);
    die('Không tìm thấy chức năng.');
}
$obj->$action();

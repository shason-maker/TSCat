<?php
require_once __DIR__ . '/../controller/Home.php';
require_once __DIR__ . '/../controller/GameController.php';
require_once __DIR__ . '/../controller/TranslationController.php';
require_once __DIR__ . '/../controller/Catalog.php';
require_once __DIR__ . '/../controller/CartController.php';
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/AdminController.php';
require_once __DIR__ . '/../controller/ErrorController.php';

try {
    switch ($controller) {
        case 'home':
            $controllerInstance = new Home();
            break;
        case 'game':
            $controllerInstance = new GameController();
            break;
        case 'translation':
            $controllerInstance = new TranslationController();
            break;
        case 'catalog':
            $controllerInstance = new Catalog();
            break;
        case 'cart':
            $controllerInstance = new CartController();
            break;
        case 'auth':
            $controllerInstance = new AuthController();
            break;
        case 'admin':
            $controllerInstance = new AdminController();
            break;
        case 'error':
            $controllerInstance = new ErrorController();
            break;
        default:
            $controllerInstance = new ErrorController();
            $action = 'notFound';
            break;
    }

    if (isset($controllerInstance) && method_exists($controllerInstance, $action)) {
        $controllerInstance->$action();
    } else {
        $err = new ErrorController();
        $err->notFound();
    }
} catch (InvalidArgumentException $e) {
    $errorCode    = 400;
    $errorTitle   = 'Dữ liệu không hợp lệ';
    $errorMessage = $e->getMessage();
    require __DIR__ . '/error/index.php';
} catch (RuntimeException $e) {
    $errorCode    = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
    $errorTitle   = 'Lỗi xử lý hệ thống';
    $errorMessage = $e->getMessage();
    require __DIR__ . '/error/index.php';
} catch (Throwable $e) {
    $errorCode    = 500;
    $errorTitle   = 'Đã xảy ra ngoại lệ';
    $errorMessage = 'Hệ thống gặp sự cố khi xử lý yêu cầu. Vui lòng thử lại sau.';
    require __DIR__ . '/error/index.php';
}

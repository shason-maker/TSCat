<?php
require_once __DIR__ . '/../controller/Home.php';
require_once __DIR__ . '/../controller/GameController.php';
require_once __DIR__ . '/../controller/TranslationController.php';
require_once __DIR__ . '/../controller/AuthController.php';

switch ($controller) {
    case 'game':
        $controllerInstance = new GameController();
        break;
    case 'translation':
        $controllerInstance = new TranslationController();
        break;
    case 'auth':
        $controllerInstance = new AuthController();
        break;
    case 'home':
    default:
        $controllerInstance = new Home();
        break;
}

if (isset($controllerInstance) && method_exists($controllerInstance, $action)) {
    $controllerInstance->$action();
} else {
    // Fallback
    $c = new Home();
    $c->index();
}

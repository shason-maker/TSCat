<?php
// Session PHẢI đặt trước khi output HTML
session_start();

require_once 'config/db.php';
require_once 'config/const.php';

// Khởi tạo kết nối
$connect = new connect();

// Routing: ?controller=game&action=detail&id=1
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'home';
$action     = isset($_GET['action'])     ? $_GET['action']     : 'index';

require_once "view/layout.php";

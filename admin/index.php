<?php
require_once __DIR__ . "/../config/app.php";
require_once PROJECT_ROOT . "/controllers/admin/DashboardController.php";
require_once PROJECT_ROOT . "/controllers/admin/CategoryController.php";
require_once PROJECT_ROOT . "/controllers/admin/BrandController.php";
require_once PROJECT_ROOT . "/controllers/admin/ProductController.php";
require_once PROJECT_ROOT . "/controllers/admin/UserController.php";

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

// Controller và các action được phép của từng trang
$crud = ["index", "create", "store", "edit", "update", "delete"];
$routes = [
    "dashboard" => [DashboardController::class, ["index"]],
    "category"  => [CategoryController::class, $crud],
    "brand"     => [BrandController::class, $crud],
    "product"   => [ProductController::class, ["index"]],
    "user"      => [UserController::class, $crud],
];

if (!isset($routes[$page])) {
    http_response_code(404);
    echo "Trang không tồn tại.";
    exit;
}

[$class, $actions] = $routes[$page];

if (!in_array($action, $actions, true)) {
    http_response_code(404);
    echo "Chức năng không tồn tại.";
    exit;
}

$controller = new $class();
$controller->$action();

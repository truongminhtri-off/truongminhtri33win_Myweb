<?php
require_once __DIR__ . "/../config/app.php";
require_once PROJECT_ROOT . "/controllers/admin/BaseController.php";
foreach (["Dashboard", "Category", "Brand", "Product", "User"] as $name) {
    require_once PROJECT_ROOT . "/controllers/admin/{$name}Controller.php";
}

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

switch ($page) {
    case "dashboard": $controller = new DashboardController(); break;
    case "category":  $controller = new CategoryController(); break;
    case "brand":     $controller = new BrandController(); break;
    case "product":   $controller = new ProductController(); break;
    case "user":      $controller = new UserController(); break;
    default:
        http_response_code(404);
        exit("Trang không tồn tại.");
}

if (!in_array($action, ["index", "create", "store", "edit", "update", "delete"], true)
    || !method_exists($controller, $action)) {
    http_response_code(404);
    exit("Chức năng không tồn tại.");
}
$controller->$action();
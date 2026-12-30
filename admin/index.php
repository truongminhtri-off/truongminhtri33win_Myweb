<?php
session_start();

// Nạp cấu hình trước (đã có sẵn PROJECT_ROOT bên trong app.php)
require_once dirname(__DIR__) . '/config/app.php';
require_once PROJECT_ROOT . '/config/DatabasePDO.php';
require_once PROJECT_ROOT . '/helpers/upload.php';

// Nạp Models
require_once PROJECT_ROOT . '/models/Category.php';
require_once PROJECT_ROOT . '/models/Brand.php';
require_once PROJECT_ROOT . '/models/Product.php';
require_once PROJECT_ROOT . '/models/User.php';

// Nạp DAO
require_once PROJECT_ROOT . '/dao/CategoryDAO.php';
require_once PROJECT_ROOT . '/dao/BrandDAO.php';
require_once PROJECT_ROOT . '/dao/ProductDAO.php';
require_once PROJECT_ROOT . '/dao/UserDAO.php';

// Nạp Controllers
require_once PROJECT_ROOT . '/controllers/admin/BaseController.php';
require_once PROJECT_ROOT . '/controllers/admin/DashboardController.php';
require_once PROJECT_ROOT . '/controllers/admin/CategoryController.php';
require_once PROJECT_ROOT . '/controllers/admin/BrandController.php';
require_once PROJECT_ROOT . '/controllers/admin/ProductController.php';
require_once PROJECT_ROOT . '/controllers/admin/UserController.php';

// Lấy tham số điều hướng từ URL
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

switch ($page) {
    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'category':
        $controller = new CategoryController();
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            http_response_code(404);
            echo "Chức năng không tồn tại.";
        }
        break;

    case 'brand':
        $controller = new BrandController();
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            http_response_code(404);
            echo "Chức năng không tồn tại.";
        }
        break;

    case 'product':
        $controller = new ProductController();
        switch ($action) {
            case 'index':  $controller->index(); break;
            case 'create': $controller->create(); break;
            case 'store':  $controller->store(); break;
            case 'edit':   $controller->edit(); break;
            case 'update': $controller->update(); break;
            case 'delete': $controller->delete(); break;
            default:
                http_response_code(404);
                echo "Chức năng không tồn tại.";
        }
        break;

    case 'user':
        $controller = new UserController();
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            http_response_code(404);
            echo "Chức năng không tồn tại.";
        }
        break;

    default:
        http_response_code(404);
        echo "Trang không tồn tại.";
        break;
}

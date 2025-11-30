<?php
function render($viewPath, $vars = []) {
    extract($vars);
    $viewFile = $viewPath;
    include __DIR__ . '/views/layout.php';
}

$view = $_GET['view'] ?? 'dashboard';
$action = $_GET['action'] ?? null;

switch ($view) {
    case 'dashboard':
        render(__DIR__ . '/views/dashboard.php');
        break;

    case 'products':
        require_once __DIR__ . '/controllers/ProductController.php';
        $controller = new ProductController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action) {
            $controller->$action();
        } else {
            $controller->index();
        }
        break;

    case 'customers':
        require_once __DIR__ . '/controllers/CustomerController.php';
        $controller = new CustomerController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action) {
            $controller->$action();
        } else {
            $controller->index();
        }
        break;

    case 'orders':
        require_once __DIR__ . '/controllers/OrderController.php';
        $controller = new OrderController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action) {
            $controller->$action();
        } else {
            $controller->index();
        }
        break;

        case 'profile':
            require_once __DIR__ . '/controllers/ProfileController.php';
            $controller = new ProfileController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update') {
                $controller->update();
            } else {
                $controller->index();
            }
            break;   
        
            case 'search':
                require_once __DIR__ . '/controllers/SearchController.php';
                $controller = new SearchController();
                $controller->index(); // ← cette méthode inclut layout
                break;            
            
    default:
        render(__DIR__ . '/views/dashboard.php');
}

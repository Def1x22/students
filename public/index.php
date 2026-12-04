<?php
$root = dirname($_SERVER['DOCUMENT_ROOT']);
require_once $root . '/include/functions.php';
require_once $root . '/app/Controllers/StudentController.php';
require_once $root . '/app/Controllers/ProductController.php';

$studentController = new StudentController();
$productController = new ProductController();

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'index':
        $studentController->index();
        break;
    case 'show':
        $studentController->show();
        break;
    case 'create':
        $studentController->create();
        break;
    case 'statistics':
        $studentController->statistics();
        break;
    case 'products':
        $productController->index();
        break;
    case 'product':
        $productController->show();
        break;
    case 'product-create':
        $productController->create();
        break;
    default:
        http_response_code(404);
        echo 'Страница не найдена';
}
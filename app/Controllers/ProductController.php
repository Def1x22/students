<?php
require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/app/Models/Product.php';

class ProductController
{
    public function index(): void
    {
        $products = Product::all();
        require dirname($_SERVER['DOCUMENT_ROOT']) . '/app/Views/products/index.php';
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $product = $id ? Product::find((int) $id) : null;
        require dirname($_SERVER['DOCUMENT_ROOT']) . '/app/Views/products/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $title = '';
        $price = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $priceRaw = trim($_POST['price'] ?? '');

            if ($title === '') {
                $errors[] = 'Укажите наименование товара.';
            }
            if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw < 0) {
                $errors[] = 'Цена должна быть числом больше или равным нулю.';
            }

            if (!$errors) {
                Product::create($title, (float) $priceRaw);
                header('Location: index.php?action=products');
                exit;
            }
            $price = $priceRaw;
        }

        require dirname($_SERVER['DOCUMENT_ROOT']) . '/app/Views/products/create.php';
    }
}
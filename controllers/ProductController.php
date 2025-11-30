<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    public function index() {
        $products = Product::all();
        $viewFile = __DIR__ . '/../views/products.php';
        include __DIR__ . '/../views/layout.php';
    }

    public function store() {
        Product::create($_POST['name'], $_POST['sku'], $_POST['price'], $_POST['stock']);
        header("Location: index.php?view=products");
        exit;
    }

    public function delete() {
        Product::delete((int)$_POST['id']);
        header("Location: index.php?view=products");
        exit;
    }
}


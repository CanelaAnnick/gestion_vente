<?php
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Customer.php';

class OrderController {
    public function index() {
        $orders = Order::allWithCustomer();
        $customers = Customer::all();
        $viewFile = __DIR__ . '/../views/orders.php';
        include __DIR__ . '/../views/layout.php';
    }

    public function store() {
        Order::create((int)$_POST['customer_id'], $_POST['status'] ?? 'NEW');
        header("Location: index.php?view=orders");
        exit;
    }

    public function delete() {
        Order::delete((int)$_POST['id']);
        header("Location: index.php?view=orders");
        exit;
    }
}

<?php
require_once __DIR__ . '/../models/Customer.php';

class CustomerController {
    public function index() {
        $customers = Customer::all();
        $viewFile = __DIR__ . '/../views/customers.php';
        include __DIR__ . '/../views/layout.php';
    }

    public function store() {
        Customer::create($_POST['full_name'], $_POST['email'], $_POST['phone']);
        header("Location: index.php?view=customers");
        exit;
    }

    public function delete() {
        Customer::delete((int)$_POST['id']);
        header("Location: index.php?view=customers");
        exit;
    }
}

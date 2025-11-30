<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Order.php';

class SearchController {
    public function index() {
        $query = trim($_GET['q'] ?? '');
        $results = [
            'products' => [],
            'customers' => [],
            'orders' => []
        ];

        if ($query !== '') {
            // Recherche produits
            $stmt = Database::getConnection()->prepare("SELECT * FROM products WHERE name LIKE ?");
            $stmt->execute(['%'.$query.'%']);
            $results['products'] = $stmt->fetchAll();

            // Recherche clients
            $stmt = Database::getConnection()->prepare("SELECT * FROM customers WHERE full_name LIKE ? OR email LIKE ?");
            $stmt->execute(['%'.$query.'%', '%'.$query.'%']);
            $results['customers'] = $stmt->fetchAll();

            // Recherche commandes
            $stmt = Database::getConnection()->prepare("SELECT o.*, c.full_name 
                FROM orders o JOIN customers c ON c.id = o.customer_id 
                WHERE c.full_name LIKE ?");
            $stmt->execute(['%'.$query.'%']);
            $results['orders'] = $stmt->fetchAll();
        }

        $viewFile = __DIR__ . '/../views/search.php';
        include __DIR__ . '/../views/layout.php';
    }
}

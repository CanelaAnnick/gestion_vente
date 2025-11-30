<?php
require_once __DIR__ . '/../core/Database.php';

class Order {
    public static function allWithCustomer() {
        $sql = "SELECT o.id, o.status, o.created_at, c.full_name
                FROM orders o
                JOIN customers c ON c.id = o.customer_id
                ORDER BY o.created_at DESC";
        return Database::getConnection()->query($sql)->fetchAll();
    }

    public static function create($customer_id, $status = 'NEW') {
        $stmt = Database::getConnection()->prepare(
            "INSERT INTO orders (customer_id, status) VALUES (?, ?)"
        );
        return $stmt->execute([(int)$customer_id, $status]);
    }

    public static function delete($id) {
        $stmt = Database::getConnection()->prepare("DELETE FROM orders WHERE id = ?");
        return $stmt->execute([(int)$id]);
    }
}

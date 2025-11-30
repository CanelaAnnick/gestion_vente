<?php
require_once __DIR__ . '/../core/Database.php';

class Customer {
    public static function all() {
        $sql = "SELECT id, full_name, email, phone, created_at FROM customers ORDER BY created_at DESC";
        return Database::getConnection()->query($sql)->fetchAll();
    }

    public static function create($full_name, $email, $phone) {
        $stmt = Database::getConnection()->prepare(
            "INSERT INTO customers (full_name, email, phone) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$full_name, $email, $phone]);
    }

    public static function delete($id) {
        $stmt = Database::getConnection()->prepare("DELETE FROM customers WHERE id = ?");
        return $stmt->execute([(int)$id]);
    }
}

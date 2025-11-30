<?php
require_once __DIR__ . '/../core/Database.php';

class Product {
    public static function all() {
        $sql = "SELECT * FROM products ORDER BY created_at DESC";
        return Database::getConnection()->query($sql)->fetchAll();
    }

    public static function create($name, $sku, $price, $stock) {
        $stmt = Database::getConnection()->prepare(
            "INSERT INTO products (name, sku, price, stock) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$name, $sku, (float)$price, (int)$stock]);
    }

    public static function delete($id) {
        $stmt = Database::getConnection()->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([(int)$id]);
    }
}


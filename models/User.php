<?php
require_once __DIR__ . '/../core/Database.php';

class User {
    public static function get() {
        $sql = "SELECT id, full_name, email FROM users ORDER BY id ASC LIMIT 1";
        return Database::getConnection()->query($sql)->fetch();
    }

    public static function update($full_name, $email) {
        $stmt = Database::getConnection()->prepare(
            "UPDATE users SET full_name = ?, email = ? WHERE id = 1"
        );
        return $stmt->execute([$full_name, $email]);
    }
}

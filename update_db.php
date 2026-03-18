<?php
require_once 'db_connect.php';

try {
    // Add is_admin column if it doesn't exist
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'is_admin'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0");
        echo "Added 'is_admin' column to users table.<br>";
    } else {
        echo "'is_admin' column already exists.<br>";
    }

    // Set user with ID 1 as admin
    $pdo->exec("UPDATE users SET is_admin = 1 WHERE id = 1");
    echo "User ID 1 promoted to Super Admin.<br>";

} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>
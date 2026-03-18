<?php
require_once 'db_connect.php';

try {
    $stmt = $pdo->query("SELECT id, full_name, email, is_admin FROM users");
    $users = $stmt->fetchAll();
    
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th><th>Is Admin</th></tr>";
    foreach ($users as $u) {
        echo "<tr><td>{$u['id']}</td><td>{$u['full_name']}</td><td>{$u['email']}</td><td>{$u['is_admin']}</td></tr>";
    }
    echo "</table>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
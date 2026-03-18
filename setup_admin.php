<?php
require_once 'db_connect.php';

$admin_email = 'admin12@gmail.com';
$admin_pass = password_hash('admin1234', PASSWORD_DEFAULT);

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$admin_email]);
    $admin = $stmt->fetch();

    if (!$admin) {
        // Create admin
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, is_admin) VALUES (?, ?, ?, ?)");
        $stmt->execute(['System Administrator', $admin_email, $admin_pass, 1]);
        echo "Admin user created: admin12@gmail.com / admin1234<br>";
    } else {
        // Update admin password just in case
        $stmt = $pdo->prepare("UPDATE users SET password = ?, is_admin = 1 WHERE email = ?");
        $stmt->execute([$admin_pass, $admin_email]);
        echo "Admin user updated to: admin12@gmail.com / admin1234<br>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
<?php
require_once 'db_connect.php';

try {
    // 1. Add is_admin column if it doesn't exist
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'is_admin'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0");
        echo "Successfully added 'is_admin' column.<br>";
    }

    // 2. Setup the admin user
    $admin_email = 'admin12@gmail.com';
    $admin_pass = password_hash('admin1234', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$admin_email]);
    $admin = $stmt->fetch();

    if (!$admin) {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, is_admin) VALUES (?, ?, ?, ?)");
        $stmt->execute(['System Administrator', $admin_email, $admin_pass, 1]);
        echo "Admin created: admin12@gmail.com / admin1234<br>";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET password = ?, is_admin = 1 WHERE email = ?");
        $stmt->execute([$admin_pass, $admin_email]);
        echo "Admin updated: admin12@gmail.com / admin1234<br>";
    }

    echo "<b>System is ready! Try logging in now.</b>";

} catch (PDOException $e) {
    echo "CRITICAL ERROR: " . $e->getMessage();
}
?>
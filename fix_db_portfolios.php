<?php
require_once 'db_connect.php';

try {
    // Add created_at to portfolios table
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'created_at'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE portfolios ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        echo "Successfully added 'created_at' column to portfolios table.<br>";
    } else {
        echo "'created_at' column already exists.<br>";
    }

} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>
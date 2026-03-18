<?php
require_once 'db_connect.php';

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'content_json'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE portfolios ADD COLUMN content_json LONGTEXT");
        echo "Added 'content_json' column to portfolios table.<br>";
    }
    echo "Database check complete.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
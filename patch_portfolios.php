<?php
require_once 'db_connect.php';

try {
    $cols_to_add = [
        'github' => 'VARCHAR(255)',
        'linkedin' => 'VARCHAR(255)',
        'about_text' => 'TEXT'
    ];

    foreach ($cols_to_add as $col => $type) {
        $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE '$col'");
        if ($stmt->rowCount() == 0) {
            $pdo->exec("ALTER TABLE portfolios ADD COLUMN $col $type");
            echo "Added $col column.<br>";
        }
    }
    echo "Database patch complete.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
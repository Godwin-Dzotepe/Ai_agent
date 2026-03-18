<?php
require_once 'db_connect.php';

try {
    // Add columns to templates table for database-driven templates
    $columns = [
        'css_content' => 'LONGTEXT',
        'nav_html' => 'LONGTEXT',
        'hero_html' => 'LONGTEXT',
        'services_html' => 'LONGTEXT',
        'footer_html' => 'LONGTEXT',
        'is_db_driven' => 'TINYINT(1) DEFAULT 1'
    ];

    foreach ($columns as $col => $type) {
        $stmt = $pdo->query("SHOW COLUMNS FROM templates LIKE '$col'");
        if ($stmt->rowCount() == 0) {
            $pdo->exec("ALTER TABLE templates ADD COLUMN $col $type");
            echo "Added column '$col' to templates table.<br>";
        }
    }

    // Change preview_class to TEXT to store full URLs if needed
    $pdo->exec("ALTER TABLE templates MODIFY COLUMN preview_class TEXT");
    echo "Modified 'preview_class' to TEXT.<br>";

    echo "<b>Database migration for DB-driven templates complete!</b>";

} catch (PDOException $e) {
    echo "Migration Error: " . $e->getMessage();
}
?>
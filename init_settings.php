<?php
require_once 'db_connect.php';

try {
    // 1. Create settings table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(50) UNIQUE,
        setting_value TEXT
    )");

    // 2. Insert Gemini API Key placeholder (Replace 'YOUR_ACTUAL_KEY' with your real key)
    $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('gemini_api_key', ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->execute(['AIzaSyCJY_uZdQFVdFVx5g7wI-3OqN1i25yTZp4', 'AIzaSyCJY_uZdQFVdFVx5g7wI-3OqN1i25yTZp4']);

    echo "<b>Settings initialized!</b> Replace the placeholder key in your database or settings page to enable AI.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
<?php
require_once 'db_connect.php';
$stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'gemini_api_key'");
$stmt->execute();
$key = $stmt->fetchColumn();
echo "Stored Key: " . ($key ?: "NOT FOUND");
?>
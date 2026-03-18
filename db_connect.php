<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$dbname = 'portfoliai_db';
$username = 'root';
$password = ''; // Default XAMPP password
$port = 3308; // Using port 3308 as requested by the user.

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // For API calls, don't output HTML
    if (defined('API_REQUEST')) {
        throw new Exception("Database connection failed");
    }
    die("Connection failed: " . $e->getMessage());
}


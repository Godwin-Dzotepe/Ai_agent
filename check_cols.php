<?php
require_once 'db_connect.php';
$stmt = $pdo->query("DESCRIBE portfolios");
foreach ($stmt->fetchAll() as $col) {
    echo $col['Field'] . " - " . $col['Type'] . "<br>";
}
?>
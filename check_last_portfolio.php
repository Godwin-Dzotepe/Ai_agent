<?php
require_once 'db_connect.php';
$stmt = $pdo->query("SELECT * FROM portfolios ORDER BY id DESC LIMIT 1");
$res = $stmt->fetch();
if ($res) {
    print_r($res);
} else {
    echo "No portfolios found.";
}
?>
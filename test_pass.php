<?php
require_once 'db_connect.php';

$email = 'admin12@gmail.com';
$pass = 'admin1234';

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    if (password_verify($pass, $user['password'])) {
        echo "VERIFICATION SUCCESSFUL!";
    } else {
        echo "VERIFICATION FAILED! Hash: " . $user['password'];
    }
} else {
    echo "USER NOT FOUND!";
}
?>
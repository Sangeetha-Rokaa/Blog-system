<?php
require 'vendor/autoload.php';

$dsn = 'mysql:host=127.0.0.1;dbname=blog;charset=utf8mb4';
$pdo = new PDO($dsn, 'root', '');
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute(['Sangeetharoka41@gmail.com']);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "Admin user found!\n";
    echo "Email: " . $user['email'] . "\n";
    echo "Is Admin: " . $user['is_admin'] . "\n";
    echo "Password Hash: " . $user['password'] . "\n\n";
    
    // Test password
    $password = '123456';
    if (password_verify($password, $user['password'])) {
        echo "✓ Password '123456' is CORRECT!\n";
    } else {
        echo "✗ Password '123456' is INCORRECT!\n";
    }
} else {
    echo "Admin user not found!\n";
}
?>

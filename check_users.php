<?php
$dsn = 'mysql:host=127.0.0.1;dbname=blog;charset=utf8mb4';
$pdo = new PDO($dsn, 'root', '');
$stmt = $pdo->query('SELECT id, name, email, is_admin, password FROM users');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Users in database:\n";
foreach ($users as $user) {
    echo 'ID: ' . $user['id'] . ', Name: ' . $user['name'] . ', Email: ' . $user['email'] . ', Is Admin: ' . $user['is_admin'] . ', Password Hash: ' . substr($user['password'], 0, 20) . "...\n";
}
?>

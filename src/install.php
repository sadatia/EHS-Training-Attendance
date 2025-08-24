<?php
// seed_admin.php (run once, then delete)
// Usage: set $username and $password, load this script in browser/CLI.
require __DIR__ . '/config.php';

$username = 'admin';
$password = 'ChangeThisPassword!';

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
$stmt->execute([$username, $hash]);

echo "Admin user created: $username\n";

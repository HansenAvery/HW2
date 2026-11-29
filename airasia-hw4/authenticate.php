<?php
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: login.php?error=1', true, 303);
    exit;
}

$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;

if (!is_string($username) || !is_string($password)) {
    header('Location: login.php?error=1', true, 303);
    exit;
}

require_once __DIR__ . '/includes/db.php';

$statement = $pdo->prepare(
    'SELECT userId, userName, password, role FROM USER WHERE userName = :username LIMIT 1'
);
$statement->execute(['username' => $username]);
$user = $statement->fetch();

if ($user === false || !password_verify($password, $user['password'])) {
    header('Location: login.php?error=1', true, 303);
    exit;
}

session_start();
session_regenerate_id(true);
$_SESSION = [
    'userId' => (int) $user['userId'],
    'userName' => $user['userName'],
    'role' => $user['role'],
];

header('Location: card-list.php', true, 303);
exit;

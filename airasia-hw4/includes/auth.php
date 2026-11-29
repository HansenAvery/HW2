<?php
if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
    header('Location: login.php', true, 303);
    exit;
}

$userId = $_SESSION['userId'] ?? null;
$userName = $_SESSION['userName'] ?? null;
$role = $_SESSION['role'] ?? null;

if (!is_int($userId) || $userId < 1 || !is_string($userName) || $userName === ''
    || !is_string($role) || $role === '') {
    header('Location: login.php', true, 303);
    exit;
}

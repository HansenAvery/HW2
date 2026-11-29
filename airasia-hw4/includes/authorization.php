<?php
require_once __DIR__ . '/auth.php';

function hasRole(string ...$roles): bool
{
    return in_array($_SESSION['role'], $roles, true);
}

function requireRole(string ...$roles): void
{
    if (!hasRole(...$roles)) {
        http_response_code(403);
        exit('You are not authorized to access this page.');
    }
}

<?php
/**
 * Session & Role-Based Authentication Guard (Lab 11)
 * Include at the top of any protected dashboard or admin page.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login(array $allowed_roles = []): void
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        header('Location: ' . base_url('login.php?msg=auth_required'));
        exit;
    }

    if (!empty($allowed_roles) && !in_array($_SESSION['role'], $allowed_roles, true)) {
        header('Location: ' . base_url('login.php?msg=unauthorized'));
        exit;
    }
}

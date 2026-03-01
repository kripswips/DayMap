<?php

// Start session only if not already active.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Redirect to login if no valid session exists. */
function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

/** Redirect to dashboard if a session already exists (for login/signup pages). */
function require_guest(): void
{
    if (!empty($_SESSION['user_id'])) {
        header('Location: dashboard.php');
        exit;
    }
}

/** Return the current logged-in user id as int, or null. */
function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

/** Return the current user's display name, or empty string. */
function current_user_name(): string
{
    return $_SESSION['user_name'] ?? '';
}

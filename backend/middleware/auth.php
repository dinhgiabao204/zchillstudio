<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\middleware\auth.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if a user is logged in. Returns user info or exits with 401.
 */
function requireUserLogin() {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode([
            "status" => "error",
            "message" => "Unauthorized: Please log in as a customer."
        ]);
        exit();
    }
    return [
        "id" => $_SESSION['user_id'],
        "username" => $_SESSION['user_username'] ?? '',
        "email" => $_SESSION['user_email'] ?? ''
    ];
}

/**
 * Checks if an admin is logged in. Returns admin info or exits with 403.
 */
function requireAdminLogin() {
    if (!isset($_SESSION['admin_id'])) {
        http_response_code(403);
        echo json_encode([
            "status" => "error",
            "message" => "Forbidden: Admin access only."
        ]);
        exit();
    }
    return [
        "id" => $_SESSION['admin_id'],
        "username" => $_SESSION['admin_username'] ?? '',
        "role" => $_SESSION['admin_role'] ?? 'admin'
    ];
}

/**
 * Check if logged in (non-blocking)
 */
function getLoggedInUser() {
    if (isset($_SESSION['user_id'])) {
        return [
            "id" => $_SESSION['user_id'],
            "username" => $_SESSION['user_username'] ?? '',
            "email" => $_SESSION['user_email'] ?? ''
        ];
    }
    return null;
}

function getLoggedInAdmin() {
    if (isset($_SESSION['admin_id'])) {
        return [
            "id" => $_SESSION['admin_id'],
            "username" => $_SESSION['admin_username'] ?? '',
            "role" => $_SESSION['admin_role'] ?? 'admin'
        ];
    }
    return null;
}

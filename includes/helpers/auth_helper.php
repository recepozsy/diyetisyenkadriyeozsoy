<?php
// includes/helpers/auth_helper.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if a user is logged into the admin panel.
 * If not, redirects to the login page.
 */
function require_login() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Checks if the logged-in user has the 'admin' role.
 * If not, redirects them or returns an access denied response (for API calls).
 */
function require_admin($is_api_call = false) {
    require_login(); // Ensure they are at least logged in

    if (!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'admin') {
        if ($is_api_call) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Yetkisiz erişim. Bu işlem için tam yetkili yönetici olmanız gerekmektedir.']);
            exit;
        } else {
            // Redirect to index with an error or generic unauthorized page
            header("Location: index.php");
            exit;
        }
    }
}

/**
 * Returns the current user's role.
 */
function get_current_user_role() {
    return $_SESSION['admin_role'] ?? null;
}

/**
 * Checks if current user is an admin.
 */
function is_admin() {
    return get_current_user_role() === 'admin';
}

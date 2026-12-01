<?php
// includes/helpers/csrf_helper.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generates a new CSRF token and stores it in the session if one doesn't exist.
 * Returns the current token.
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        try {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } catch (Exception $e) {
            $_SESSION['csrf_token'] = bin2hex(uniqid('csrf_', true));
        }
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifies a given CSRF token against the one stored in the session.
 */
function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Outputs a hidden HTML input field containing the CSRF token.
 */
function csrf_input() {
    $token = generate_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
}


<?php

// Start a secure PHP session

if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');

    session_set_cookie_params([

        'lifetime' => 0,

        'path' => '/',

        'httponly' => true,

        'secure' => !empty($_SERVER['HTTPS']) &&
                    $_SERVER['HTTPS'] !== 'off',

        'samesite' => 'Lax'

    ]);

    session_start();

}


// Check whether the customer is logged in

function isLoggedIn() {

    return isset($_SESSION['user_id']) &&
           (int) $_SESSION['user_id'] > 0;

}


// Protect pages that require authentication

function requireLogin() {

    if (!isLoggedIn()) {

        header('Location: login.php');

        exit;

    }

}


// Check whether the current user is an admin

function isAdmin() {

    return isLoggedIn() &&
           ($_SESSION['role'] ?? '') === 'admin';

}


// Generate a CSRF security token

function csrfToken() {

    if (empty($_SESSION['auth_token'])) {

        $_SESSION['auth_token'] =
            bin2hex(random_bytes(32));

    }

    return $_SESSION['auth_token'];

}


// Verify the submitted CSRF token

function verifyCsrf($token) {

    return is_string($token) &&
           isset($_SESSION['auth_token']) &&
           is_string($_SESSION['auth_token']) &&
           hash_equals(
               $_SESSION['auth_token'],
               $token
           );

}


// Prevent HTML injection and XSS attacks

function escapeHtml($value) {

    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

}


// Get the logged-in user's ID

function currentUserId() {

    return isLoggedIn()
        ? (int) $_SESSION['user_id']
        : null;

}


// Get the logged-in user's full name

function currentUserName() {

    if (!isLoggedIn()) {

        return 'Guest';

    }

    return trim(
        ($_SESSION['first_name'] ?? '') . ' ' .
        ($_SESSION['last_name'] ?? '')
    );

}

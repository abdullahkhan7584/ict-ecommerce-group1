<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

header('Cache-Control: no-store');

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$adminQuery = $pdo->prepare("
    SELECT id, first_name, last_name, email, role
    FROM users
    WHERE id = ?
");

$adminQuery->execute([currentUserId()]);

$adminUser = $adminQuery->fetch();

if (!$adminUser || $adminUser['role'] !== 'admin') {

    http_response_code(403);
    exit('Access denied. Administrator privileges required.');

}

$_SESSION['role'] = $adminUser['role'];
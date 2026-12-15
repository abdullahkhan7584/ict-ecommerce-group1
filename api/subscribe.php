
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function sendResponse($success, $message, $status = 200)
{
    http_response_code($status);

    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);

    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    sendResponse(false, 'Invalid request method.', 405);

}

$email = $_POST['email'] ?? '';

if (!is_string($email)) {

    sendResponse(false, 'Invalid email address.', 400);

}

$email = strtolower(trim($email));

if (
    empty($email) ||
    strlen($email) > 254 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {

    sendResponse(
        false,
        'Please enter a valid email address.',
        400
    );

}

require_once __DIR__ . '/../config/database.php';

try {

    $statement = $pdo->prepare("
        INSERT INTO subscribers (email, status)
        VALUES (?, 'active')
    ");

    $statement->execute([$email]);

    sendResponse(
        true,
        'Successfully subscribed to TorqueX!',
        201
    );

} catch (PDOException $e) {

    if (($e->errorInfo[1] ?? null) == 1062) {

        sendResponse(
            false,
            'This email is already registered.',
            409
        );

    }

    error_log($e->getMessage());

    sendResponse(
        false,
        'Unable to subscribe. Please try again later.',
        500
    );

}

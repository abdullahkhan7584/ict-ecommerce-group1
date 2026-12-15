
<?php

require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function profileResponse($success, $message, $status = 200, $extra = []) {

    http_response_code($status);

    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $extra));

    exit;

}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    profileResponse(false, 'Invalid request.', 405);

}

if (!isLoggedIn()) {

    profileResponse(false, 'Please login again.', 401);

}

if (!verifyCsrf($_POST['csrf_token'] ?? '')) {

    profileResponse(false, 'Invalid session token.', 403);

}

require_once __DIR__ . '/../config/database.php';

$firstName = $_POST['first_name'] ?? '';
$lastName = $_POST['last_name'] ?? '';
$phone = $_POST['phone'] ?? '';

if (!is_string($firstName) ||
    !is_string($lastName) ||
    !is_string($phone)) {

    profileResponse(false, 'Invalid profile data.', 400);

}

$firstName = trim($firstName);
$lastName = trim($lastName);
$phone = trim($phone);

if ($firstName === '' ||
    $lastName === '' ||
    strlen($firstName) > 60 ||
    strlen($lastName) > 60) {

    profileResponse(false, 'Please enter valid names.', 400);

}

if (!preg_match('/^(03[0-9]{9}|\+923[0-9]{9})$/', $phone)) {

    profileResponse(false, 'Invalid mobile number.', 400);

}

try {

    $statement = $pdo->prepare("
        UPDATE users
        SET first_name = ?,
            last_name = ?,
            phone = ?
        WHERE id = ?
    ");

    $statement->execute([
        $firstName,
        $lastName,
        $phone,
        $_SESSION['user_id']
    ]);

    $_SESSION['first_name'] = $firstName;
    $_SESSION['last_name'] = $lastName;

    profileResponse(true, 'Profile updated successfully.', 200, [
        'first_name' => $firstName,
        'last_name' => $lastName
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    profileResponse(false, 'Unable to update profile.', 500);

}

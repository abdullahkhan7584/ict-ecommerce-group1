

<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/login-protection.php';
require_once __DIR__ . '/includes/security-logger.php';

if (isLoggedIn()) {
    header('Location: account.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $emailInput = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $email = is_string($emailInput)
        ? strtolower(trim($emailInput))
        : '';

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $csrf = $_POST['csrf_token'] ?? '';

    // Validate security token

    if (!is_string($csrf) || !verifyCsrf($csrf)) {

        $error = 'Invalid session. Refresh the page.';

    // Validate login credentials

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 254 ||
        !is_string($password) ||
        empty($password) ||
        strlen($password) > 72 ||
        strpos($password, "\0") !== false
    ) {

        $error = 'Invalid email or password.';

    } else {

        try {

            // Remove expired login attempts

            cleanupLoginAttempts($pdo);

            // Check database-based login restrictions

            if (isLoginBlocked($pdo, $email, $ip)) {
                logSecurityEvent(
                        $pdo,
                        'LOGIN_BLOCKED',
                        'Login blocked due to excessive failed attempts.',
                        'Warning',
                        null,
                        $email
                    );

                $error = 'Too many failed login attempts. '
                       . 'Please try again later.';

            } else {

                // Retrieve user using prepared statement

                $statement = $pdo->prepare("
                    SELECT id, first_name, last_name,
                           email, password_hash, role
                    FROM users
                    WHERE email = ?
                ");

                $statement->execute([$email]);

                $user = $statement->fetch();

                // Verify password

                if (
                    $user &&
                    password_verify(
                        $password,
                        $user['password_hash']
                    )
                ) {

                    // Clear failed attempts

                    clearFailedLogins($pdo, $email);
                    logSecurityEvent(
                        $pdo,
                        'LOGIN_SUCCESS',
                        'User authenticated successfully.',
                        'Info',
                        (int) $user['id'],
                        $email
                    );

                    // Prevent session fixation

                    session_regenerate_id(true);

                    // Create authenticated session

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['first_name'] = $user['first_name'];
                    $_SESSION['last_name'] = $user['last_name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];

                    // Remove previous security tokens

                    unset(
                        $_SESSION['login_attempts'],
                        $_SESSION['last_attempt'],
                        $_SESSION['auth_token']
                    );

                    header('Location: account.php');
                    exit;

                } else {

                    // Store failed attempt in MySQL

                    recordFailedLogin($pdo, $email, $ip);
                                    logSecurityEvent(
                    $pdo,
                    'LOGIN_FAILED',
                    'Invalid login credentials provided.',
                    'Warning',
                    null,
                    $email
                );

                    $error = 'Invalid email or password.';

                }

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = 'Login is temporarily unavailable. '
                   . 'Please try again later.';

        }

    }

}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/auth.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="auth-page">

    <div class="auth-card login-card">

        <div class="auth-heading">

            <i class="fa-solid fa-user-shield"></i>

            <span>WELCOME BACK</span>

            <h1>TORQUEX <em>LOGIN</em></h1>

            <p>Access your personal automotive account.</p>

        </div>

        <?php if (isset($_GET['registered'])): ?>

            <div class="auth-success">
                Account created successfully. Please login.
            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="auth-error" role="alert">
                <?= escapeHtml($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escapeHtml(csrfToken()) ?>">

            <div class="auth-field">

                <label for="email">Email Address</label>

                <input type="email"
                       id="email"
                       name="email"
                       value="<?= escapeHtml($email) ?>"
                       maxlength="254"
                       autocomplete="email"
                       required>

            </div>

            <div class="auth-field">

                <label for="password">Password</label>

                <div class="password-wrapper">

                    <input type="password"
                           name="password"
                           id="password"
                           autocomplete="current-password"
                           required>

                    <button type="button"
                            class="toggle-password"
                            data-target="password"
                            aria-label="Show password">

                        <i class="fa-regular fa-eye"></i>

                    </button>

                </div>

            </div>

            <button type="submit" class="auth-submit">

                LOGIN TO ACCOUNT

                <i class="fa-solid fa-arrow-right"></i>

            </button>

        </form>

        <p class="auth-switch">

            Don't have an account?

            <a href="register.php">Register Now</a>

        </p>

        <div class="auth-security">

            <i class="fa-solid fa-shield-halved"></i>

            Passwords protected using secure hashing.

        </div>

    </div>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="js/header.js"></script>
<script src="js/footer.js"></script>
<script src="js/auth.js"></script>

</body>
</html>

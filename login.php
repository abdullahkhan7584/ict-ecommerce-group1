
<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (isLoggedIn()) {
    header('Location: account.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = $_POST['password'] ?? '';

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {

        $error = 'Invalid session. Refresh the page.';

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

        $attempts = $_SESSION['login_attempts'] ?? 0;
        $lastAttempt = $_SESSION['last_attempt'] ?? 0;

        if (time() - $lastAttempt >= 300) {
            $attempts = 0;
        }

        if ($attempts >= 5) {

            $error = 'Too many attempts. Try again in 5 minutes.';

        } else {

            $statement = $pdo->prepare("
                SELECT id, first_name, last_name,
                       email, password_hash, role
                FROM users
                WHERE email = ?
            ");

            $statement->execute([$email]);

            $user = $statement->fetch();

            if ($user &&
                password_verify($password, $user['password_hash'])) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                unset(
                    $_SESSION['login_attempts'],
                    $_SESSION['last_attempt'],
                    $_SESSION['auth_token']
                );

                header('Location: account.php');
                exit;

            } else {

                $_SESSION['login_attempts'] = $attempts + 1;
                $_SESSION['last_attempt'] = time();

                $error = 'Invalid email or password.';

            }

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

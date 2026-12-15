
<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (isLoggedIn()) {
    header('Location: account.php');
    exit;
}

$error = '';

$firstName = '';
$lastName = '';
$email = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $firstName = trim((string)($_POST['first_name'] ?? ''));
    $lastName = trim((string)($_POST['last_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $phone = trim((string)($_POST['phone'] ?? ''));

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {

        $error = 'Invalid session. Please refresh the page.';

    } elseif (
        empty($firstName) ||
        empty($lastName) ||
        strlen($firstName) > 60 ||
        strlen($lastName) > 60
    ) {

        $error = 'Please enter valid first and last names.';

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 254
    ) {

        $error = 'Please enter a valid email address.';

    } elseif (
        !preg_match('/^(03[0-9]{9}|\+923[0-9]{9})$/', $phone)
    ) {

        $error = 'Please enter a valid Pakistani mobile number.';

    } elseif (
        !is_string($password) ||
        strlen($password) < 8 ||
        strlen($password) > 72 ||
        strpos($password, "\0") !== false
    ) {

        $error = 'Password must contain 8 to 72 bytes.';

    } elseif ($password !== $confirmPassword) {

        $error = 'Passwords do not match.';

    } elseif (($_POST['agreement'] ?? '') !== '1') {

        $error = 'Please accept the demonstration account agreement.';

    } else {

        try {

            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $check->execute([$email]);

            if ($check->fetch()) {

                $error = 'Unable to register with this email.';

            } else {

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $statement = $pdo->prepare("
                    INSERT INTO users (
                        first_name,
                        last_name,
                        email,
                        phone,
                        password_hash,
                        role
                    )
                    VALUES (?, ?, ?, ?, ?, 'customer')
                ");

                $statement->execute([
                    $firstName,
                    $lastName,
                    $email,
                    $phone,
                    $passwordHash
                ]);

                header('Location: login.php?registered=1');
                exit;

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = 'Unable to create account. Please try again.';

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | TorqueX</title>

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

    <div class="auth-card">

        <div class="auth-heading">

            <i class="fa-solid fa-user-plus"></i>

            <span>JOIN THE TORQUEX COMMUNITY</span>

            <h1>CREATE <em>ACCOUNT</em></h1>

            <p>Your automotive journey starts here.</p>

        </div>

        <?php if ($error): ?>

            <div class="auth-error" role="alert">
                <?= escapeHtml($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="register.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escapeHtml(csrfToken()) ?>">

            <div class="auth-grid">

                <div class="auth-field">

                    <label for="first-name">First Name</label>

                    <input type="text"
                           id="first-name"
                           name="first_name"
                           value="<?= escapeHtml($firstName) ?>"
                           maxlength="60"
                           autocomplete="given-name"
                           required>

                </div>

                <div class="auth-field">

                    <label for="last-name">Last Name</label>

                    <input type="text"
                           id="last-name"
                           name="last_name"
                           value="<?= escapeHtml($lastName) ?>"
                           maxlength="60"
                           autocomplete="family-name"
                           required>

                </div>

            </div>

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

                <label for="phone">Phone Number</label>

                <input type="tel"
                       id="phone"
                       name="phone"
                       value="<?= escapeHtml($phone) ?>"
                       placeholder="03XXXXXXXXX"
                       maxlength="20"
                       autocomplete="tel"
                       required>

            </div>

            <div class="auth-field">

                <label for="password">Password</label>

                <div class="password-wrapper">

                    <input type="password"
                           name="password"
                           id="password"
                           minlength="8"
                           maxlength="72"
                           autocomplete="new-password"
                           required>

                    <button type="button"
                            class="toggle-password"
                            data-target="password"
                            aria-label="Show password">

                        <i class="fa-regular fa-eye"></i>

                    </button>

                </div>

                <div class="password-strength">

                    <div id="strength-bar"></div>

                </div>

                <small id="strength-text">
                    Use at least 8 characters.
                </small>

            </div>

            <div class="auth-field">

                <label for="confirm-password">
                    Confirm Password
                </label>

                <input type="password"
                       name="confirm_password"
                       id="confirm-password"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       required>

            </div>

            <label class="auth-agreement">

                <input type="checkbox"
                       name="agreement"
                       value="1"
                       required>

                I understand this is a demonstration website.

            </label>

            <button type="submit" class="auth-submit">

                CREATE ACCOUNT

                <i class="fa-solid fa-arrow-right"></i>

            </button>

        </form>

        <p class="auth-switch">

            Already have an account?

            <a href="login.php">Login Here</a>

        </p>

    </div>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="js/header.js"></script>
<script src="js/footer.js"></script>
<script src="js/auth.js"></script>

</body>
</html>

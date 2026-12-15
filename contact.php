
<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

$error = '';
$success = $_SESSION['contact_success'] ?? '';

unset($_SESSION['contact_success']);

$name = '';
$email = '';
$subject = '';
$message = '';

$subjects = [
    'General Inquiry',
    'Product Information',
    'Order Support',
    'Vehicle Compatibility',
    'Technical Support',
    'Feedback'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {

        $error = 'Invalid security token. Refresh the page.';

    } elseif (
        empty($name) ||
        strlen($name) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 254 ||
        !in_array($subject, $subjects, true) ||
        strlen($message) < 10 ||
        strlen($message) > 2000
    ) {

        $error = 'Please enter valid information in all fields.';

    } else {

        try {

            $statement = $pdo->prepare("
                INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES (?, ?, ?, ?)
            ");

            $statement->execute([
                $name,
                $email,
                $subject,
                $message
            ]);

            $_SESSION['contact_success'] =
                'Your message has been submitted successfully.';

            header('Location: contact.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = 'Unable to submit your message. Please try again.';

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact Us | TorqueX</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/contact.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="contact-page">

    <section class="contact-hero">

        <span>TORQUEX SUPPORT CENTER</span>

        <h1>LET'S <em>CONNECT.</em></h1>

        <p>
            Questions about products, orders or your vehicle?
            Send us a message.
        </p>

    </section>

    <section class="contact-layout">

        <div class="contact-information">

            <span class="contact-label">GET IN TOUCH</span>

            <h2>How Can We Help?</h2>

            <p>
                Use our contact form to submit questions,
                suggestions or technical issues.
            </p>

            <article class="contact-info-card">

                <i class="fa-solid fa-headset"></i>

                <div>
                    <h3>Customer Support</h3>
                    <p>Product inquiries and general assistance.</p>
                </div>

            </article>

            <article class="contact-info-card">

                <i class="fa-solid fa-box"></i>

                <div>
                    <h3>Order Assistance</h3>
                    <p>Questions regarding your TorqueX orders.</p>
                </div>

            </article>

            <article class="contact-info-card">

                <i class="fa-solid fa-car"></i>

                <div>
                    <h3>Vehicle Assistance</h3>
                    <p>Automotive parts and maintenance inquiries.</p>
                </div>

            </article>

            <article class="contact-info-card">

                <i class="fa-solid fa-shield-halved"></i>

                <div>
                    <h3>Technical Support</h3>
                    <p>Report website issues or security concerns.</p>
                </div>

            </article>

            <div class="contact-notice">

                <i class="fa-solid fa-circle-info"></i>

                TorqueX is an academic demonstration platform.
                Messages are stored in the project database.

            </div>

        </div>

        <div class="contact-form-panel">

            <h2>Send a Message</h2>

            <p>Fill in the information below.</p>

            <?php if ($success): ?>

                <div class="contact-alert success" role="status">
                    <?= escapeHtml($success) ?>
                </div>

            <?php endif; ?>

            <?php if ($error): ?>

                <div class="contact-alert error" role="alert">
                    <?= escapeHtml($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="contact.php">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= escapeHtml(csrfToken()) ?>">

                <div class="contact-field">

                    <label for="name">Full Name</label>

                    <input type="text"
                           id="name"
                           name="name"
                           maxlength="100"
                           value="<?= escapeHtml($name) ?>"
                           placeholder="Enter your full name"
                           required>

                </div>

                <div class="contact-field">

                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email"
                           name="email"
                           maxlength="254"
                           value="<?= escapeHtml($email) ?>"
                           placeholder="Enter your email"
                           required>

                </div>

                <div class="contact-field">

                    <label for="subject">Subject</label>

                    <select id="subject" name="subject" required>

                        <option value="">Select a subject</option>

                        <?php foreach ($subjects as $option): ?>

                            <option value="<?= escapeHtml($option) ?>"
                                <?= $subject === $option ? 'selected' : '' ?>>

                                <?= escapeHtml($option) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="contact-field">

                    <label for="message">Your Message</label>

                    <textarea id="message"
                              name="message"
                              rows="6"
                              minlength="10"
                              maxlength="2000"
                              placeholder="How can we help you?"
                              required><?= escapeHtml($message) ?></textarea>

                </div>

                <button type="submit" class="contact-submit">

                    <i class="fa-solid fa-paper-plane"></i>

                    Send Message

                </button>

            </form>

        </div>

    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="js/main.js"></script>
<script src="js/products.js"></script>
<script src="js/header.js"></script>
<script src="js/footer.js"></script>

</body>
</html>


<?php

require_once __DIR__ . '/includes/admin-auth.php';

$error = '';
$success = $_SESSION['subscriber_success'] ?? '';

unset($_SESSION['subscriber_success']);

// Update subscription status

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {

        http_response_code(403);
        exit('Invalid security token.');

    }

    $id = filter_var(
        $_POST['subscriber_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $status = $_POST['status'] ?? '';

    if (
        !$id ||
        $id < 1 ||
        !in_array(
            $status,
            ['active', 'unsubscribed'],
            true
        )
    ) {

        $error = 'Invalid subscriber information.';

    } else {

        try {

            $statement = $pdo->prepare("
                UPDATE subscribers
                SET status = ?
                WHERE id = ?
                AND status <> ?
            ");

            $statement->execute([
                $status,
                $id,
                $status
            ]);

            if ($statement->rowCount() === 1) {

                $_SESSION['subscriber_success'] =
                    'Subscription status updated successfully.';

            } else {

                $_SESSION['subscriber_success'] =
                    'No subscription changes were made.';

            }

            header('Location: subscribers.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = 'Unable to update subscriber.';

        }

    }

}

// Retrieve subscribers

$subscribers = $pdo->query("
    SELECT id, email, status, subscribed_at
    FROM subscribers
    ORDER BY subscribed_at DESC, id DESC
")->fetchAll();

// Calculate statistics

$totalSubscribers = count($subscribers);

$activeSubscribers = 0;
$unsubscribed = 0;

foreach ($subscribers as $subscriber) {

    if ($subscriber['status'] === 'active') {

        $activeSubscribers++;

    } else {

        $unsubscribed++;

    }

}

$newSubscribers = (int) $pdo->query("
    SELECT COUNT(*)
    FROM subscribers
    WHERE subscribed_at >= NOW() - INTERVAL 30 DAY
")->fetchColumn();

$stats = [

    ['Total Subscribers',
     $totalSubscribers,
     'fa-envelope',
     'blue'],

    ['Active Subscribers',
     $activeSubscribers,
     'fa-user-check',
     'green'],

    ['Unsubscribed',
     $unsubscribed,
     'fa-user-xmark',
     'red'],

    ['New Subscribers (30 Days)',
     $newSubscribers,
     'fa-user-plus',
     'purple']

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Newsletter Management | TorqueX Admin</title>

    <link rel="stylesheet" href="../css/admin.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rajdhani:wght@400;500;600;700&display=swap">

</head>

<body class="admin-body">

<?php include __DIR__ . '/includes/sidebar.php'; ?>

<main class="admin-main">

    <header class="admin-topbar">

        <div class="admin-topbar-left">

            <button type="button"
                    id="admin-menu-toggle"
                    aria-label="Toggle navigation"
                    aria-controls="admin-sidebar"
                    aria-expanded="false">

                <i class="fa-solid fa-bars"></i>

            </button>

            <div>

                <h2>Newsletter Management</h2>

                <span>Store Management / Subscribers</span>

            </div>

        </div>

        <div class="admin-topbar-right">

            <span id="admin-clock"></span>

            <a href="../index.php#newsletter">

                View Newsletter

            </a>

        </div>

    </header>

    <div class="admin-content">

        <section class="admin-welcome">

            <div>

                <span>MARKETING CONTROL CENTER</span>

                <h1>Newsletter Subscribers</h1>

                <p>
                    Manage your newsletter audience and
                    monitor subscription activity.
                </p>

            </div>

            <i class="fa-solid fa-envelope-open-text"></i>

        </section>

        <!-- Subscriber Statistics -->

        <section class="admin-stats-grid">

            <?php foreach ($stats as $stat): ?>

                <article class="admin-stat-card">

                    <div class="admin-stat-top">

                        <span>
                            <?= escapeHtml($stat[0]) ?>
                        </span>

                        <div class="admin-stat-icon <?= escapeHtml($stat[3]) ?>">

                            <i class="fa-solid <?= escapeHtml($stat[2]) ?>"></i>

                        </div>

                    </div>

                    <strong>
                        <?= (int) $stat[1] ?>
                    </strong>

                </article>

            <?php endforeach; ?>

        </section>

        <?php if ($success): ?>

            <div class="admin-alert success" role="status">

                <?= escapeHtml($success) ?>

            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="admin-alert error" role="alert">

                <?= escapeHtml($error) ?>

            </div>

        <?php endif; ?>

        <!-- Subscriber Directory -->

        <section class="admin-panel">

            <div class="admin-panel-heading">

                <div>

                    <h2>Subscriber Directory</h2>

                    <p id="subscriber-count">

                        <?= $totalSubscribers ?> subscribers

                    </p>

                </div>

            </div>

            <div class="admin-subscriber-filters">

                <input type="search"
                       id="subscriber-search"
                       aria-label="Search subscribers"
                       placeholder="Search email address...">

                <select id="subscriber-filter"
                        aria-label="Subscription status">

                    <option value="">All Subscribers</option>

                    <option value="active">Active</option>

                    <option value="unsubscribed">

                        Unsubscribed

                    </option>

                </select>

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Email Address</th>
                            <th>Subscription Date</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($subscribers as $subscriber): ?>

                            <tr class="admin-subscriber-row"
                                data-email="<?= escapeHtml($subscriber['email']) ?>"
                                data-status="<?= escapeHtml($subscriber['status']) ?>">

                                <td>

                                    #<?= (int) $subscriber['id'] ?>

                                </td>

                                <td>

                                    <div class="subscriber-email">

                                        <i class="fa-solid fa-envelope"></i>

                                        <?= escapeHtml($subscriber['email']) ?>

                                    </div>

                                </td>

                                <td>

                                    <?= date(
                                        'd M Y',
                                        strtotime($subscriber['subscribed_at'])
                                    ) ?>

                                </td>

                                <td>

                                    <?php if ($subscriber['status'] === 'active'): ?>

                                        <span class="admin-status status-delivered">

                                            Active

                                        </span>

                                    <?php else: ?>

                                        <span class="admin-status status-cancelled">

                                            Unsubscribed

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <form method="POST"
                                          class="subscriber-status-form">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= escapeHtml(csrfToken()) ?>">

                                        <input type="hidden"
                                               name="subscriber_id"
                                               value="<?= (int) $subscriber['id'] ?>">

                                        <?php if ($subscriber['status'] === 'active'): ?>

                                            <input type="hidden"
                                                   name="status"
                                                   value="unsubscribed">

                                            <button type="submit"
                                                    class="subscriber-deactivate-btn">

                                                <i class="fa-solid fa-ban"></i>

                                                Unsubscribe

                                            </button>

                                        <?php else: ?>

                                            <input type="hidden"
                                                   name="status"
                                                   value="active">

                                            <button type="submit"
                                                    class="subscriber-activate-btn">

                                                <i class="fa-solid fa-check"></i>

                                                Reactivate

                                            </button>

                                        <?php endif; ?>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <p id="subscribers-empty"
                   class="admin-empty-message"
                   hidden>

                    No matching subscribers found.

                </p>

            </div>

        </section>

        <!-- Newsletter Information -->

        <section class="admin-panel subscriber-info-panel">

            <i class="fa-solid fa-circle-info"></i>

            <div>

                <h3>Newsletter Information</h3>

                <p>

                    Subscriber email addresses are stored
                    securely in the TorqueX database.

                    This module manages subscription records.
                    Automated email campaigns are not enabled.

                </p>

            </div>

        </section>

        <footer class="admin-footer">

            &copy; <?= date('Y') ?> TorqueX Administration

        </footer>

    </div>

</main>

<script src="../js/admin.js"></script>
<script src="../js/admin-subscribers.js"></script>

</body>
</html>

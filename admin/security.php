
<?php

require_once __DIR__ . '/includes/admin-auth.php';
require_once __DIR__ . '/../config/database.php';

// Security statistics

$stats = $pdo->query("
    SELECT
        COUNT(*) AS total,
        COUNT(CASE WHEN event_type = 'LOGIN_SUCCESS'
            THEN 1 END) AS successful,
        COUNT(CASE WHEN event_type = 'LOGIN_FAILED'
            THEN 1 END) AS failed,
        COUNT(CASE WHEN event_type = 'LOGIN_BLOCKED'
            THEN 1 END) AS blocked
    FROM security_logs
")->fetch();

// Retrieve recent security events

$logs = $pdo->query("
    SELECT *
    FROM security_logs
    ORDER BY id DESC
    LIMIT 100
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Security Monitoring | TorqueX Admin</title>

    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/admin-security.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<?php include __DIR__ . '/includes/sidebar.php'; ?>

<main class="security-main">

    <div class="security-heading">

        <span>TORQUEX ADMINISTRATION</span>

        <h1>
            <i class="fa-solid fa-shield-halved"></i>
            Security Monitoring
        </h1>

        <p>Monitor authentication activity and suspicious login attempts.</p>

    </div>

    <section class="security-stats">

        <article class="security-card">

            <i class="fa-solid fa-list"></i>

            <h2><?= (int) $stats['total'] ?></h2>

            <p>Total Security Events</p>

        </article>

        <article class="security-card successful">

            <i class="fa-solid fa-circle-check"></i>

            <h2><?= (int) $stats['successful'] ?></h2>

            <p>Successful Logins</p>

        </article>

        <article class="security-card failed">

            <i class="fa-solid fa-triangle-exclamation"></i>

            <h2><?= (int) $stats['failed'] ?></h2>

            <p>Failed Logins</p>

        </article>

        <article class="security-card blocked">

            <i class="fa-solid fa-ban"></i>

            <h2><?= (int) $stats['blocked'] ?></h2>

            <p>Blocked Attempts</p>

        </article>

    </section>

    <section class="security-panel">

        <div class="security-panel-heading">

            <h2>Recent Security Events</h2>

            <a href="security.php" class="security-refresh">
                <i class="fa-solid fa-rotate"></i>
                Refresh
            </a>

        </div>

        <div class="security-table-wrapper">

            <table class="security-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Event</th>
                        <th>Email</th>
                        <th>IP Address</th>
                        <th>Description</th>
                        <th>Severity</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (empty($logs)): ?>

                    <tr>
                        <td colspan="7">
                            No security events recorded yet.
                        </td>
                    </tr>

                <?php endif; ?>

                <?php foreach ($logs as $log): ?>

                    <tr>

                        <td><?= (int) $log['id'] ?></td>

                        <td>
                            <?= escapeHtml($log['event_type']) ?>
                        </td>

                        <td>
                            <?= escapeHtml($log['email'] ?? 'N/A') ?>
                        </td>

                        <td>
                            <?= escapeHtml($log['ip_address']) ?>
                        </td>

                        <td>
                            <?= escapeHtml($log['description']) ?>
                        </td>

                        <td>

                            <span class="severity <?= escapeHtml(
                                strtolower($log['severity'])
                            ) ?>">

                                <?= escapeHtml($log['severity']) ?>

                            </span>

                        </td>

                        <td>
                            <?= escapeHtml($log['created_at']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>

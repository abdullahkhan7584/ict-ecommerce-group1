
<?php

// TorqueX failed login protection

function isLoginBlocked(PDO $pdo, string $email, string $ip): bool
{
    $statement = $pdo->prepare("
        SELECT COUNT(*)
        FROM login_attempts
        WHERE email = ?
        AND attempted_at >= NOW() - INTERVAL 15 MINUTE
    ");

    $statement->execute([$email]);

    $emailAttempts = (int) $statement->fetchColumn();

    $statement = $pdo->prepare("
        SELECT COUNT(*)
        FROM login_attempts
        WHERE ip_address = ?
        AND attempted_at >= NOW() - INTERVAL 15 MINUTE
    ");

    $statement->execute([$ip]);

    $ipAttempts = (int) $statement->fetchColumn();

    return $emailAttempts >= 5 || $ipAttempts >= 20;
}

// Record an unsuccessful login

function recordFailedLogin(PDO $pdo, string $email, string $ip): void
{
    $statement = $pdo->prepare("
        INSERT INTO login_attempts
        (email, ip_address)
        VALUES (?, ?)
    ");

    $statement->execute([$email, $ip]);
}

// Clear account failures after successful login

function clearFailedLogins(PDO $pdo, string $email): void
{
    $statement = $pdo->prepare("
        DELETE FROM login_attempts
        WHERE email = ?
    ");

    $statement->execute([$email]);
}

// Remove expired login attempts

function cleanupLoginAttempts(PDO $pdo): void
{
    $pdo->exec("
        DELETE FROM login_attempts
        WHERE attempted_at < NOW() - INTERVAL 1 DAY
    ");
}

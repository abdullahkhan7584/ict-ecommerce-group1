
<?php

// TorqueX Security Audit Logger

function logSecurityEvent(
    PDO $pdo,
    string $eventType,
    string $description,
    string $severity = 'Info',
    ?int $userId = null,
    ?string $email = null
): void {

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    if (!in_array(
        $severity,
        ['Info', 'Warning', 'Critical'],
        true
    )) {
        $severity = 'Info';
    }

    try {

        $statement = $pdo->prepare("
            INSERT INTO security_logs
            (
                user_id,
                event_type,
                email,
                ip_address,
                description,
                severity
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $statement->execute([
            $userId,
            $eventType,
            $email,
            $ip,
            $description,
            $severity
        ]);

    } catch (PDOException $e) {

        error_log(
            'TorqueX security logging failed: '
            . $e->getMessage()
        );

    }
}

<?php

/**
 * Database
 * Thin PDO singleton wrapper. This is the connector that talks to
 * the MySQL database created/managed through phpMyAdmin.
 */
class Database
{
    private static ?PDO $instance = null;

    public static function connect(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $cfg = require __DIR__ . '/../../config/database.php';

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $cfg['host'],
            $cfg['port'],
            $cfg['dbname'],
            $cfg['charset']
        );

        try {
            self::$instance = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // Fail loudly but without leaking credentials.
            die(
                '<div style="font-family:sans-serif;max-width:640px;margin:60px auto;padding:24px;' .
                'border:1px solid #f3c1c1;background:#fff5f5;border-radius:8px;color:#7a1f1f;">' .
                '<h2 style="margin-top:0;">Database connection failed</h2>' .
                '<p>Could not connect to <code>' . htmlspecialchars($cfg['dbname']) . '</code> on ' .
                htmlspecialchars($cfg['host']) . ':' . htmlspecialchars((string)$cfg['port']) . '.</p>' .
                '<p>Checklist:</p><ul>' .
                '<li>Is MySQL running in XAMPP Control Panel?</li>' .
                '<li>Have you imported <code>schema.sql</code> in phpMyAdmin?</li>' .
                '<li>Do the credentials in <code>config/database.php</code> match your MySQL user?</li>' .
                '</ul></div>'
            );
        }

        return self::$instance;
    }
}

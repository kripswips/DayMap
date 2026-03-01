<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'daymap');
define('DB_USER', 'root');
define('DB_PASS', '');

function db(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        try { $pdo->query('SELECT 1'); }
        catch (PDOException $e) { $pdo = null; }
    }

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            DB_HOST,
            '3306',
            DB_NAME
        );        
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('<h3 style="font-family:sans-serif;color:#c00">Database error: '
                . htmlspecialchars($e->getMessage())
                . '</h3><p style="font-family:sans-serif">Make sure MySQL is running in XAMPP.</p>');
        }
    }

    return $pdo;
}
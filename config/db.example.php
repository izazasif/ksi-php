<?php
/**
 * Database connection (PDO / MySQL).
 *
 * LOCAL / MANUAL DEPLOY: copy this file to db.php and fill in the real
 * values from your cPanel "MySQL Databases" page.
 *
 * CI/CD DEPLOY: the GitHub Actions workflow (.github/workflows/deploy.yml)
 * generates config/db.php automatically from repository secrets on every
 * push — you never need to touch db.php by hand for that path, and it is
 * intentionally git-ignored so real credentials never enter version control.
 */

define('DB_HOST', '__DB_HOST__');
define('DB_NAME', '__DB_NAME__');
define('DB_USER', '__DB_USER__');
define('DB_PASS', '__DB_PASS__');

function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    return $pdo;
}

<?php
declare(strict_types=1);

$host = getenv('SIMS_DB_HOST') ?: '127.0.0.1';
$port = getenv('SIMS_DB_PORT') ?: '3306';
$database = getenv('SIMS_DB_NAME') ?: 'sims';
$username = getenv('SIMS_DB_USER') ?: 'root';
$password = getenv('SIMS_DB_PASSWORD') ?: '';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $serverPdo = new PDO(
        "mysql:host={$host};port={$port};charset=utf8mb4",
        $username,
        $password,
        $options
    );

    $serverPdo->exec(
        "CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
    );

    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        $options
    );

    $usersTable = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($usersTable && $usersTable->fetchColumn() === false) {
        $sql = file_get_contents(__DIR__ . '/../database.sql');
        if ($sql === false) {
            throw new RuntimeException('Unable to read database.sql.');
        }

        foreach (preg_split('/;\s*(?:\R|$)/', $sql) as $statement) {
            $statement = trim($statement);
            if ($statement !== '') {
                $pdo->exec($statement);
            }
        }
    }
} catch (PDOException | RuntimeException $exception) {
    http_response_code(500);
    die('Database setup failed. Start MySQL/MariaDB and verify the database credentials.');
}

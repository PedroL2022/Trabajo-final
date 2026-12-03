<?php
declare(strict_types=1);

final class Database
{
    public static function getConnection(): PDO
    {
        $local = __DIR__ . '/database.local.php';
        $settings = is_file($local) ? require $local : [];
        $host = $settings['host'] ?? (getenv('DB_HOST') ?: '127.0.0.1');
        $port = (int)($settings['port'] ?? (getenv('DB_PORT') ?: 3306));
        $name = $settings['database'] ?? (getenv('DB_NAME') ?: 'dblibreria');
        $user = $settings['username'] ?? (getenv('DB_USER') ?: 'root');
        $pass = $settings['password'] ?? (getenv('DB_PASS') ?: '');

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
        return new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}

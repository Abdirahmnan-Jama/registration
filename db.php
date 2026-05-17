<?php
// Database Configuration
$is_vercel = getenv('VERCEL') || getenv('DB_HOST');

if ($is_vercel) {
    // Remote Database (Vercel / Production)
    $host = getenv('DB_HOST');
    $db   = getenv('DB_NAME');
    $user = getenv('DB_USER');
    $pass = getenv('DB_PASS');
    $port = getenv('DB_PORT') ?: '3306';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;port=$port;charset=$charset";
} else {
    // Local Database (SQLite)
    $db_file = __DIR__ . '/database.sqlite';
    $dsn = "sqlite:" . $db_file;
}

try {
    $pdo = new PDO($dsn, $user ?? null, $pass ?? null);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Schema maintenance for local SQLite only
    if (!$is_vercel && strpos($dsn, 'sqlite:') === 0) {
        $tableExists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='students'")->fetchColumn();
        if ($tableExists) {
            $columns = $pdo->query("PRAGMA table_info(students)")->fetchAll(PDO::FETCH_COLUMN, 1);
            if (!in_array('username', $columns)) {
                $pdo->exec("ALTER TABLE students ADD COLUMN username TEXT DEFAULT NULL");
            }
            if (!in_array('password', $columns)) {
                $pdo->exec("ALTER TABLE students ADD COLUMN password TEXT DEFAULT NULL");
            }
        }
    }
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

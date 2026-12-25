
<?php

$config = require __DIR__ . '/../config/config.php';

$db = $config['db'];

$dsn = "mysql:host={$db['host']};dbname={$db['name']};charset={$db['charset']}";

try {
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("Database connection error: " . $e->getMessage() . PHP_EOL);
}

$pdo->exec("
    CREATE TABLE IF NOT EXISTS migrations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        migration VARCHAR(255) NOT NULL UNIQUE,
        executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

$migrationsPath = __DIR__ . '/migrations';

if (!is_dir($migrationsPath)) {
    die("Migrations directory not found." . PHP_EOL);
}

$files = glob($migrationsPath . '/*.sql');

sort($files);

foreach ($files as $file) {

    $filename = basename($file);


    $check = $pdo->prepare("
        SELECT id
        FROM migrations
        WHERE migration = :migration
    ");

    $check->execute([
        'migration' => $filename
    ]);

    if ($check->fetch()) {
        echo "[SKIP] {$filename}" . PHP_EOL;
        continue;
    }


    $sql = file_get_contents($file);

    if ($sql === false || trim($sql) === '') {
        echo "[ERROR] Empty migration: {$filename}" . PHP_EOL;
        continue;
    }

    try {

        $pdo->exec($sql);

        $insert = $pdo->prepare("
            INSERT INTO migrations (migration)
            VALUES (:migration)
        ");

        $insert->execute([
            'migration' => $filename
        ]);

        echo "[OK] {$filename}" . PHP_EOL;

    } catch (PDOException $e) {

        echo "[ERROR] {$filename}" . PHP_EOL;
        echo $e->getMessage() . PHP_EOL;

        exit(1);
    }
}

echo "Migrations completed." . PHP_EOL;

<?php

require __DIR__ . '/../config/app.php';
require __DIR__ . '/../config/database.php';

$conn->exec(
    "CREATE TABLE IF NOT EXISTS migrations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        migration VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
);

$migrationPath = __DIR__ . '/../migrations';

$files = scandir($migrationPath);

foreach ($files as $file) {

    if ($file === '.' || $file === '..' || pathinfo($file, PATHINFO_EXTENSION) !== 'php') {
        continue;
    }

    // Check migration history
    $stmt = $conn->prepare(
        "SELECT COUNT(*)
        FROM migrations
        WHERE migration = ?"
    );

    $stmt->execute([$file]);

    $exists = $stmt->fetchColumn();

    if ($exists) {

        echo "Skipped: $file (already migrated)". PHP_EOL;

        continue;
    }

    // Execute migration
    $sql = require $migrationPath . '/' . $file;

    $conn->exec($sql);

    // Save migration record
    $insert = $conn->prepare(
        "INSERT INTO migrations (migration)
        VALUES (?)"
    );

    $insert->execute([$file]);

    echo "Migrated: $file ". PHP_EOL;
}
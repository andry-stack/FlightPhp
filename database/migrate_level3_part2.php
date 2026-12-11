<?php

function migrateLevel3Part2(PDO $pdo): void
{
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON');

    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table'")->fetchAll(PDO::FETCH_COLUMN);
    foreach (['users', 'articles'] as $requiredTable) {
        if (!in_array($requiredTable, $tables, true)) {
            throw new RuntimeException("La table SQLite requise est absente : {$requiredTable}.");
        }
    }

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS schema_migrations (
            version TEXT PRIMARY KEY,
            applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )'
    );

    $version = 'level3_part2_preferences_stock_threshold';
    $check = $pdo->prepare('SELECT 1 FROM schema_migrations WHERE version = ?');
    $check->execute([$version]);
    if ($check->fetchColumn() !== false) {
        return;
    }

    $columns = $pdo->query('PRAGMA table_info(articles)')->fetchAll(PDO::FETCH_ASSOC);
    $columnNames = array_column($columns, 'name');
    if (!in_array('stock_min', $columnNames, true)) {
        throw new RuntimeException('La colonne articles.stock_min est absente.');
    }

    $pdo->beginTransaction();
    try {
        if (!in_array('stock_threshold', $columnNames, true)) {
            $pdo->exec(
                'ALTER TABLE articles ADD COLUMN stock_threshold INTEGER NOT NULL DEFAULT 5
                 CHECK (stock_threshold >= 0)'
            );
            $pdo->exec('UPDATE articles SET stock_threshold = stock_min');
        } else {
            $pdo->exec(
                'UPDATE articles SET stock_threshold = stock_min
                 WHERE stock_threshold = 5 AND stock_min != 5'
            );
        }

        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS user_preferences (
                user_id INTEGER PRIMARY KEY,
                locale TEXT NOT NULL DEFAULT 'fr' CHECK (locale IN ('fr', 'mg')),
                notifications_enabled INTEGER NOT NULL DEFAULT 1 CHECK (notifications_enabled IN (0, 1)),
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )"
        );

        $record = $pdo->prepare('INSERT INTO schema_migrations (version) VALUES (?)');
        $record->execute([$version]);
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $databaseFile = $argv[1] ?? dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database.sqlite';
    if (!is_file($databaseFile)) {
        fwrite(STDERR, "Base SQLite introuvable : {$databaseFile}\n");
        exit(1);
    }

    try {
        migrateLevel3Part2(new PDO('sqlite:' . $databaseFile));
        fwrite(STDOUT, "Migration terminée : préférences et seuils de stock disponibles.\n");
    } catch (Throwable $exception) {
        fwrite(STDERR, "Échec de la migration : " . $exception->getMessage() . "\n");
        exit(1);
    }
}

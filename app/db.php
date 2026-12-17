<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $c = $GLOBALS['cfg']['db'];
    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    if ($c['driver'] === 'mysql') {
        $dsn = "mysql:host={$c['host']};dbname={$c['name']};charset={$c['charset']}";
        $pdo = new PDO($dsn, $c['user'], $c['pass'], $opts);
    } else {
        $dir = dirname($c['sqlite_path']);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $pdo = new PDO('sqlite:' . $c['sqlite_path'], null, null, $opts);
        $pdo->exec('PRAGMA journal_mode=WAL; PRAGMA busy_timeout=5000; PRAGMA foreign_keys=ON;');
    }
    $flag = ROOT . '/storage/installed.flag';
    if (!is_file($flag)) {
        migrate($pdo, $c['driver'] === 'mysql');
        @mkdir(dirname($flag), 0775, true);
        file_put_contents($flag, date('c'));
    }
    return $pdo;
}

function migrate(PDO $pdo, bool $mysql): void
{
    $pk  = $mysql ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $eng = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
            id $pk,
            email VARCHAR(190) NOT NULL UNIQUE,
            name VARCHAR(120) NOT NULL DEFAULT '',
            password_hash VARCHAR(255) NOT NULL,
            api_key VARCHAR(64) NOT NULL UNIQUE,
            role VARCHAR(20) NOT NULL DEFAULT 'user',
            is_banned TINYINT NOT NULL DEFAULT 0,
            created_at VARCHAR(19) NOT NULL,
            last_login VARCHAR(19) NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS links (
            id $pk,
            user_id INT NULL,
            code VARCHAR(64) NOT NULL UNIQUE,
            target_url TEXT NOT NULL,
            title VARCHAR(200) NOT NULL DEFAULT '',
            password_hash VARCHAR(255) NULL,
            expires_at VARCHAR(19) NULL,
            max_clicks INT NULL,
            ios_url TEXT NULL,
            android_url TEXT NULL,
            is_active TINYINT NOT NULL DEFAULT 1,
            clicks INT NOT NULL DEFAULT 0,
            created_at VARCHAR(19) NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS clicks (
            id $pk,
            link_id INT NOT NULL,
            created_at VARCHAR(19) NOT NULL,
            ip_hash VARCHAR(64) NOT NULL DEFAULT '',
            country VARCHAR(2) NOT NULL DEFAULT 'XX',
            device VARCHAR(20) NOT NULL DEFAULT 'desktop',
            os VARCHAR(30) NOT NULL DEFAULT 'Khác',
            browser VARCHAR(30) NOT NULL DEFAULT 'Khác',
            referrer VARCHAR(190) NOT NULL DEFAULT ''
        )$eng",
        "CREATE TABLE IF NOT EXISTS bios (
            id $pk,
            user_id INT NOT NULL,
            slug VARCHAR(64) NOT NULL UNIQUE,
            title VARCHAR(120) NOT NULL DEFAULT '',
            description VARCHAR(300) NOT NULL DEFAULT '',
            color VARCHAR(9) NOT NULL DEFAULT '#5b5bf0',
            items TEXT NOT NULL,
            views INT NOT NULL DEFAULT 0,
            created_at VARCHAR(19) NOT NULL,
            updated_at VARCHAR(19) NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS reports (
            id $pk,
            code VARCHAR(64) NOT NULL DEFAULT '',
            reason VARCHAR(40) NOT NULL DEFAULT '',
            detail TEXT NULL,
            email VARCHAR(190) NOT NULL DEFAULT '',
            status VARCHAR(20) NOT NULL DEFAULT 'open',
            created_at VARCHAR(19) NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS messages (
            id $pk,
            name VARCHAR(120) NOT NULL DEFAULT '',
            email VARCHAR(190) NOT NULL DEFAULT '',
            body TEXT NOT NULL,
            created_at VARCHAR(19) NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS blocked_domains (
            id $pk,
            domain VARCHAR(190) NOT NULL UNIQUE,
            created_at VARCHAR(19) NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS rate_log (
            id $pk,
            k VARCHAR(80) NOT NULL,
            created_at VARCHAR(19) NOT NULL
        )$eng",
    ];
    foreach ($tables as $sql) {
        $pdo->exec($sql);
    }

    $indexes = [
        'CREATE INDEX idx_links_user ON links (user_id)',
        'CREATE INDEX idx_clicks_link_time ON clicks (link_id, created_at)',
        'CREATE INDEX idx_rate_k ON rate_log (k, created_at)',
        'CREATE INDEX idx_bios_user ON bios (user_id)',
    ];
    foreach ($indexes as $sql) {
        try {
            $pdo->exec($sql);
        } catch (Throwable $e) {
            // chỉ số đã tồn tại
        }
    }
}

#!/usr/bin/env php
<?php
/**
 * Migration : ajoute la colonne google_id à la table users (SQLite).
 *
 * Usage CLI :
 *   php deploy/migrate-google-oauth.php
 *
 * Usage web (one-shot, puis supprimer le fichier) :
 *   /deploy/migrate-google-oauth.php?token=VOTRE_TOKEN
 *   (définir MIGRATE_TOKEN ci-dessous avant upload, ou passer ?token=...)
 */
declare(strict_types=1);

$isCli = PHP_SAPI === 'cli';
if (!$isCli) {
    header('Content-Type: text/plain; charset=utf-8');
    $token = (string)($_GET['token'] ?? '');
    $expected = getenv('MIGRATE_TOKEN') ?: 'CHANGE_ME_BEFORE_USE';
    if ($expected === 'CHANGE_ME_BEFORE_USE' || !hash_equals($expected, $token)) {
        http_response_code(403);
        echo "Forbidden. Set MIGRATE_TOKEN or edit the script, then call with ?token=...\n";
        exit;
    }
}

$root = dirname(__DIR__);
$config = require $root . '/config/config.php';
$dbPath = $config['db']['sqlite_path'] ?? ($root . '/storage/database.sqlite');
if (!is_file($dbPath)) {
    fwrite(STDERR, "DB introuvable: $dbPath\n");
    exit(1);
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$cols = $pdo->query("PRAGMA table_info(users)")->fetchAll(PDO::FETCH_COLUMN, 1);
if (in_array('google_id', $cols, true)) {
    echo "google_id existe déjà.\n";
    exit(0);
}
$pdo->exec("ALTER TABLE users ADD COLUMN google_id TEXT DEFAULT NULL");
$pdo->exec("CREATE UNIQUE INDEX IF NOT EXISTS idx_users_google_id ON users(google_id)");
echo "Migration OK: colonne google_id ajoutée.\n";

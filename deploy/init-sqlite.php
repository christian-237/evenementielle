#!/usr/bin/env php
<?php
/**
 * Crée (ou recrée) la base SQLite de la Plateforme Événementielle.
 *
 * Usage :
 *   php deploy/init-sqlite.php
 *   php deploy/init-sqlite.php --output=/chemin/vers/database.sqlite
 *   php deploy/init-sqlite.php --force          # écrase une base existante
 *
 * Par défaut : storage/database.sqlite
 *
 * Le fichier généré contient le schéma et le compte admin par défaut
 * (admin@admin.com / admin123) : changez son mot de passe après connexion.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Ce script doit être exécuté en ligne de commande.');
}

$root = dirname(__DIR__);
$schemaFile = $root . '/database.sqlite.sql';

$options = getopt('', ['output::', 'force', 'help']);

if (isset($options['help'])) {
    echo <<<TXT
Crée la base SQLite de la Plateforme Événementielle.

Options :
  --output=CHEMIN   Fichier à créer (défaut : storage/database.sqlite)
  --force           Écrase une base existante
  --help            Affiche cette aide

Exemple :
  php deploy/init-sqlite.php --output=/tmp/evenementielle.sqlite --force

TXT;
    exit(0);
}

$output = $options['output'] ?? ($root . '/storage/database.sqlite');
if (!is_string($output) || $output === '') {
    fwrite(STDERR, "Erreur : chemin de sortie invalide.\n");
    exit(1);
}

// Chemin relatif → relatif à la racine du projet
if ($output[0] !== '/' && !preg_match('#^[A-Za-z]:[\\\\/]#', $output)) {
    $output = $root . '/' . ltrim($output, '/');
}

$force = isset($options['force']);

if (!is_file($schemaFile)) {
    fwrite(STDERR, "Erreur : schéma introuvable : {$schemaFile}\n");
    exit(1);
}

if (file_exists($output) && !$force) {
    fwrite(STDERR, "Erreur : {$output} existe déjà.\nUtilisez --force pour le recréer.\n");
    exit(1);
}

$dir = dirname($output);
if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
    fwrite(STDERR, "Erreur : impossible de créer le dossier {$dir}\n");
    exit(1);
}

// Nettoyer l'ancienne base et ses fichiers annexes (WAL / SHM)
foreach ([$output, $output . '-wal', $output . '-shm'] as $file) {
    if (is_file($file)) {
        @unlink($file);
    }
}

try {
    $pdo = new PDO('sqlite:' . $output, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Le schéma active/désactive lui-même les clés étrangères.
    $pdo->exec('PRAGMA busy_timeout = 5000');

    $sql = file_get_contents($schemaFile);
    if ($sql === false) {
        throw new RuntimeException('Lecture du schéma impossible.');
    }

    // Retirer les commentaires de ligne pour découper proprement les instructions.
    $lines = preg_split('/\r?\n/', $sql) ?: [];
    $cleanLines = [];
    foreach ($lines as $line) {
        if (preg_match('/^\s*--/', $line)) {
            continue;
        }
        $cleanLines[] = $line;
    }
    $cleanSql = implode("\n", $cleanLines);

    $statements = preg_split('/;\s*(?:\r?\n|$)/', $cleanSql) ?: [];
    $executed = 0;
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if ($statement === '') {
            continue;
        }
        $pdo->exec($statement);
        $executed++;
    }

    @chmod($output, 0664);
    // Le dossier doit rester inscriptible par PHP (fichiers WAL/SHM).
    @chmod($dir, 0775);

    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name")
        ->fetchAll(PDO::FETCH_COLUMN);
    $admin = $pdo->query("SELECT COUNT(*) FROM users WHERE email = 'admin@admin.com'")->fetchColumn();

    echo "✓ Base SQLite créée : {$output}\n";
    echo '  Instructions exécutées : ' . $executed . "\n";
    echo '  Tables : ' . implode(', ', $tables) . "\n";
    echo '  Compte admin : ' . ((int)$admin > 0 ? 'admin@admin.com / admin123 (à changer)' : 'absent') . "\n";
    echo "\n";
    echo "Rappels :\n";
    echo "  1. Ne jamais placer ce fichier dans le dossier public.\n";
    echo "  2. Le dossier storage/ doit être inscriptible par PHP (775).\n";
    echo "  3. Sauvegardez le fichier .sqlite ET son dossier storage/.\n";
} catch (Throwable $e) {
    fwrite(STDERR, 'Erreur : ' . $e->getMessage() . "\n");
    if (file_exists($output)) {
        @unlink($output);
    }
    exit(1);
}

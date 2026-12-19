<?php
namespace App\Config;

use PDO;
use PDOException;
use RuntimeException;

// Charge la configuration (config.php + surcharges de config.local.php)
$config = require __DIR__ . '/config.php';
$dbConfig = $config['db'];

// Constantes conservées pour compatibilité
if (!defined('DB_DRIVER')) {
    define('DB_DRIVER', strtolower((string)($dbConfig['driver'] ?? 'mysql')));
    define('DB_HOST', $dbConfig['host'] ?? 'localhost');
    define('DB_NAME', $dbConfig['name'] ?? '');
    define('DB_USER', $dbConfig['user'] ?? '');
    define('DB_PASS', $dbConfig['pass'] ?? '');
    define('DB_CHARSET', $dbConfig['charset'] ?? 'utf8mb4');
    define('DB_SQLITE_PATH', $dbConfig['sqlite_path'] ?? '');
}

class Database {
    private static $instance = null;
    private $pdo;

    private $driver;
    private $host;
    private $db;
    private $user;
    private $pass;
    private $charset;
    private $sqlitePath;

    private function __construct() {
        $this->driver     = DB_DRIVER;
        $this->host       = DB_HOST;
        $this->db         = DB_NAME;
        $this->user       = DB_USER;
        $this->pass       = DB_PASS;
        $this->charset    = DB_CHARSET;
        $this->sqlitePath = DB_SQLITE_PATH;

        if ($this->driver === 'sqlite') {
            $this->connectSqlite();
            return;
        }

        $this->connectMysql();
    }

    /**
     * Connexion MySQL / MariaDB (comportement historique).
     */
    private function connectMysql(): void {
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            $this->connectionError($e);
        }
    }

    /**
     * Connexion SQLite (fichier local, aucune base MySQL requise).
     */
    private function connectSqlite(): void {
        $path = self::resolveSqlitePath($this->sqlitePath);

        if (!is_file($path)) {
            error_log('[DB] Base SQLite introuvable : ' . $path);
            if (defined('APP_DEBUG') && APP_DEBUG) {
                throw new RuntimeException(
                    'Base SQLite introuvable : ' . $path
                    . '. Lancez « php deploy/init-sqlite.php » ou envoyez le fichier database.sqlite dans storage/.'
                );
            }
            throw new RuntimeException(
                'Base de données introuvable. Vérifiez le fichier SQLite et les permissions du dossier storage/.'
            );
        }

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ];

        try {
            $this->pdo = new PDO('sqlite:' . $path, null, null, $options);

            // Intégrité référentielle + attente en cas de verrou concurrent.
            $this->pdo->exec('PRAGMA foreign_keys = ON');
            $this->pdo->exec('PRAGMA busy_timeout = 5000');

            // WAL améliore la concurrence lecture/écriture ; sans gravité si refusé.
            try {
                $this->pdo->exec('PRAGMA journal_mode = WAL');
                $this->pdo->exec('PRAGMA synchronous = NORMAL');
            } catch (PDOException $e) {
                error_log('[DB] PRAGMA SQLite ignoré : ' . $e->getMessage());
            }
        } catch (PDOException $e) {
            $this->connectionError($e);
        }
    }

    /**
     * Résout un chemin SQLite (relatif → racine du projet).
     */
    public static function resolveSqlitePath(?string $path): string {
        $path = trim((string)$path);

        if ($path === '') {
            $path = dirname(__DIR__) . '/storage/database.sqlite';
        }

        $isAbsolute = ($path[0] === '/' || preg_match('#^[A-Za-z]:[\\\\/]#', $path) === 1);
        if (!$isAbsolute) {
            $path = dirname(__DIR__) . '/' . ltrim($path, '/');
        }

        return $path;
    }

    private function connectionError(PDOException $e): void {
        // Ne jamais afficher les identifiants ni le message SQL brut en production
        error_log('[DB] ' . $e->getMessage());

        if (defined('APP_DEBUG') && APP_DEBUG) {
            throw new PDOException('Connexion à la base impossible : ' . $e->getMessage(), (int)$e->getCode());
        }

        throw new RuntimeException('Connexion à la base de données impossible. Vérifiez la configuration.');
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->pdo;
    }

    public function getDriver(): string {
        return $this->driver;
    }
}

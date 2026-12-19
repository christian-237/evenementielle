<?php
// Configuration de l'application (config.php + config.local.php)
$config = require __DIR__ . '/../config/config.php';
$GLOBALS['appConfig'] = $config;

// Fuseau horaire
date_default_timezone_set($config['app']['timezone'] ?? 'Europe/Paris');

// Détection automatique du sous-dossier (fonctionne en local et chez l'hébergeur)
// Une valeur peut être forcée via 'app.base_url' dans la configuration.
$configuredBase = $config['app']['base_url'] ?? null;
if ($configuredBase !== null && $configuredBase !== '') {
    $basePath = rtrim(str_replace('\\', '/', $configuredBase), '/');
} else {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    // Si l'entrée réelle est public/index.php (réécriture depuis la racine du site),
    // on retire le segment /public pour que les URLs restent propres.
    if (basename($basePath) === 'public') {
        $basePath = rtrim(dirname($basePath), '/');
    }
}
define('BASE_URL', ($basePath === '/' || $basePath === '.') ? '' : $basePath);

// Chemin absolu vers le dossier public (uploads, assets...)
define('PUBLIC_PATH', __DIR__);

// Mettre 'debug' => false en production pour masquer les erreurs PHP
define('APP_DEBUG', !empty($config['app']['debug']));

error_reporting(E_ALL);
if (APP_DEBUG) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    ini_set('log_errors', 1);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    ini_set('log_errors', 1);

    // Logs hors du dossier public, si le dossier est accessible en écriture
    $logDir = $config['app']['log_dir'] ?? dirname(__DIR__) . '/storage/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0775, true);
    }
    if (is_dir($logDir) && is_writable($logDir)) {
        ini_set('error_log', rtrim($logDir, '/') . '/php-error.log');
    }
}

// Session sécurisée (cookie HttpOnly + SameSite, Secure automatique en HTTPS)
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443)
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Autoloader simple pour charger dynamiquement les classes
spl_autoload_register(function ($class) {
    if ($class === 'App\\Config\\Database') {
        require __DIR__ . '/../config/Database.php';
        return;
    }
    
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

// Mettre en place des données de session par défaut si non existantes pour le CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Instancier le routeur
$router = new Router();

// Middlewares
$router->registerMiddleware('auth', function() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['flash_error'] = 'Veuillez vous connecter pour accéder à cette page.';
        header("Location: " . BASE_URL . "/auth/login");
        exit;
    }
});

$router->registerMiddleware('guest', function() {
    if (isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "/admin");
        exit;
    }
});

$router->registerMiddleware('csrf', function() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
            if ($isAjax) {
                http_response_code(403);
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Token CSRF invalide.']);
                exit;
            }
            $_SESSION['flash_error'] = 'Session expirée. Veuillez réessayer.';
            header("Location: " . ($_SERVER['HTTP_REFERER'] ?? (BASE_URL . "/")));
            exit;
        }
    }
});

// Routes Publiques de la plateforme
$router->add('GET', '/', 'HomeController', 'index');
$router->add('GET', '/auth/login', 'AuthController', 'loginForm', ['guest']);
$router->add('POST', '/auth/login', 'AuthController', 'login', ['guest', 'csrf']);
$router->add('GET', '/auth/register', 'AuthController', 'registerForm', ['guest']);
$router->add('POST', '/auth/register', 'AuthController', 'register', ['guest', 'csrf']);
$router->add('GET', '/auth/google', 'AuthController', 'googleRedirect', ['guest']);
$router->add('GET', '/auth/google/callback', 'AuthController', 'googleCallback', ['guest']);
$router->add('GET', '/auth/forgot-password', 'AuthController', 'forgotPasswordForm', ['guest']);
$router->add('POST', '/auth/forgot-password', 'AuthController', 'forgotPassword', ['guest', 'csrf']);
$router->add('GET', '/auth/reset-password/{token}', 'AuthController', 'resetPasswordForm', ['guest']);
$router->add('POST', '/auth/reset-password/{token}', 'AuthController', 'resetPassword', ['guest', 'csrf']);
$router->add('GET', '/auth/logout', 'AuthController', 'logout');

// Routes Publiques des Événements
$router->add('GET', '/e/{url}', 'EventPublicController', 'index');
$router->add('GET', '/e/{url}/infos', 'EventPublicController', 'infos');
$router->add('GET', '/e/{url}/programme', 'EventPublicController', 'programme');
$router->add('GET', '/e/{url}/galerie', 'EventPublicController', 'gallery');
$router->add('GET', '/e/{url}/livre-or', 'GuestbookController', 'publicIndex');
$router->add('POST', '/e/{url}/livre-or', 'GuestbookController', 'publicStore', ['csrf']);
$router->add('GET', '/invitation/{code}', 'RsvpController', 'invitation');
$router->add('POST', '/rsvp/submit', 'RsvpController', 'submit', ['csrf']);
$router->add('POST', '/rsvp/process', 'RsvpController', 'processForm', ['csrf']);

// Routes d'Administration
$router->add('GET', '/admin', 'Admin\\DashboardController', 'index', ['auth']);
$router->add('GET', '/admin/profile', 'Admin\\ProfileController', 'index', ['auth']);
$router->add('POST', '/admin/profile/update', 'Admin\\ProfileController', 'update', ['auth', 'csrf']);

// Admin - Événements
$router->add('GET', '/admin/events', 'Admin\\EventController', 'index', ['auth']);
$router->add('GET', '/admin/events/create', 'Admin\\EventController', 'create', ['auth']);
$router->add('POST', '/admin/events/store', 'Admin\\EventController', 'store', ['auth', 'csrf']);
$router->add('GET', '/admin/events/{id}/edit', 'Admin\\EventController', 'edit', ['auth']);
$router->add('POST', '/admin/events/{id}/update', 'Admin\\EventController', 'update', ['auth', 'csrf']);
$router->add('POST', '/admin/events/{id}/delete', 'Admin\\EventController', 'delete', ['auth', 'csrf']);

// Admin - Invités
$router->add('GET', '/admin/events/{id}/guests', 'Admin\\GuestController', 'index', ['auth']);
$router->add('POST', '/admin/events/{id}/guests/store', 'Admin\\GuestController', 'store', ['auth', 'csrf']);
$router->add('POST', '/admin/guests/{id}/update', 'Admin\\GuestController', 'update', ['auth', 'csrf']);
$router->add('POST', '/admin/guests/{id}/delete', 'Admin\\GuestController', 'delete', ['auth', 'csrf']);
$router->add('GET', '/admin/events/{id}/guests/import', 'Admin\\GuestController', 'importForm', ['auth']);
$router->add('POST', '/admin/events/{id}/guests/import', 'Admin\\GuestController', 'importProcess', ['auth', 'csrf']);
$router->add('GET', '/admin/events/{id}/guests/export', 'Admin\\GuestController', 'export', ['auth']);

// Admin - Livre d'or
$router->add('GET', '/admin/events/{id}/guestbook', 'Admin\\GuestbookController', 'index', ['auth']);
$router->add('POST', '/admin/guestbook/{id}/toggle', 'Admin\\GuestbookController', 'toggle', ['auth', 'csrf']);
$router->add('POST', '/admin/guestbook/{id}/delete', 'Admin\\GuestbookController', 'delete', ['auth', 'csrf']);

// Admin - RSVP
$router->add('GET', '/admin/events/{id}/rsvp', 'Admin\\RsvpController', 'index', ['auth']);
$router->add('POST', '/admin/rsvp/{id}/update', 'Admin\\RsvpController', 'update', ['auth', 'csrf']);

// Admin - Programme (Activités)
$router->add('GET', '/admin/events/{id}/activities', 'Admin\\ActivityController', 'index', ['auth']);
$router->add('POST', '/admin/activities/store', 'Admin\\ActivityController', 'store', ['auth', 'csrf']);
$router->add('POST', '/admin/activities/{id}/update', 'Admin\\ActivityController', 'update', ['auth', 'csrf']);
$router->add('POST', '/admin/activities/{id}/delete', 'Admin\\ActivityController', 'delete', ['auth', 'csrf']);

// Admin - Check-in Jour J
$router->add('GET', '/admin/events/{id}/checkin', 'Admin\\CheckinController', 'index', ['auth']);
$router->add('POST', '/admin/checkin/{id}/toggle', 'Admin\\CheckinController', 'toggle', ['auth', 'csrf']);
$router->add('GET', '/admin/events/{id}/checkin/search', 'Admin\\CheckinController', 'search', ['auth']);

// Admin - Galerie
$router->add('GET', '/admin/events/{id}/gallery', 'Admin\\GalleryController', 'index', ['auth']);
$router->add('POST', '/admin/gallery/store', 'Admin\\GalleryController', 'store', ['auth', 'csrf']);
$router->add('POST', '/admin/gallery/{id}/delete', 'Admin\\GalleryController', 'delete', ['auth', 'csrf']);
$router->add('POST', '/admin/gallery/{id}/update', 'Admin\\GalleryController', 'update', ['auth', 'csrf']);

// Dispatcher la requête
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$router->dispatch($method, $uri);

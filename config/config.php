<?php
/**
 * Configuration principale de l'application.
 *
 * Les valeurs ci-dessous sont des valeurs par défaut "sûres" (production).
 * En local, créez un fichier config.local.php pour surcharger ces valeurs
 * sans les committer ni les envoyer en production.
 *
 * Sur LWS : deux possibilités dans config.local.php
 *   - SQLite (recommandé, aucune base MySQL requise) : driver = 'sqlite'
 *     et sqlite_path vers storage/database.sqlite ;
 *   - MySQL : renseignez les identifiants fournis par le panneau.
 * Voir config.local.example.php.
 */

$config = [
    'app' => [
        // false en production : aucune erreur PHP affichée au visiteur
        'debug'    => false,
        // URL de base si la détection automatique ne convient pas (ex: '/evenementielle')
        // null = détection automatique (racine du domaine ou sous-dossier)
        'base_url' => null,
        // URL absolue du site, utilisée dans les emails (ex: 'https://www.mon-domaine.fr')
        'url'      => null,
        'timezone' => 'Europe/Paris',
        // Dossier des logs PHP (hors dossier public)
        'log_dir'  => dirname(__DIR__) . '/storage/logs',
    ],

    'db' => [
        // 'sqlite' (par défaut) : fichier local, aucune base MySQL requise.
        // 'mysql' (historique) : renseigner host/name/user/pass ci-dessous.
        'driver'      => 'sqlite',
        // Utilisé uniquement avec driver = 'sqlite'
        'sqlite_path' => dirname(__DIR__) . '/storage/database.sqlite',
        'host'        => 'localhost',
        'name'        => 'evenementielle',
        'user'        => '',
        'pass'        => '',
        'charset'     => 'utf8mb4',
    ],

    'mail' => [
        // Passer à true quand une adresse d'envoi valide est configurée ci-dessous.
        // Si false en production, le lien de réinitialisation n'est jamais affiché.
        'enabled'   => false,
        'from'      => '',
        'from_name' => 'Plateforme Événementielle',
    ],

    'google' => [
        // Activer la connexion Google : créer un OAuth Client ID (type "Application Web")
        // dans Google Cloud Console, puis renseigner ces valeurs dans config.local.php.
        // URI de redirection autorisée : https://VOTRE-DOMAINE/auth/google/callback
        'enabled'       => false,
        'client_id'     => '',
        'client_secret' => '',
        // Laisser null pour utiliser automatiquement BASE_URL/auth/google/callback
        'redirect_uri'  => null,
    ],
];

// Surcharges locales / production (fichier non versionné, à créer sur le serveur)
if (is_file(__DIR__ . '/config.local.php')) {
    $local = require __DIR__ . '/config.local.php';
    if (is_array($local)) {
        $config = array_replace_recursive($config, $local);
    }
}

return $config;

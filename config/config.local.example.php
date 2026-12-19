<?php
/**
 * Exemple de configuration de production (LWS ou autre).
 *
 * 1. Copiez ce fichier en config.local.php sur le serveur.
 * 2. Choisissez le pilote de base de données (SQLite ou MySQL).
 * 3. Ne laissez jamais ce fichier accessible depuis le web
 *    (il est hors de public/, et bloqué par les .htaccess fournis).
 */

return [
    'app' => [
        // Toujours false en production
        'debug'    => false,
        // Laissez null si le site est à la racine du domaine.
        // Mettez '/mon-sous-dossier' si le site est dans un sous-dossier.
        'base_url' => null,
        // Adresse publique complète du site (pour les liens dans les emails)
        'url'      => 'https://www.mon-domaine.fr',
        'timezone' => 'Europe/Paris',
    ],

    'db' => [
        // ---------------------------------------------------------------
        // Option recommandée chez LWS : SQLite (aucune base MySQL requise)
        // ---------------------------------------------------------------
        'driver'      => 'sqlite',
        // Fichier créé par « php deploy/init-sqlite.php » puis envoyé sur le serveur.
        // Il doit rester hors de public/ et être inscriptible par PHP.
        'sqlite_path' => dirname(__DIR__) . '/storage/database.sqlite',

        // ---------------------------------------------------------------
        // Option MySQL (si une base est disponible dans le panneau LWS)
        // ---------------------------------------------------------------
        // 'driver' => 'mysql',
        // 'host'   => 'localhost',                  // hôte indiqué par LWS
        // 'name'   => 'prefixe_evenementielle',     // nom de la base
        // 'user'   => 'prefixe_utilisateur',        // utilisateur MySQL
        // 'pass'   => 'MOT_DE_PASSE_MYSQL',
        // 'charset' => 'utf8mb4',
    ],

    'mail' => [
        // Nécessite une boîte email créée chez LWS (ou un serveur SMTP compatible mail()).
        // Laissez false si l'envoi d'emails n'est pas encore configuré.
        'enabled'   => false,
        'from'      => 'no-reply@mon-domaine.fr',
        'from_name' => 'Plateforme Événementielle',
    ],

    'google' => [
        // Connexion avec Google (OAuth 2.0).
        // 1. Google Cloud Console > APIs & Services > Credentials > Create OAuth client ID (Web application)
        // 2. Authorized redirect URI : https://www.mon-domaine.fr/auth/google/callback
        // 3. Copier le Client ID et le Client Secret ici.
        'enabled'       => false,
        'client_id'     => 'VOTRE_CLIENT_ID.apps.googleusercontent.com',
        'client_secret' => 'VOTRE_CLIENT_SECRET',
        'redirect_uri'  => null, // null = déduit automatiquement
    ],
];

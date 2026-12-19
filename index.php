<?php
/**
 * Point d'entrée racine du site.
 *
 * Sur LWS (et certains hébergeurs mutualisés), la racine du sous-domaine
 * pointe sur le dossier du projet, pas directement sur /public. Ce fichier
 * délègue alors au front controller de public/ sans exposer le reste du code.
 *
 * Les URLs propres (/auth/login, /admin, /e/mon-evenement...) sont gérées par
 * la règle Apache de .htaccess (FallbackResource / rewrite vers ce fichier).
 */
require __DIR__ . '/public/index.php';

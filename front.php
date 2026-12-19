<?php
/**
 * Point d'entrée de secours pour les hébergements mutualisés qui réservent
 * le chemin /index.php (cas constaté chez LWS : « Primary script unknown »).
 *
 * La règle .htaccess (FallbackResource /front.php) envoie ici toutes les URLs
 * propres ; ce fichier délègue au front controller de public/.
 */
require __DIR__ . '/public/index.php';

<?php
namespace App\Core;

class Helpers {
    /**
     * Générer un code d'invitation unique
     */
    public static function generateInvitationCode($length = 6) {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $code;
    }

    /**
     * Générer un slug à partir d'un texte
     */
    public static function slugify($text) {
        if (class_exists('Transliterator')) {
            $text = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);
        } else {
            $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
            if ($converted !== false) {
                $text = $converted;
            }
            $text = strtolower($text);
        }
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        $text = trim($text, '-');
        return $text !== '' ? $text : 'evenement-' . time();
    }

    /**
     * Formater une date en français
     */
    public static function formatDate($date, $format = 'long') {
        if (!$date) return '';
        $timestamp = strtotime($date);
        $jours = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $mois = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

        switch ($format) {
            case 'long':
                return $jours[date('w', $timestamp)] . ' ' . date('d', $timestamp) . ' ' . $mois[(int)date('m', $timestamp)] . ' ' . date('Y', $timestamp);
            case 'short':
                return date('d', $timestamp) . ' ' . $mois[(int)date('m', $timestamp)] . ' ' . date('Y', $timestamp);
            case 'time':
                return date('H:i', $timestamp);
            case 'datetime':
                return date('d', $timestamp) . ' ' . $mois[(int)date('m', $timestamp)] . ' ' . date('Y', $timestamp) . ' à ' . date('H:i', $timestamp);
            default:
                return date($format, $timestamp);
        }
    }

    /**
     * Temps relatif en français
     */
    public static function timeAgo($date) {
        $diff = time() - strtotime($date);
        if ($diff < 60) return 'À l\'instant';
        if ($diff < 3600) return floor($diff / 60) . ' min';
        if ($diff < 86400) return floor($diff / 3600) . 'h';
        if ($diff < 604800) return floor($diff / 86400) . 'j';
        return self::formatDate($date, 'short');
    }

    /**
     * Calculer le compte à rebours
     */
    public static function countdown($targetDate) {
        $now = time();
        $target = strtotime($targetDate);
        $diff = $target - $now;

        if ($diff <= 0) return ['expired' => true, 'days' => 0, 'hours' => 0, 'minutes' => 0, 'seconds' => 0];

        return [
            'expired'  => false,
            'days'     => floor($diff / 86400),
            'hours'    => floor(($diff % 86400) / 3600),
            'minutes'  => floor(($diff % 3600) / 60),
            'seconds'  => $diff % 60,
            'total_seconds' => $diff
        ];
    }

    /**
     * Générer un token CSRF
     */
    public static function csrfToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Champ caché CSRF
     */
    public static function csrfField() {
        return '<input type="hidden" name="_csrf_token" value="' . self::csrfToken() . '">';
    }

    /**
     * Tronquer un texte
     */
    public static function truncate($text, $length = 100) {
        if (mb_strlen($text) <= $length) return $text;
        return mb_substr($text, 0, $length) . '...';
    }

    /**
     * URL de l'asset
     */
    public static function asset($path) {
        return BASE_URL . '/assets/' . ltrim($path, '/');
    }

    /**
     * URL complète
     */
    public static function url($path = '') {
        return BASE_URL . '/' . ltrim($path, '/');
    }

    /**
     * URL de l'upload
     */
    public static function upload($path) {
        if (empty($path)) return '';
        // Le chemin en BD contient déjà 'uploads/...' (ex: uploads/events/fichier.jpg)
        // On construit simplement BASE_URL + '/' + chemin
        return BASE_URL . '/' . ltrim($path, '/');
    }

    /**
     * Afficher les messages flash
     */
    public static function flashMessages() {
        $html = '';
        $types = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
        foreach ($types as $key => $class) {
            if (isset($_SESSION['flash_' . $key])) {
                $msg = $_SESSION['flash_' . $key];
                $html .= '<div class="alert alert-' . $class . ' alert-dismissible fade show" role="alert">';
                $html .= '<i class="bi bi-' . ($key === 'success' ? 'check-circle' : ($key === 'error' ? 'exclamation-triangle' : 'info-circle')) . ' me-2"></i>';
                $html .= $msg;
                $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                $html .= '</div>';
                unset($_SESSION['flash_' . $key]);
            }
        }
        return $html;
    }

    /**
     * Formater la taille en octets
     */
    public static function formatBytes($bytes) {
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024) return number_format($bytes / 1024, 2) . ' KB';
        return $bytes . ' octets';
    }

    /**
     * Couleur du statut RSVP
     */
    public static function rsvpBadge($statut) {
        $badges = [
            'confirme'   => '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Confirmé</span>',
            'refuse'     => '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Refusé</span>',
            'en_attente' => '<span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>En attente</span>',
            'peut_etre'  => '<span class="badge bg-info"><i class="bi bi-question-circle me-1"></i>Peut-être</span>',
        ];
        return $badges[$statut] ?? '<span class="badge bg-secondary">Inconnu</span>';
    }

    /**
     * Couleur du statut événement
     */
    public static function eventBadge($statut) {
        $badges = [
            'brouillon' => '<span class="badge bg-secondary"><i class="bi bi-pencil me-1"></i>Brouillon</span>',
            'publie'    => '<span class="badge bg-success"><i class="bi bi-globe me-1"></i>Publié</span>',
            'archive'   => '<span class="badge bg-dark"><i class="bi bi-archive me-1"></i>Archivé</span>',
        ];
        return $badges[$statut] ?? '<span class="badge bg-secondary">Inconnu</span>';
    }

    /**
     * Lire une valeur de configuration (ex: Helpers::config('mail.enabled'))
     */
    public static function config($key = null, $default = null) {
        $config = $GLOBALS['appConfig'] ?? [];
        if ($key === null) {
            return $config;
        }
        foreach (explode('.', $key) as $segment) {
            if (!is_array($config) || !array_key_exists($segment, $config)) {
                return $default;
            }
            $config = $config[$segment];
        }
        return $config;
    }

    /**
     * URL absolue du site (pour les emails notamment)
     */
    public static function absoluteUrl($path = '') {
        $configured = self::config('app.url', null);
        if (!empty($configured)) {
            return rtrim($configured, '/') . '/' . ltrim($path, '/');
        }

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['SERVER_PORT'] ?? null) == 443)
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        return ($isHttps ? 'https://' : 'http://') . $host . self::url($path);
    }

    /**
     * Envoi d'un email en texte brut via mail().
     * Activer/mail configurer via 'mail.enabled', 'mail.from', 'mail.from_name'.
     */
    public static function sendMail($to, $subject, $body) {
        if (!self::config('mail.enabled', false)) {
            return false;
        }

        $from = (string)self::config('mail.from', '');
        if ($from === '' || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
            error_log('[MAIL] Adresse expéditeur invalide ou non configurée.');
            return false;
        }

        $fromName = (string)self::config('mail.from_name', 'Plateforme Événementielle');

        $headers = [
            'From'         => sprintf('%s <%s>', self::encodeMailHeader($fromName), $from),
            'Reply-To'     => $from,
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'X-Mailer'     => 'PHP/' . phpversion(),
        ];

        $headerLines = [];
        foreach ($headers as $name => $value) {
            $headerLines[] = $name . ': ' . $value;
        }

        $encodedSubject = self::encodeMailHeader($subject);
        $ok = @mail($to, $encodedSubject, $body, implode("\r\n", $headerLines), '-f' . $from);

        if (!$ok) {
            error_log('[MAIL] Échec de l’envoi à ' . $to);
        }

        return $ok;
    }

    private static function encodeMailHeader($text) {
        return '=?UTF-8?B?' . base64_encode($text) . '?=';
    }
}

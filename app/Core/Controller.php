<?php
namespace App\Core;

class Controller {
    /**
     * Charger une vue
     */
    protected function view($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            die("La vue '$view' n'existe pas.");
        }
    }

    /**
     * Réponse JSON
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Rediriger
     */
    protected function redirect($url) {
        header("Location: " . BASE_URL . $url);
        exit;
    }

    /**
     * Rediriger vers la page précédente (referer) ou un fallback
     */
    protected function redirectBack($fallback = '/') {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        if ($referer !== '' && strpos($referer, BASE_URL) !== false) {
            header("Location: " . $referer);
            exit;
        }
        $this->redirect($fallback);
    }

    /**
     * Vérifier si la requête est AJAX
     */
    protected function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Obtenir les données POST nettoyées
     */
    protected function input($key, $default = null) {
        $value = $_POST[$key] ?? $default;
        if (is_string($value)) {
            $value = trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
        }
        return $value;
    }

    /**
     * Obtenir les données GET nettoyées
     */
    protected function query($key, $default = null) {
        $value = $_GET[$key] ?? $default;
        if (is_string($value)) {
            $value = trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
        }
        return $value;
    }

    /**
     * Vérifier le token CSRF
     */
    protected function validateCsrf() {
        $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Token CSRF invalide'], 403);
            }
            $_SESSION['flash_error'] = 'Session expirée. Veuillez réessayer.';
            $this->redirect('/');
        }
    }

    /**
     * Vérifier l'authentification
     */
    protected function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Non authentifié'], 401);
            }
            $_SESSION['flash_error'] = 'Veuillez vous connecter.';
            $this->redirect('/auth/login');
        }
    }

    /**
     * Obtenir l'utilisateur connecté
     */
    protected function currentUser() {
        if (isset($_SESSION['user_id'])) {
            return (object)[
                'id'     => $_SESSION['user_id'],
                'nom'    => $_SESSION['user_nom'] ?? '',
                'prenom' => $_SESSION['user_prenom'] ?? '',
                'email'  => $_SESSION['user_email'] ?? '',
                'role'   => $_SESSION['user_role'] ?? '',
            ];
        }
        return null;
    }

    /**
     * Définir un message flash
     */
    protected function flash($type, $message) {
        $_SESSION['flash_' . $type] = $message;
    }

    /**
     * Upload de fichier avec compression
     */
    protected function uploadFile($inputName, $destination, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'], $maxSize = 10485760) {
        if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Aucun fichier ou erreur d\'upload.'];
        }

        $file = $_FILES[$inputName];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowedTypes)) {
            return ['success' => false, 'message' => 'Format non autorisé. Formats acceptés : ' . implode(', ', $allowedTypes)];
        }

        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'Fichier trop volumineux (max: ' . ($maxSize / 1048576) . 'MB)'];
        }

        $publicRoot = defined('PUBLIC_PATH') ? PUBLIC_PATH : __DIR__ . '/../../public';
        $uploadDir = $publicRoot . '/uploads/' . $destination . '/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = uniqid() . '_' . time() . '.' . $ext;
        $filepath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Compression d'image si c'est une image
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $this->compressImage($filepath, $filepath, 80);
            }
            return ['success' => true, 'filename' => $filename, 'path' => 'uploads/' . $destination . '/' . $filename];
        }

        return ['success' => false, 'message' => 'Erreur lors de l\'enregistrement du fichier.'];
    }

    /**
     * Compresser une image
     */
    private function compressImage($source, $destination, $quality = 80) {
        $info = getimagesize($source);
        if (!$info) return false;

        switch ($info['mime']) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($source);
                imagejpeg($image, $destination, $quality);
                break;
            case 'image/png':
                $image = imagecreatefrompng($source);
                imagepng($image, $destination, round(9 * (100 - $quality) / 100));
                break;
        }

        if (isset($image)) {
            imagedestroy($image);
        }
        return true;
    }
}

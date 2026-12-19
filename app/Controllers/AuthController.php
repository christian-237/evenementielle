<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserModel;
use App\Core\Helpers;

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function loginForm() {
        $this->view('auth/login', [
            'title' => 'Connexion - Plateforme Événementielle',
            'googleEnabled' => $this->googleEnabled(),
        ]);
    }

    public function login() {
        $this->validateCsrf();

        $email = $this->input('email');
        $password = $this->input('password');

        if (empty($email) || empty($password)) {
            $this->flash('error', 'Tous les champs sont obligatoires.');
            return $this->redirect('/auth/login');
        }

        $user = $this->userModel->verifyPassword($email, $password);

        if ($user) {
            return $this->completeLogin($user);
        }

        $this->flash('error', 'Email ou mot de passe incorrect.');
        return $this->redirect('/auth/login');
    }

    public function registerForm() {
        $this->view('auth/register', [
            'title' => 'Inscription - Plateforme Événementielle',
            'googleEnabled' => $this->googleEnabled(),
        ]);
    }

    public function register() {
        $this->validateCsrf();

        $nom = $this->input('nom');
        $prenom = $this->input('prenom');
        $email = $this->input('email');
        $telephone = $this->input('telephone');
        $password = $this->input('password');
        $passwordConfirm = $this->input('password_confirm');

        if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
            $this->flash('error', 'Veuillez remplir tous les champs obligatoires.');
            return $this->redirect('/auth/register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Format d\'email invalide.');
            return $this->redirect('/auth/register');
        }

        if ($password !== $passwordConfirm) {
            $this->flash('error', 'Les mots de passe ne correspondent pas.');
            return $this->redirect('/auth/register');
        }

        if (strlen($password) < 8) {
            $this->flash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            return $this->redirect('/auth/register');
        }

        if ($this->userModel->findByEmail($email)) {
            $this->flash('error', 'Cet email est déjà utilisé.');
            return $this->redirect('/auth/register');
        }

        $userId = $this->userModel->register([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            'mot_de_passe' => $password,
            'role' => 'organisateur',
            'statut' => 'actif'
        ]);

        if ($userId) {
            $this->flash('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
            return $this->redirect('/auth/login');
        }

        $this->flash('error', 'Une erreur est survenue lors de l\'inscription.');
        return $this->redirect('/auth/register');
    }

    public function logout() {
        session_unset();
        session_destroy();
        session_start();
        $this->flash('success', 'Vous avez été déconnecté avec succès.');
        return $this->redirect('/auth/login');
    }

    private function googleEnabled(): bool {
        $cfg = Helpers::config('google', []);
        return !empty($cfg['enabled']) && !empty($cfg['client_id']) && !empty($cfg['client_secret']);
    }

    private function googleRedirectUri(): string {
        $uri = (string) Helpers::config('google.redirect_uri', '');
        if ($uri !== '') return $uri;
        return Helpers::absoluteUrl('/auth/google/callback');
    }

    private function completeLogin($user) {
        if ($user->statut !== 'actif') {
            $this->flash('error', 'Votre compte est inactif ou suspendu.');
            return $this->redirect('/auth/login');
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_nom'] = $user->nom;
        $_SESSION['user_prenom'] = $user->prenom;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_role'] = $user->role;
        $this->flash('success', 'Bienvenue ' . $user->prenom . ' !');
        return $this->redirect('/admin');
    }

    /**
     * Redirection vers Google OAuth
     */
    public function googleRedirect() {
        if (!$this->googleEnabled()) {
            $this->flash('info', "La connexion avec Google n'est pas encore opérationnelle. Elle sera disponible prochainement.");
            return $this->redirectBack('/auth/login');
        }
        $state = bin2hex(random_bytes(16));
        $_SESSION['google_oauth_state'] = $state;
        $_SESSION['google_oauth_time'] = time();

        $params = http_build_query([
            'client_id' => (string) Helpers::config('google.client_id'),
            'redirect_uri' => $this->googleRedirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);
        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $params);
        exit;
    }

    /**
     * Callback Google OAuth
     */
    public function googleCallback() {
        if (!$this->googleEnabled()) {
            $this->flash('info', "La connexion avec Google n'est pas encore opérationnelle. Elle sera disponible prochainement.");
            return $this->redirect('/auth/login');
        }

        $error = $_GET['error'] ?? '';
        if ($error !== '') {
            $this->flash('error', "Connexion Google annulée.");
            return $this->redirect('/auth/login');
        }

        $state = (string)($_GET['state'] ?? '');
        $expected = (string)($_SESSION['google_oauth_state'] ?? '');
        $ts = (int)($_SESSION['google_oauth_time'] ?? 0);
        unset($_SESSION['google_oauth_state'], $_SESSION['google_oauth_time']);
        if ($expected === '' || $state === '' || !hash_equals($expected, $state) || (time() - $ts) > 600) {
            $this->flash('error', "Session Google invalide ou expirée. Réessayez.");
            return $this->redirect('/auth/login');
        }

        $code = (string)($_GET['code'] ?? '');
        if ($code === '') {
            $this->flash('error', "Réponse Google invalide.");
            return $this->redirect('/auth/login');
        }

        $token = $this->googleExchangeCode($code);
        if (!$token || empty($token['access_token'])) {
            $this->flash('error', "Impossible de contacter Google. Réessayez.");
            return $this->redirect('/auth/login');
        }

        $profile = $this->googleFetchProfile($token['access_token']);
        if (!$profile) {
            $this->flash('error', "Impossible de récupérer votre profil Google.");
            return $this->redirect('/auth/login');
        }

        [$user, $err] = $this->userModel->loginOrCreateFromGoogle($profile);
        if (!$user) {
            $this->flash('error', $err ?: "Connexion Google impossible.");
            return $this->redirect('/auth/login');
        }

        return $this->completeLogin($user);
    }

    private function googleExchangeCode(string $code): ?array {
        $data = http_build_query([
            'code' => $code,
            'client_id' => (string) Helpers::config('google.client_id'),
            'client_secret' => (string) Helpers::config('google.client_secret'),
            'redirect_uri' => $this->googleRedirectUri(),
            'grant_type' => 'authorization_code',
        ]);
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_TIMEOUT => 15,
        ]);
        $resp = curl_exec($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        if ($resp === false || $http < 200 || $http >= 300) {
            error_log('[GOOGLE] token exchange failed http=' . $http . ' err=' . $err);
            return null;
        }
        $json = json_decode($resp, true);
        return is_array($json) ? $json : null;
    }

    private function googleFetchProfile(string $accessToken): ?array {
        $ch = curl_init('https://openidconnect.googleapis.com/v1/userinfo');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $accessToken],
            CURLOPT_TIMEOUT => 15,
        ]);
        $resp = curl_exec($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        if ($resp === false || $http < 200 || $http >= 300) {
            error_log('[GOOGLE] profile fetch failed http=' . $http . ' err=' . $err);
            return null;
        }
        $json = json_decode($resp, true);
        return is_array($json) ? $json : null;
    }

    /**
     * Formulaire "Mot de passe oublié"
     */
    public function forgotPasswordForm() {
        $this->view('auth/forgot', [
            'title' => 'Mot de passe oublié - Plateforme Événementielle'
        ]);
    }

    /**
     * Génère un lien de réinitialisation.
     * Envoie le lien par email si configuré, sinon l'affiche uniquement en développement.
     */
    public function forgotPassword() {
        $this->validateCsrf();

        $email = $this->input('email');
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Veuillez saisir une adresse email valide.');
            return $this->redirect('/auth/forgot-password');
        }

        $user = $this->userModel->findByEmail($email);
        $resetLink = null;
        $mailSent = false;
        $mailEnabled = (bool) Helpers::config('mail.enabled', false);

        if ($user) {
            $token = $this->userModel->createPasswordReset($user->id);
            $resetLink = BASE_URL . '/auth/reset-password/' . $token;

            if ($mailEnabled) {
                $link = Helpers::absoluteUrl('/auth/reset-password/' . $token);
                $body = "Bonjour " . $user->prenom . ",\n\n"
                      . "Vous avez demandé la réinitialisation de votre mot de passe.\n\n"
                      . "Cliquez sur ce lien (valable 1 heure) :\n" . $link . "\n\n"
                      . "Si vous n'êtes pas à l'origine de cette demande, ignorez cet email.\n";
                $mailSent = Helpers::sendMail(
                    $user->email,
                    'Réinitialisation de votre mot de passe',
                    $body
                );
                // On ne dévoile jamais le lien quand l'email est activé
                $resetLink = null;
            } elseif (!APP_DEBUG) {
                // En production sans email configuré, ne jamais afficher le lien
                $resetLink = null;
            }
        }

        $this->view('auth/forgot', [
            'title'       => 'Mot de passe oublié - Plateforme Événementielle',
            'resetLink'   => $resetLink,
            'mailSent'    => $mailSent,
            'mailEnabled' => $mailEnabled,
            'submitted'   => true
        ]);
    }

    /**
     * Formulaire de nouveau mot de passe
     */
    public function resetPasswordForm($token) {
        $user = $this->userModel->findByResetToken($token);

        if (!$user) {
            $this->flash('error', 'Ce lien de réinitialisation est invalide ou expiré.');
            return $this->redirect('/auth/login');
        }

        $this->view('auth/reset', [
            'title' => 'Nouveau mot de passe - Plateforme Événementielle',
            'token' => $token
        ]);
    }

    /**
     * Enregistre le nouveau mot de passe
     */
    public function resetPassword($token) {
        $this->validateCsrf();

        $user = $this->userModel->findByResetToken($token);
        if (!$user) {
            $this->flash('error', 'Ce lien de réinitialisation est invalide ou expiré.');
            return $this->redirect('/auth/login');
        }

        $password = $this->input('password');
        $confirm = $this->input('password_confirm');

        if (strlen($password) < 8) {
            $this->flash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            return $this->redirect('/auth/reset-password/' . $token);
        }

        if ($password !== $confirm) {
            $this->flash('error', 'Les mots de passe ne correspondent pas.');
            return $this->redirect('/auth/reset-password/' . $token);
        }

        $this->userModel->updateProfile($user->id, ['mot_de_passe' => $password]);
        $this->userModel->clearPasswordReset($user->id);

        $this->flash('success', 'Votre mot de passe a été réinitialisé. Vous pouvez maintenant vous connecter.');
        return $this->redirect('/auth/login');
    }
}

<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\UserModel;

class ProfileController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function index() {
        $user = $this->userModel->findById($_SESSION['user_id']);

        $this->view('admin/profile/index', [
            'title' => 'Mon profil',
            'user' => $user
        ]);
    }

    public function update() {
        $this->validateCsrf();

        $userId = $_SESSION['user_id'];
        $current = $this->userModel->findById($userId);

        $data = [
            'nom' => $this->input('nom'),
            'prenom' => $this->input('prenom'),
            'email' => $this->input('email'),
            'telephone' => $this->input('telephone'),
        ];

        if (empty($data['nom']) || empty($data['prenom']) || empty($data['email'])) {
            $this->flash('error', 'Le nom, le prénom et l\'email sont obligatoires.');
            return $this->redirect('/admin/profile');
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Format d\'email invalide.');
            return $this->redirect('/admin/profile');
        }

        $existing = $this->userModel->findByEmail($data['email']);
        if ($existing && (int)$existing->id !== (int)$userId) {
            $this->flash('error', 'Cet email est déjà utilisé par un autre compte.');
            return $this->redirect('/admin/profile');
        }

        // Changement de mot de passe (optionnel)
        $password = $this->input('password');
        $passwordConfirm = $this->input('password_confirm');
        if (!empty($password)) {
            if (strlen($password) < 8) {
                $this->flash('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères.');
                return $this->redirect('/admin/profile');
            }
            if ($password !== $passwordConfirm) {
                $this->flash('error', 'Les mots de passe ne correspondent pas.');
                return $this->redirect('/admin/profile');
            }
            if (!$current || !password_verify($this->input('current_password'), $current->mot_de_passe)) {
                $this->flash('error', 'Le mot de passe actuel est incorrect.');
                return $this->redirect('/admin/profile');
            }
            $data['mot_de_passe'] = $password;
        }

        $this->userModel->updateProfile($userId, $data);

        // Mettre à jour la session
        $_SESSION['user_nom'] = $data['nom'];
        $_SESSION['user_prenom'] = $data['prenom'];
        $_SESSION['user_email'] = $data['email'];

        $this->flash('success', 'Profil mis à jour avec succès.');
        return $this->redirect('/admin/profile');
    }
}

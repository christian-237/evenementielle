<?php
namespace App\Models;

use App\Core\Model;

class UserModel extends Model {
    protected $table = 'users';
    protected $createdAtColumn = 'created_at';
    protected $updatedAtColumn = 'updated_at';

    public function findByEmail($email) {
        return $this->findOneWhere(['email' => $email]);
    }

    public function findByGoogleId($googleId) {
        if (empty($googleId)) return null;
        return $this->findOneWhere(['google_id' => $googleId]);
    }

    public function linkGoogleId($id, $googleId) {
        return $this->update($id, ['google_id' => $googleId]);
    }

    /**
     * Connexion / inscription via Google.
     * - lie le compte existant (même email) au google_id
     * - sinon crée un compte organisateur actif
     */
    public function loginOrCreateFromGoogle(array $profile) {
        $googleId = trim((string)($profile['sub'] ?? ''));
        $email = strtolower(trim((string)($profile['email'] ?? '')));
        $emailVerified = !empty($profile['email_verified']);
        if ($googleId === '' || $email === '' || !$emailVerified) {
            return [null, 'Profil Google invalide ou email non vérifié.'];
        }

        $user = $this->findByGoogleId($googleId);
        if ($user) {
            $this->update($user->id, ['derniere_connexion' => date('Y-m-d H:i:s')]);
            return [$this->findById($user->id), null];
        }

        $user = $this->findByEmail($email);
        if ($user) {
            $this->update($user->id, [
                'google_id' => $googleId,
                'derniere_connexion' => date('Y-m-d H:i:s'),
            ]);
            return [$this->findById($user->id), null];
        }

        $prenom = trim((string)($profile['given_name'] ?? ''));
        $nom = trim((string)($profile['family_name'] ?? ''));
        if ($prenom === '' && $nom === '') {
            $name = trim((string)($profile['name'] ?? ''));
            if ($name !== '') {
                $parts = preg_split('/\s+/', $name, 2);
                $prenom = $parts[0] ?? 'Utilisateur';
                $nom = $parts[1] ?? 'Google';
            }
        }
        if ($prenom === '') $prenom = 'Utilisateur';
        if ($nom === '') $nom = 'Google';

        $id = $this->create([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => null,
            'mot_de_passe' => password_hash(bin2hex(random_bytes(32)), PASSWORD_BCRYPT, ['cost' => 10]),
            'avatar' => $profile['picture'] ?? null,
            'role' => 'organisateur',
            'statut' => 'actif',
            'google_id' => $googleId,
            'derniere_connexion' => date('Y-m-d H:i:s'),
        ]);

        return [$this->findById($id), null];
    }

    public function register($data) {
        $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => 10]);
        return $this->create($data);
    }

    public function verifyPassword($email, $password) {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user->mot_de_passe)) {
            $this->update($user->id, ['derniere_connexion' => date('Y-m-d H:i:s')]);
            return $user;
        }
        return false;
    }

    /**
     * Générer un token de réinitialisation de mot de passe (valable 1 heure)
     */
    public function createPasswordReset($id) {
        $token = bin2hex(random_bytes(32));
        $this->update($id, [
            'reset_token' => $token,
            'reset_expires' => date('Y-m-d H:i:s', time() + 3600)
        ]);
        return $token;
    }

    /**
     * Trouver un utilisateur à partir d'un token de réinitialisation valide
     */
    public function findByResetToken($token) {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE reset_token = :token AND reset_expires > :now LIMIT 1"
        );
        $stmt->execute([
            ':token' => $token,
            ':now'   => $this->now(),
        ]);
        return $stmt->fetch();
    }

    /**
     * Invalider le token de réinitialisation
     */
    public function clearPasswordReset($id) {
        return $this->update($id, ['reset_token' => null, 'reset_expires' => null]);
    }

    public function updateProfile($id, $data) {
        if (isset($data['mot_de_passe']) && !empty($data['mot_de_passe'])) {
            $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => 10]);
        } else {
            unset($data['mot_de_passe']);
        }
        return $this->update($id, $data);
    }
}

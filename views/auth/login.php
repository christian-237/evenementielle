<?php ob_start(); ?>

<div class="mb-4">
    <h4>Connexion</h4>
    <p class="text-muted">Accédez à votre espace d'administration.</p>
</div>

<form action="<?= \App\Core\Helpers::url('auth/login') ?>" method="POST">
    <?= \App\Core\Helpers::csrfField() ?>
    
    <div class="mb-3">
        <label for="email" class="form-label">Adresse Email</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email" required autofocus placeholder="votre@email.com">
        </div>
    </div>
    
    <div class="mb-4">
        <label for="password" class="form-label d-flex justify-content-between">
            Mot de passe
            <a href="<?= \App\Core\Helpers::url('auth/forgot-password') ?>" class="text-decoration-none small text-muted">Mot de passe oublié ?</a>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password" aria-label="Afficher le mot de passe" aria-pressed="false">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>
    
    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="remember" name="remember">
        <label class="form-check-label" for="remember">Se souvenir de moi</label>
    </div>
    
    <button type="submit" class="btn btn-primary w-100 mb-3">Me connecter</button>

    <div class="d-flex align-items-center my-3">
        <hr class="flex-grow-1">
        <span class="px-2 text-muted small">ou</span>
        <hr class="flex-grow-1">
    </div>

    <a href="<?= \App\Core\Helpers::url('auth/google') ?>" class="btn btn-outline-dark w-100 mb-3 d-flex align-items-center justify-content-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303C33.654 32.657 29.223 36 24 36c-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/><path fill="#FF3D00" d="M6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/><path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238C29.211 35.091 26.715 36 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/><path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/></svg>
        Continuer avec Google
    </a>
    
    <div class="text-center mt-4">
        <p class="mb-0 text-muted">Vous n'avez pas encore de compte ?</p>
        <a href="<?= \App\Core\Helpers::url('auth/register') ?>" class="text-decoration-none fw-bold" style="color: var(--primary-color);">Créer un compte</a>
    </div>
</form>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
?>

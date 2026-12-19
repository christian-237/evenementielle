<?php ob_start(); ?>

<div class="mb-4">
    <h4>Nouveau mot de passe</h4>
    <p class="text-muted">Choisissez un mot de passe fort contenant au moins 8 caractères.</p>
</div>

<form action="<?= \App\Core\Helpers::url('auth/reset-password/' . $token) ?>" method="POST">
    <?= \App\Core\Helpers::csrfField() ?>

    <div class="mb-3">
        <label for="password" class="form-label">Nouveau mot de passe</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" minlength="8" required autofocus autocomplete="new-password">
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password" aria-label="Afficher le mot de passe" aria-pressed="false">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="mb-4">
        <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-lock-fill"></i></span>
            <input type="password" class="form-control" id="password_confirm" name="password_confirm" minlength="8" required autocomplete="new-password">
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_confirm" aria-label="Afficher le mot de passe" aria-pressed="false">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 mb-3">Enregistrer le nouveau mot de passe</button>

    <div class="text-center mt-4">
        <a href="<?= \App\Core\Helpers::url('auth/login') ?>" class="text-decoration-none fw-bold" style="color: var(--primary-color);">
            <i class="bi bi-arrow-left me-1"></i> Retour à la connexion
        </a>
    </div>
</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
?>

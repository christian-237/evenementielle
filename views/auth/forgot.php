<?php ob_start(); ?>

<div class="mb-4">
    <h4>Mot de passe oublié</h4>
    <p class="text-muted">Saisissez l'adresse email associée à votre compte. Nous générerons un lien de réinitialisation.</p>
</div>

<?php if (!empty($submitted)): ?>
    <div class="alert alert-info border-0">
        <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-1"></i>Demande traitée</h6>
        <?php if (!empty($resetLink)): ?>
            <p class="mb-2">Aucun serveur d'email n'est configuré sur cette installation. Utilisez directement le lien sécurisé ci-dessous :</p>
            <a href="<?= htmlspecialchars($resetLink) ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="bi bi-key me-1"></i> Réinitialiser mon mot de passe
            </a>
            <p class="text-muted small mt-2 mb-0">Ce lien est valable pendant 1 heure.</p>
        <?php elseif (!empty($mailSent)): ?>
            <p class="mb-0">Un email contenant le lien de réinitialisation vient de vous être envoyé. Pensez à vérifier vos spams.</p>
        <?php else: ?>
            <p class="mb-0">Si cette adresse est associée à un compte, un lien de réinitialisation a été généré.</p>
            <?php if (empty($mailEnabled)): ?>
                <p class="text-muted small mt-2 mb-0">L'envoi d'emails n'est pas encore configuré sur ce site : contactez l'administrateur pour réinitialiser votre mot de passe.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <a href="<?= \App\Core\Helpers::url('auth/login') ?>" class="btn btn-outline-secondary w-100 mt-2">Retour à la connexion</a>
<?php else: ?>
    <form action="<?= \App\Core\Helpers::url('auth/forgot-password') ?>" method="POST">
        <?= \App\Core\Helpers::csrfField() ?>

        <div class="mb-4">
            <label for="email" class="form-label">Adresse Email</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control" id="email" name="email" required autofocus placeholder="votre@email.com">
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">Générer le lien de réinitialisation</button>

        <div class="text-center mt-4">
            <a href="<?= \App\Core\Helpers::url('auth/login') ?>" class="text-decoration-none fw-bold" style="color: var(--primary-color);">
                <i class="bi bi-arrow-left me-1"></i> Retour à la connexion
            </a>
        </div>
    </form>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
?>

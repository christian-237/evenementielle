<?php ob_start(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="mb-1 fw-bold">Mon profil</h4>
        <p class="text-muted mb-0">Mettez à jour vos informations personnelles et votre mot de passe.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <form action="<?= \App\Core\Helpers::url('admin/profile/update') ?>" method="POST" class="card shadow-sm border-0">
            <?= \App\Core\Helpers::csrfField() ?>

            <div class="card-body p-4">
                <h5 class="fw-bold text-primary mb-4">Informations personnelles</h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Prénom <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="prenom" value="<?= htmlspecialchars($user->prenom) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nom <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($user->nom) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user->email) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Téléphone</label>
                        <input type="text" class="form-control" name="telephone" value="<?= htmlspecialchars($user->telephone ?? '') ?>">
                    </div>
                </div>

                <hr class="my-4">
                <h5 class="fw-bold text-primary mb-1">Changer de mot de passe</h5>
                <p class="text-muted small mb-4">Laissez vide si vous ne souhaitez pas modifier votre mot de passe.</p>

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Mot de passe actuel</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="current_password" name="current_password" autocomplete="current-password">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="current_password" aria-label="Afficher le mot de passe" aria-pressed="false">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nouveau mot de passe</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password" name="password" minlength="8" autocomplete="new-password" placeholder="8 caractères minimum">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password" aria-label="Afficher le mot de passe" aria-pressed="false">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirmer le nouveau mot de passe</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" autocomplete="new-password">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_confirm" aria-label="Afficher le mot de passe" aria-pressed="false">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-light p-3 text-end border-top-0 rounded-bottom">
                <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
            </div>
        </form>
    </div>

    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body p-4">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($user->prenom . ' ' . $user->nom) ?>&background=random&size=128" class="rounded-circle mb-3" width="96" height="96" alt="Avatar">
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($user->prenom . ' ' . $user->nom) ?></h5>
                <p class="text-muted mb-2"><?= htmlspecialchars($user->email) ?></p>
                <span class="badge bg-primary-subtle text-primary border text-capitalize"><?= htmlspecialchars(str_replace('_', ' ', $user->role)) ?></span>
                <?php if (!empty($user->derniere_connexion)): ?>
                    <p class="text-muted small mt-3 mb-0">Dernière connexion : <?= \App\Core\Helpers::formatDate($user->derniere_connexion, 'datetime') ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../../layouts/admin.php'; ?>

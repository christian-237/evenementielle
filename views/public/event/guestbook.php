<?php ob_start(); ?>

<style>
    .page-header {
        background-color: var(--event-primary);
        color: white;
        padding: 60px 0;
        text-align: center;
    }
    .guestbook-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
        padding: 28px;
        height: 100%;
    }
    .guestbook-quote {
        font-family: var(--font-title);
        font-size: 1.1rem;
        line-height: 1.7;
        color: #444;
    }
    .guestbook-avatar {
        width: 44px; height: 44px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        background: var(--event-primary);
        color: #fff;
        font-weight: 700;
        flex-shrink: 0;
    }
</style>

<div class="page-header mb-4">
    <div class="container">
        <h1 class="text-white mb-1">Livre d'or</h1>
        <p class="mb-0 opacity-75">Laissez un message pour <?= htmlspecialchars($event->nom) ?></p>
    </div>
</div>

<div class="container pb-5 mb-5">
    <div class="row g-4">
        <div class="col-lg-7">
            <h3 class="mb-4 font-title" style="color: var(--event-primary);">Les messages</h3>

            <?php if (empty($messages)): ?>
                <div class="guestbook-card text-center py-5">
                    <i class="bi bi-chat-heart fs-1 text-muted opacity-50 mb-3 d-block"></i>
                    <h5 class="text-muted">Soyez le premier à écrire un message</h5>
                    <p class="text-muted mb-0">Vos mots feront plaisir aux organisateurs et aux invités.</p>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($messages as $msg): ?>
                        <div class="col-12">
                            <div class="guestbook-card">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="guestbook-avatar">
                                        <?= strtoupper(mb_substr($msg->auteur_nom ?: 'A', 0, 1)) ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                            <strong><?= htmlspecialchars($msg->auteur_nom ?: 'Anonyme') ?></strong>
                                            <small class="text-muted"><i class="bi bi-clock me-1"></i><?= \App\Core\Helpers::timeAgo($msg->created_at) ?></small>
                                        </div>
                                        <div class="guestbook-quote"><?= nl2br(htmlspecialchars($msg->message)) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-5">
            <div class="guestbook-card">
                <h4 class="fw-bold mb-3"><i class="bi bi-pencil-square text-primary-event me-2"></i>Écrire un message</h4>
                <p class="text-muted small mb-4">Partagez un souvenir, un vœu ou un mot d'amour.</p>

                <form action="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee . '/livre-or') ?>" method="POST">
                    <?= \App\Core\Helpers::csrfField() ?>

                    <div class="mb-3">
                        <label class="form-label">Votre nom</label>
                        <input type="text" class="form-control" name="auteur_nom" maxlength="100" placeholder="Anonyme">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Code d'invitation <span class="text-muted">(facultatif)</span></label>
                        <input type="text" class="form-control text-uppercase" name="guest_code" maxlength="20" placeholder="EX: AB45XZ">
                        <div class="form-text">Si vous avez un code, votre nom sera automatiquement renseigné.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Votre message <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="message" rows="5" maxlength="2000" required placeholder="Votre message..."></textarea>
                    </div>

                    <button type="submit" class="btn-event border-0 w-100">Publier mon message</button>
                </form>
            </div>

            <div class="text-center mt-4">
                <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee) ?>" class="btn-event-outline text-decoration-none d-inline-block">
                    <i class="bi bi-arrow-left me-1"></i> Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../../layouts/public.php'; ?>

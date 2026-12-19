<?php ob_start(); ?>

<style>
    .page-header {
        background-color: var(--event-primary);
        color: white;
        padding: 60px 0;
        text-align: center;
    }
    .programme-timeline { position: relative; padding: 20px 0; }
    .programme-timeline::before {
        content: '';
        position: absolute;
        top: 0; bottom: 0; left: 50%;
        width: 2px;
        background-color: var(--event-primary);
        opacity: .3;
        transform: translateX(-50%);
    }
    .programme-item { position: relative; margin-bottom: 40px; }
    .programme-item::after { content: ''; display: table; clear: both; }
    .programme-content {
        width: 45%;
        background: #fff;
        padding: 28px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
        position: relative;
    }
    .programme-item:nth-child(even) .programme-content { float: right; }
    .programme-item:nth-child(odd) .programme-content { float: left; text-align: right; }
    .programme-dot {
        position: absolute;
        top: 30px; left: 50%;
        transform: translateX(-50%);
        width: 20px; height: 20px;
        background: #fff;
        border: 4px solid var(--event-primary);
        border-radius: 50%;
        z-index: 2;
    }
    .programme-time {
        font-family: var(--font-title);
        font-size: 1.4rem;
        color: var(--event-primary);
        font-weight: bold;
        margin-bottom: 8px;
    }
    @media (max-width: 768px) {
        .programme-timeline::before { left: 30px; }
        .programme-content {
            width: calc(100% - 70px);
            float: right !important;
            text-align: left !important;
            margin-left: 70px;
        }
        .programme-dot { left: 30px; }
    }
</style>

<div class="page-header mb-4">
    <div class="container">
        <h1 class="text-white mb-1">Programme</h1>
        <p class="mb-0 opacity-75"><?= htmlspecialchars($event->nom) ?> · <?= \App\Core\Helpers::formatDate($event->date_debut, 'long') ?></p>
    </div>
</div>

<div class="container pb-5 mb-5">
    <?php if (empty($activities)): ?>
        <div class="text-center py-5">
            <i class="bi bi-calendar-x fs-1 text-muted opacity-50 mb-3 d-block"></i>
            <h4 class="text-muted">Le programme sera bientôt disponible</h4>
            <p class="text-muted">Revenez un peu plus tard pour découvrir le déroulé de la journée.</p>
        </div>
    <?php else: ?>
        <div class="programme-timeline">
            <?php foreach ($activities as $activity):
                $activity = (object)$activity;
            ?>
                <div class="programme-item">
                    <div class="programme-dot"></div>
                    <div class="programme-content">
                        <div class="programme-time"><?= \App\Core\Helpers::formatDate($activity->date_heure ?? '', 'time') ?></div>
                        <h4 class="fw-bold mb-2 text-dark"><?= htmlspecialchars($activity->titre ?? '') ?></h4>
                        <?php if (!empty($activity->lieu)): ?>
                            <p class="text-muted mb-2"><i class="bi bi-geo-alt-fill text-primary-event me-1"></i><?= htmlspecialchars($activity->lieu) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($activity->description)): ?>
                            <p class="mb-0 text-muted"><?= nl2br(htmlspecialchars($activity->description)) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee) ?>" class="btn-event-outline text-decoration-none d-inline-block">
            <i class="bi bi-arrow-left me-1"></i> Retour à l'accueil
        </a>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../../layouts/public.php'; ?>

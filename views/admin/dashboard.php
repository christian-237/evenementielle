<?php ob_start(); ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-white shadow-sm border-0">
            <div class="card-body p-4 d-flex align-items-center">
                <div>
                    <h4 class="mb-1 fw-bold">Bonjour, <?= htmlspecialchars($user->prenom) ?> ! 👋</h4>
                    <p class="text-muted mb-0">Bienvenue sur votre tableau de bord. Vous gérez actuellement <?= $stats['total_events'] ?> événement(s).</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small text-muted text-uppercase fw-semibold">Événements</span>
                    <i class="bi bi-calendar-heart text-primary fs-5"></i>
                </div>
                <div class="fs-3 fw-bold"><?= $stats['total_events'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small text-muted text-uppercase fw-semibold">Invités</span>
                    <i class="bi bi-people text-info fs-5"></i>
                </div>
                <div class="fs-3 fw-bold"><?= $stats['total_invites'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small text-muted text-uppercase fw-semibold">Confirmés</span>
                    <i class="bi bi-check2-circle text-success fs-5"></i>
                </div>
                <div class="fs-3 fw-bold text-success"><?= $stats['total_confirmes'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small text-muted text-uppercase fw-semibold">Vues publiques</span>
                    <i class="bi bi-eye text-warning fs-5"></i>
                </div>
                <div class="fs-3 fw-bold"><?= $stats['total_visites'] ?></div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Vos événements récents</h5>
    <a href="<?= \App\Core\Helpers::url('admin/events') ?>" class="btn btn-outline-secondary btn-sm">Voir tout</a>
</div>

<div class="row">
    <?php if(empty($events)): ?>
        <div class="col-12">
            <div class="text-center bg-white p-5 rounded shadow-sm border-0">
                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Aucun événement</h5>
                <p class="text-muted">Vous n'avez pas encore créé d'événement.</p>
                <a href="<?= \App\Core\Helpers::url('admin/events/create') ?>" class="btn btn-primary mt-2">
                    Créer mon premier événement
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach($events as $event): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card stat-card h-100 border-0 shadow-sm overflow-hidden">
                    <div class="card-header border-0 bg-transparent py-3 d-flex justify-content-between align-items-center">
                        <span class="badge bg-light text-dark border"><?= \App\Core\Helpers::formatDate($event->date_debut, 'short') ?></span>
                        <?= \App\Core\Helpers::eventBadge($event->statut) ?>
                    </div>
                    <div class="card-body text-center pb-2">
                        <?php if($event->photo_couverture): ?>
                            <img src="<?= \App\Core\Helpers::upload($event->photo_couverture) ?>" class="rounded-circle mb-3 object-fit-cover" width="80" height="80" alt="Cover">
                        <?php else: ?>
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3 text-white" style="width:80px;height:80px;background-color: <?= htmlspecialchars($event->couleur_primaire) ?>;">
                                <i class="bi bi-calendar-event fs-2"></i>
                            </div>
                        <?php endif; ?>
                        
                        <h5 class="card-title fw-bold mb-1 text-truncate" title="<?= htmlspecialchars($event->nom) ?>">
                            <?= htmlspecialchars($event->nom) ?>
                        </h5>
                        <p class="text-muted small mb-3"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($event->lieu) ?></p>
                        
                        <div class="d-flex justify-content-around border-top pt-3 mt-3">
                            <?php $es = $eventStats[$event->id] ?? ['total_invites' => 0, 'confirmes' => 0]; ?>
                            <div>
                                <h6 class="mb-0 fw-bold"><?= (int)$es['total_invites'] ?></h6>
                                <small class="text-muted">Invités</small>
                            </div>
                            <div class="border-start border-end px-3">
                                <h6 class="mb-0 fw-bold text-success"><?= (int)$es['confirmes'] ?></h6>
                                <small class="text-muted">RSVP</small>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-primary"><?= $event->nombre_visites ?></h6>
                                <small class="text-muted">Vues</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-3 text-center">
                        <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests') ?>" class="btn btn-outline-primary w-100 rounded-pill">Gérer l'événement</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
?>

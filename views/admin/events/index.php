<?php ob_start(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1 fw-bold">Mes Événements</h4>
            <p class="text-muted mb-0">Listez et gérez tous vos événements créés.</p>
        </div>
        <a href="<?= \App\Core\Helpers::url('admin/events/create') ?>" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Créer un événement
        </a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 datatable">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Événement</th>
                        <th>Type</th>
                        <th>Date & Lieu</th>
                        <th>Statut</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php foreach($events as $event): ?>
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                <?php if($event->photo_couverture): ?>
                                    <img src="<?= \App\Core\Helpers::upload($event->photo_couverture) ?>" class="rounded-circle object-fit-cover me-3" width="45" height="45" alt="Cover">
                                <?php else: ?>
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3 text-white" style="width:45px;height:45px;background-color: <?= htmlspecialchars($event->couleur_primaire) ?>;">
                                        <i class="bi bi-calendar fw-bold"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h6 class="mb-0 fw-bold"><?= htmlspecialchars($event->nom) ?></h6>
                                    <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee) ?>" target="_blank" class="small text-muted text-decoration-none">
                                        /e/<?= htmlspecialchars($event->url_personnalisee) ?> <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary text-capitalize border"><?= $event->type ?></span>
                        </td>
                        <td>
                            <div><i class="bi bi-calendar3 me-1 text-muted"></i> <?= \App\Core\Helpers::formatDate($event->date_debut, 'short') ?></div>
                            <small class="text-muted"><i class="bi bi-geo-alt me-1"></i> <?= htmlspecialchars($event->lieu) ?></small>
                        </td>
                        <td>
                            <?= \App\Core\Helpers::eventBadge($event->statut) ?>
                        </td>
                        <td class="text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                    <li><a class="dropdown-item" href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests') ?>"><i class="bi bi-people me-2 text-primary"></i> Gérer invités</a></li>
                                    <li><a class="dropdown-item" href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/edit') ?>"><i class="bi bi-pencil me-2 text-warning"></i> Paramètres</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet événement et toutes ses données ? Cette action est irréversible.');">
                                            <?= \App\Core\Helpers::csrfField() ?>
                                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i> Supprimer</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    

                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>

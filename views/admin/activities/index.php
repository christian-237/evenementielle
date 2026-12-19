<?php ob_start(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Programme de l'événement</h4>
            <p class="text-muted mb-0">Organisez le déroulé de la journée, activité par activité.</p>
        </div>
        <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addActivityModal">
            <i class="bi bi-plus-lg me-1"></i> Ajouter une activité
        </button>
    </div>
</div>

<!-- Statistiques rapides -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                    <i class="bi bi-list-task fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="small text-muted">Total activités</div>
                    <div class="fs-4 fw-bold"><?= count($activities) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                    <i class="bi bi-calendar-event fs-4 text-success"></i>
                </div>
                <div>
                    <div class="small text-muted">Date événement</div>
                    <div class="fs-6 fw-bold"><?= \App\Core\Helpers::formatDate($event->date_debut, 'short') ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                    <i class="bi bi-globe fs-4 text-info"></i>
                </div>
                <div>
                    <div class="small text-muted">Page publique</div>
                    <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee . '/programme') ?>" target="_blank" class="small text-decoration-none">
                        Voir le programme <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (empty($activities)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-calendar-plus fs-1 text-muted opacity-50 mb-3 d-block"></i>
            <h5 class="text-muted">Aucune activité pour le moment</h5>
            <p class="text-muted mb-4">Commencez à construire le programme de votre événement.</p>
            <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                <i class="bi bi-plus-lg me-1"></i> Ajouter la première activité
            </button>
        </div>
    </div>
<?php else: ?>
    <!-- Timeline verticale admin -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="timeline-admin">
                <?php foreach ($activities as $index => $act): ?>
                    <?php $act = (object)$act; ?>
                    <div class="timeline-admin-item d-flex mb-4 pb-4 <?= $index < count($activities) - 1 ? 'border-bottom' : '' ?>">
                        <!-- Horaire -->
                        <div class="timeline-admin-time me-4 text-center flex-shrink-0" style="min-width:80px;">
                            <div class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 fs-6 fw-bold rounded-pill">
                                <?= \App\Core\Helpers::formatDate($act->date_heure ?? '', 'time') ?: '--:--' ?>
                            </div>
                        </div>

                        <!-- Contenu -->
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($act->titre ?? '') ?></h5>
                            <?php if (!empty($act->lieu)): ?>
                                <p class="text-muted mb-1 small"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($act->lieu) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($act->description)): ?>
                                <p class="text-muted mb-0 small"><?= nl2br(htmlspecialchars($act->description)) ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Actions -->
                        <div class="flex-shrink-0 ms-3 d-flex gap-1">
                            <button class="btn btn-sm btn-light rounded-circle edit-activity"
                                data-id="<?= htmlspecialchars($act->id ?? '') ?>"
                                data-titre="<?= htmlspecialchars($act->titre ?? '') ?>"
                                data-date_heure="<?= htmlspecialchars($act->date_heure ?? '') ?>"
                                data-lieu="<?= htmlspecialchars($act->lieu ?? '') ?>"
                                data-description="<?= htmlspecialchars($act->description ?? '') ?>"
                                data-bs-toggle="tooltip" title="Modifier">
                                <i class="bi bi-pencil text-primary"></i>
                            </button>
                            <form action="<?= \App\Core\Helpers::url('admin/activities/' . ($act->id ?? '') . '/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette activité ?');">
                                <?= \App\Core\Helpers::csrfField() ?>
                                <input type="hidden" name="event_id" value="<?= $event->id ?>">
                                <button type="submit" class="btn btn-sm btn-light rounded-circle" data-bs-toggle="tooltip" title="Supprimer">
                                    <i class="bi bi-trash text-danger"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Ajout Activité -->
<div class="modal fade" id="addActivityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="<?= \App\Core\Helpers::url('admin/activities/store') ?>" method="POST" class="modal-content border-0 shadow">
            <?= \App\Core\Helpers::csrfField() ?>
            <input type="hidden" name="event_id" value="<?= $event->id ?>">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Ajouter une activité</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label form-label-sm">Titre de l'activité *</label>
                        <input type="text" class="form-control" name="titre" placeholder="ex: Cérémonie religieuse" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-sm">Heure *</label>
                        <input type="datetime-local" class="form-control" name="date_heure" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Lieu</label>
                        <input type="text" class="form-control" name="lieu" placeholder="ex: Église Saint-Pierre">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Description</label>
                        <textarea class="form-control" name="description" rows="2" placeholder="Détails supplémentaires..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-plus-lg me-1"></i>Ajouter</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Modification Activité -->
<div class="modal fade" id="editActivityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="editActivityForm" action="" method="POST" class="modal-content border-0 shadow">
            <?= \App\Core\Helpers::csrfField() ?>
            <input type="hidden" name="event_id" value="<?= $event->id ?>">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-primary"></i>Modifier l'activité</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label form-label-sm">Titre de l'activité *</label>
                        <input type="text" class="form-control" name="titre" id="edit_act_titre" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-sm">Heure *</label>
                        <input type="datetime-local" class="form-control" name="date_heure" id="edit_act_date_heure" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Lieu</label>
                        <input type="text" class="form-control" name="lieu" id="edit_act_lieu">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Description</label>
                        <textarea class="form-control" name="description" id="edit_act_description" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php ob_start(); ?>
<script>
    $(document).ready(function() {
        // Edition d'une activité
        $('.edit-activity').click(function() {
            let id = $(this).data('id');
            let titre = $(this).data('titre');
            let date_heure = $(this).data('date_heure');
            let lieu = $(this).data('lieu');
            let description = $(this).data('description');

            $('#editActivityForm').attr('action', "<?= \App\Core\Helpers::url('admin/activities/') ?>" + id + "/update");
            $('#edit_act_titre').val(titre);
            $('#edit_act_date_heure').val(date_heure);
            $('#edit_act_lieu').val(lieu);
            $('#edit_act_description').val(description);

            $('#editActivityModal').modal('show');
        });
    });
</script>
<?php $extraJs = ob_get_clean(); ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>

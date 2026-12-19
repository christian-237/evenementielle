<?php ob_start(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Livre d'or</h4>
            <p class="text-muted mb-0">Modérez les messages laissés par vos invités.</p>
        </div>
        <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee . '/livre-or') ?>" target="_blank" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Voir la page publique
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($messages)): ?>
            <div class="text-center py-5">
                <i class="bi bi-chat-heart fs-1 text-muted opacity-50 mb-3 d-block"></i>
                <h5 class="text-muted">Aucun message pour le moment</h5>
                <p class="text-muted mb-0">Les messages de vos invités apparaîtront ici.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Auteur</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?= htmlspecialchars($msg->auteur_nom ?: 'Anonyme') ?></div>
                                    <?php if (!empty($msg->guest_prenom)): ?>
                                        <small class="text-muted"><i class="bi bi-person-check me-1"></i>Invité vérifié</small>
                                    <?php endif; ?>
                                </td>
                                <td style="max-width: 420px;"><?= nl2br(htmlspecialchars(\App\Core\Helpers::truncate($msg->message, 180))) ?></td>
                                <td><small class="text-muted"><?= \App\Core\Helpers::formatDate($msg->created_at, 'datetime') ?></small></td>
                                <td>
                                    <?php if ($msg->is_public): ?>
                                        <span class="badge bg-success"><i class="bi bi-eye me-1"></i>Publié</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><i class="bi bi-eye-slash me-1"></i>Masqué</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <form action="<?= \App\Core\Helpers::url('admin/guestbook/' . $msg->id . '/toggle') ?>" method="POST">
                                            <?= \App\Core\Helpers::csrfField() ?>
                                            <button type="submit" class="btn btn-sm btn-light rounded-circle" title="<?= $msg->is_public ? 'Masquer' : 'Publier' ?>">
                                                <i class="bi bi-<?= $msg->is_public ? 'eye-slash' : 'eye' ?> text-primary"></i>
                                            </button>
                                        </form>
                                        <form action="<?= \App\Core\Helpers::url('admin/guestbook/' . $msg->id . '/delete') ?>" method="POST" onsubmit="return confirm('Supprimer ce message ?');">
                                            <?= \App\Core\Helpers::csrfField() ?>
                                            <button type="submit" class="btn btn-sm btn-light rounded-circle" title="Supprimer">
                                                <i class="bi bi-trash text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../../layouts/admin.php'; ?>

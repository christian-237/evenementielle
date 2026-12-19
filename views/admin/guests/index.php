<?php ob_start(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Invités & RSVP</h4>
            <p class="text-muted mb-0">Gérez la liste de vos invités et suivez leurs réponses.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests/export') ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-download me-1"></i> Exporter
            </a>
            <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests/import') ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-filetype-csv me-1"></i> Importer
            </a>
            <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addGuestModal">
                <i class="bi bi-person-plus me-1"></i> Ajouter
            </button>
        </div>
    </div>
</div>

<!-- Filtres Rapides -->
<div class="card shadow-sm border-0 mb-4 bg-white">
    <div class="card-body p-3">
        <form action="" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Statut RSVP</label>
                <select name="statut" class="form-select form-select-sm border-0 bg-light" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="confirme" <?= $filters['statut_rsvp'] === 'confirme' ? 'selected' : '' ?>>Confirmé</option>
                    <option value="refuse" <?= $filters['statut_rsvp'] === 'refuse' ? 'selected' : '' ?>>Refusé</option>
                    <option value="en_attente" <?= $filters['statut_rsvp'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                    <option value="peut_etre" <?= $filters['statut_rsvp'] === 'peut_etre' ? 'selected' : '' ?>>Peut-être</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Côté</label>
                <select name="cote" class="form-select form-select-sm border-0 bg-light" onchange="this.form.submit()">
                    <option value="">Tous les côtés</option>
                    <option value="marie" <?= $filters['cote'] === 'marie' ? 'selected' : '' ?>>Marié</option>
                    <option value="mariee" <?= $filters['cote'] === 'mariee' ? 'selected' : '' ?>>Mariée</option>
                    <option value="neutre" <?= $filters['cote'] === 'neutre' ? 'selected' : '' ?>>Neutre</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Catégorie</label>
                <select name="categorie" class="form-select form-select-sm border-0 bg-light" onchange="this.form.submit()">
                    <option value="">Toutes</option>
                    <?php foreach($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>" <?= $filters['categorie'] === $cat ? 'selected' : '' ?>><?= ucfirst(htmlspecialchars($cat)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-auto ms-auto">
                <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests') ?>" class="btn btn-sm btn-link text-muted text-decoration-none">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 datatable">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Invité</th>
                        <th>Catégorie / Côté</th>
                        <th>Contact</th>
                        <th>Accès & Places</th>
                        <th>Statut RSVP</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php foreach($guests as $guest): ?>
                    <?php
                    $guestRsvp = $guest->rsvp_data_json ? json_decode($guest->rsvp_data_json, true) : [];
                    if (!is_array($guestRsvp)) $guestRsvp = [];
                    $rsvpPersonnes = (int)($guestRsvp['nombre_personnes'] ?? 0);
                    ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex flex-column">
                                <span class="fw-bold">
                                    <?= htmlspecialchars($guest->prenom . ' ' . $guest->nom) ?>
                                </span>
                                <small class="text-muted">Code: <span class="badge bg-light text-dark font-monospace"><?= htmlspecialchars($guest->code_invitation) ?></span></small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border text-capitalize mb-1 d-ib"><?= htmlspecialchars($guest->categorie) ?></span>
                            <?php if (!empty($guest->cote) && $guest->cote !== 'neutre'): ?>
                                <span class="badge bg-info-subtle text-info border text-capitalize mb-1 d-ib"><?= htmlspecialchars($guest->cote) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($guest->email): ?><div class="small"><i class="bi bi-envelope text-muted"></i> <?= htmlspecialchars($guest->email) ?></div><?php endif; ?>
                            <?php if($guest->telephone): ?><div class="small"><i class="bi bi-telephone text-muted"></i> <?= htmlspecialchars($guest->telephone) ?></div><?php endif; ?>
                        </td>
                        <td>
                            <div class="small">Places réservées: <strong><?= $guest->nombre_places ?></strong></div>
                        </td>
                        <td>
                            <?= \App\Core\Helpers::rsvpBadge($guest->statut_rsvp) ?>
                            <?php if($guest->statut_rsvp === 'confirme' && $rsvpPersonnes): ?>
                                <div class="small text-success mt-1"><i class="bi bi-check2-all"></i> Viendra (<?= $rsvpPersonnes ?> pers)</div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <!-- Dropdown action -->
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                    <li>
                                        <button class="dropdown-item edit-guest" data-id="<?= $guest->id ?>" data-guest="<?= htmlspecialchars(json_encode($guest)) ?>">
                                            <i class="bi bi-pencil me-2 text-primary"></i> Modifier
                                        </button>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" onclick="copyInvitation('<?= \App\Core\Helpers::url('invitation/' . $guest->code_invitation) ?>', '<?= $guest->code_invitation ?>')">
                                            <i class="bi bi-link me-2 text-info"></i> Copier lien
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" onclick="showGuestQr(<?= $guest->id ?>, '<?= htmlspecialchars(addslashes($guest->prenom . ' ' . $guest->nom)) ?>', '<?= \App\Core\Helpers::url('invitation/' . $guest->code_invitation) ?>', '<?= $guest->code_invitation ?>')">
                                            <i class="bi bi-qr-code me-2 text-dark"></i> Voir le QR code
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="<?= \App\Core\Helpers::url('admin/guests/' . $guest->id . '/delete') ?>" method="POST" onsubmit="return confirm('Supprimer cet invité ?');">
                                            <?= \App\Core\Helpers::csrfField() ?>
                                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i> Retirer</button>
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

<!-- Modal Ajout Invité -->
<div class="modal fade" id="addGuestModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests/store') ?>" method="POST" class="modal-content border-0 shadow">
            <?= \App\Core\Helpers::csrfField() ?>
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold">Ajouter un invité</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Prénom *</label>
                        <input type="text" class="form-control" name="prenom" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Nom *</label>
                        <input type="text" class="form-control" name="nom" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Email</label>
                        <input type="email" class="form-control" name="email">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Téléphone</label>
                        <input type="text" class="form-control" name="telephone">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-sm">Catégorie</label>
                        <select class="form-select" name="categorie">
                            <option value="ami">Ami(e)</option>
                            <option value="famille">Famille</option>
                            <option value="collegue">Collègue</option>
                            <option value="vip">VIP / Officiel</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-sm">Côté</label>
                        <select class="form-select" name="cote">
                            <option value="neutre">Neutre</option>
                            <option value="marie">Côté marié</option>
                            <option value="mariee">Côté mariée</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-sm">Places d'office</label>
                        <input type="number" class="form-control" name="nombre_places" value="1" min="1">
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary px-4">Ajouter</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Modification Invité -->
<div class="modal fade" id="editGuestModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="editGuestForm" action="" method="POST" class="modal-content border-0 shadow">
            <?= \App\Core\Helpers::csrfField() ?>
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold">Modifier l'invité</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Prénom *</label>
                        <input type="text" class="form-control" name="prenom" id="edit_prenom" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Nom *</label>
                        <input type="text" class="form-control" name="nom" id="edit_nom" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Email</label>
                        <input type="email" class="form-control" name="email" id="edit_email">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-sm">Téléphone</label>
                        <input type="text" class="form-control" name="telephone" id="edit_telephone">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label form-label-sm">Statut RSVP (Forcer)</label>
                        <select class="form-select bg-warning-subtle" name="statut_rsvp" id="edit_statut_rsvp">
                            <option value="en_attente">En attente</option>
                            <option value="confirme">Confirmé</option>
                            <option value="refuse">Refusé</option>
                            <option value="peut_etre">Peut-être</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label form-label-sm">Catégorie</label>
                        <input type="text" class="form-control" name="categorie" id="edit_categorie">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label form-label-sm">Côté</label>
                        <select class="form-select" name="cote" id="edit_cote">
                            <option value="neutre">Neutre</option>
                            <option value="marie">Côté marié</option>
                            <option value="mariee">Côté mariée</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label form-label-sm">Places d'office</label>
                        <input type="number" class="form-control" name="nombre_places" id="edit_nombre_places" min="1">
                    </div>

                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal QR code invité -->
<div class="modal fade" id="qrGuestModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-qr-code me-2 text-primary"></i>QR code d'accès</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <h6 class="fw-bold mb-1" id="qrGuestName">Invité</h6>
                <p class="text-muted small mb-3">Présentez ce QR code à l'entrée le jour J.</p>
                <div id="qrGuestCanvas" class="d-flex justify-content-center mb-3"></div>
                <span class="badge bg-light text-dark font-monospace" id="qrGuestCode"></span>
                <div class="mt-3">
                    <a href="#" id="qrGuestDownload" download="invitation-qr.png" class="btn btn-outline-secondary btn-sm rounded-pill">
                        <i class="bi bi-download me-1"></i> Télécharger
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script src="<?= \App\Core\Helpers::asset('js/qrcode.min.js') ?>"></script>
<script>
    function copyInvitation(url, code) {
        let text = "Tu es invité ! Clique ici pour répondre et voir les détails : " + "\n\n" + url + "\nTon code d'accès : " + code;
        navigator.clipboard.writeText(text).then(function() {
            Swal.fire({
                title: 'Lien copié !',
                text: "Vous pouvez maintenant coller ce message dans WhatsApp, SMS, Email.",
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        });
    }

    function showGuestQr(id, name, url, code) {
        $('#qrGuestName').text(name);
        $('#qrGuestCode').text(code);
        let container = document.getElementById('qrGuestCanvas');
        container.innerHTML = '';

        if (typeof QRCode !== 'undefined') {
            new QRCode(container, {
                text: url,
                width: 220,
                height: 220,
                correctLevel: QRCode.CorrectLevel.M
            });

            setTimeout(function() {
                let canvas = container.querySelector('canvas');
                if (canvas) {
                    $('#qrGuestDownload').attr('href', canvas.toDataURL('image/png'));
                }
            }, 150);
        }

        $('#qrGuestModal').modal('show');
    }

    $(document).ready(function() {
        $('.edit-guest').click(function() {
            let data = $(this).data('guest');
            $('#editGuestForm').attr('action', "<?= \App\Core\Helpers::url('admin/guests/') ?>" + data.id + "/update");
            $('#edit_prenom').val(data.prenom);
            $('#edit_nom').val(data.nom);
            $('#edit_email').val(data.email);
            $('#edit_telephone').val(data.telephone);
            $('#edit_statut_rsvp').val(data.statut_rsvp);
            $('#edit_categorie').val(data.categorie);
            $('#edit_cote').val(data.cote || 'neutre');
            $('#edit_nombre_places').val(data.nombre_places);
            
            $('#editGuestModal').modal('show');
        });
    });
</script>
<?php $extraJs = ob_get_clean(); ?>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>

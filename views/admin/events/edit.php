<?php ob_start(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= \App\Core\Helpers::url('admin/events') ?>">Événements</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Paramètres</li>
                </ol>
            </nav>
            <h4 class="mb-0 fw-bold"><?= htmlspecialchars($event->nom) ?></h4>
        </div>
        <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee) ?>" target="_blank" class="btn btn-outline-primary rounded-pill px-4">
            <i class="bi bi-eye me-1"></i> Voir le site public
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <form action="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/update') ?>" method="POST" enctype="multipart/form-data" class="card shadow-sm border-0 mb-4">
            <?= \App\Core\Helpers::csrfField() ?>
            
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0 text-primary">Paramètres généraux</h5>
            </div>
            
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-md-5">
                        <label class="form-label fw-medium">Nom de l'événement <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($event->nom) ?>" required>
                    </div>
                    <div class="col-md-3 mt-3 mt-md-0">
                        <label class="form-label fw-medium">Type</label>
                        <select class="form-select" name="type">
                            <?php foreach (['mariage' => 'Mariage', 'anniversaire' => 'Anniversaire', 'fiancailles' => 'Fiançailles', 'bapteme' => 'Baptême', 'reunion' => 'Réunion', 'autres' => 'Autres'] as $key => $label): ?>
                                <option value="<?= $key ?>" <?= ($event->type ?? 'mariage') === $key ? 'selected' : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mt-3 mt-md-0">
                        <label class="form-label fw-medium">Statut</label>
                        <select class="form-select" name="statut">
                            <option value="brouillon" <?= $event->statut === 'brouillon' ? 'selected' : '' ?>>Brouillon (Caché)</option>
                            <option value="publie" <?= $event->statut === 'publie' ? 'selected' : '' ?>>Publié (En ligne)</option>
                            <option value="archive" <?= $event->statut === 'archive' ? 'selected' : '' ?>>Archivé</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Date & Heure <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" name="date_debut" value="<?= date('Y-m-d\TH:i', strtotime($event->date_debut)) ?>" required>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label fw-medium">Lieu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="lieu" value="<?= htmlspecialchars($event->lieu) ?>" required>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label class="form-label fw-medium">Date de fin</label>
                        <input type="datetime-local" class="form-control" name="date_fin" value="<?= $event->date_fin ? date('Y-m-d\TH:i', strtotime($event->date_fin)) : '' ?>">
                    </div>
                    <div class="col-md-6 mt-3">
                        <label class="form-label fw-medium">Date limite de réponse RSVP</label>
                        <input type="date" class="form-control" name="date_limite_rsvp" value="<?= $event->date_limite_rsvp ? date('Y-m-d', strtotime($event->date_limite_rsvp)) : '' ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Description / Message d'accueil</label>
                    <textarea class="form-control" name="description" rows="4" placeholder="Présentez votre événement à vos invités..."><?= htmlspecialchars($event->description ?? '') ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-medium">ID du lien personnalisé (URL)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><?= BASE_URL ?>/e/</span>
                        <input type="text" class="form-control" name="url_personnalisee" value="<?= htmlspecialchars($event->url_personnalisee) ?>" required>
                    </div>
                    <div class="form-text">Ce lien sera partagé avec vos invités. N'utilisez que des minuscules et des tirets.</div>
                </div>

                <hr class="my-4">
                <h5 class="mb-4 text-primary">Design & personnalisation</h5>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Couleur principale</label>
                        <div class="d-flex align-items-center">
                            <input type="color" class="form-control form-control-color" name="couleur_primaire" value="<?= htmlspecialchars($event->couleur_primaire) ?>" title="Couleur principale">
                        </div>
                    </div>
                    <div class="col-md-4 mt-3 mt-md-0">
                        <label class="form-label fw-medium">Couleur secondaire</label>
                        <div class="d-flex align-items-center">
                            <input type="color" class="form-control form-control-color" name="couleur_secondaire" value="<?= htmlspecialchars($event->couleur_secondaire ?? '#8B6F47') ?>" title="Couleur secondaire">
                        </div>
                    </div>
                    <div class="col-md-4 mt-3 mt-md-0">
                        <label class="form-label fw-medium">Thème</label>
                        <select class="form-select" name="theme">
                            <?php foreach (['elegant' => 'Élégant', 'classique' => 'Classique', 'moderne' => 'Moderne', 'floral' => 'Floral', 'africain' => 'Africain', 'minimaliste' => 'Minimaliste'] as $key => $label): ?>
                                <option value="<?= $key ?>" <?= ($event->theme ?? 'elegant') === $key ? 'selected' : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Police des titres</label>
                        <select class="form-select" name="police_titre">
                            <?php foreach (['Playfair Display', 'Inter', 'Georgia', 'Arial'] as $font): ?>
                                <option value="<?= $font ?>" <?= ($event->police_titre ?? 'Playfair Display') === $font ? 'selected' : '' ?>><?= $font ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label fw-medium">Police du texte</label>
                        <select class="form-select" name="police_texte">
                            <?php foreach (['Inter', 'Arial', 'Georgia', 'Verdana'] as $font): ?>
                                <option value="<?= $font ?>" <?= ($event->police_texte ?? 'Inter') === $font ? 'selected' : '' ?>><?= $font ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Contact le jour J</label>
                        <input type="text" class="form-control" name="contact_urgence" value="<?= htmlspecialchars($event->contact_urgence ?? '') ?>" placeholder="Ex: +33 6 00 00 00 00">
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label fw-medium">Code vestimentaire</label>
                        <input type="text" class="form-control" name="code_vestimentaire" value="<?= htmlspecialchars($event->code_vestimentaire ?? '') ?>" placeholder="Ex: Tenue de soirée">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium d-block">Sections visibles sur le site public</label>
                    <div class="d-flex flex-wrap gap-4">
                        <?php
                        $sections = [
                            'is_programme_visible' => 'Programme',
                            'is_infos_visible' => 'Infos pratiques',
                            'is_galerie_visible' => 'Galerie',
                            'is_rsvp_visible' => 'RSVP',
                        ];
                        foreach ($sections as $field => $label):
                            $checked = !isset($event->$field) || $event->$field;
                        ?>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="<?= $field ?>" id="<?= $field ?>" value="1" <?= $checked ? 'checked' : '' ?>>
                                <label class="form-check-label" for="<?= $field ?>"><?= $label ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium d-flex justify-content-between">
                        <span>Photo de couverture</span>
                        <?php if($event->photo_couverture): ?>
                            <span class="badge bg-success">Image actuelle chargée</span>
                        <?php endif; ?>
                    </label>
                    
                    <?php if($event->photo_couverture): ?>
                        <div class="mb-3">
                            <img src="<?= \App\Core\Helpers::upload($event->photo_couverture) ?>" class="img-thumbnail" style="max-height: 200px; width: 100%; object-fit: cover;">
                        </div>
                    <?php endif; ?>
                    
                    <input type="file" class="form-control" name="photo_couverture" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">Pour la remplacer, sélectionnez un nouveau fichier.</div>
                </div>
            </div>
            
            <div class="card-footer bg-light p-4 border-top-0 rounded-bottom">
                <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
    
    <div class="col-lg-4">
        <!-- Raccourcis pour les autres réglages -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom-0 pt-4">
                <h6 class="fw-bold mb-0">Gestion de l'événement</h6>
            </div>
            <div class="list-group list-group-flush p-2">
                <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests') ?>" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center mb-1">
                    <div class="me-3 p-2 bg-primary-subtle text-primary rounded"><i class="bi bi-people fs-5"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold">Liste d'invités & RSVP</h6>
                        <small class="text-muted">Gérez qui vient</small>
                    </div>
                </a>
                <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/activities') ?>" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center mb-1">
                    <div class="me-3 p-2 bg-success-subtle text-success rounded"><i class="bi bi-list-task fs-5"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold">Programme</h6>
                        <small class="text-muted">Le déroulé de la journée</small>
                    </div>
                </a>
                <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/checkin') ?>" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center">
                    <div class="me-3 p-2 bg-info-subtle text-info rounded"><i class="bi bi-qr-code-scan fs-5"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold">Check-in (Jour J)</h6>
                        <small class="text-muted">Scanner les QR codes</small>
                    </div>
                </a>
                <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/gallery') ?>" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center mb-1">
                    <div class="me-3 p-2 bg-warning-subtle text-warning rounded"><i class="bi bi-images fs-5"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold">Galerie Photos</h6>
                        <small class="text-muted">Albums et souvenirs</small>
                    </div>
                </a>
                <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guestbook') ?>" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center mb-1">
                    <div class="me-3 p-2 bg-danger-subtle text-danger rounded"><i class="bi bi-chat-heart fs-5"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold">Livre d'or</h6>
                        <small class="text-muted">Modérer les messages</small>
                    </div>
                </a>
                <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/rsvp') ?>" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center">
                    <div class="me-3 p-2 bg-secondary-subtle text-secondary rounded"><i class="bi bi-sliders fs-5"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold">Configuration RSVP</h6>
                        <small class="text-muted">Date limite et options</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>

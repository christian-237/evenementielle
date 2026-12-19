<?php ob_start(); ?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= \App\Core\Helpers::url('admin/events') ?>">Événements</a></li>
                <li class="breadcrumb-item active" aria-current="page">Configuration RSVP</li>
            </ol>
        </nav>
        <h4 class="mb-0 fw-bold">Paramétrage du Formulaire RSVP</h4>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <form action="<?= \App\Core\Helpers::url('admin/rsvp/' . $event->id . '/update') ?>" method="POST" class="card shadow-sm border-0 mb-4">
            <?= \App\Core\Helpers::csrfField() ?>
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Préférences d'inscription</h5>
                
                <div class="mb-4">
                    <label class="form-label fw-medium">Date limite de réponse (RSVP)</label>
                    <input type="date" class="form-control" name="date_limite_rsvp" value="<?= $event->date_limite_rsvp ? date('Y-m-d', strtotime($event->date_limite_rsvp)) : '' ?>">
                    <div class="form-text">Passé cette date, les invités verront un message indiquant que les inscriptions sont closes.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Message d'accueil du formulaire</label>
                    <textarea class="form-control" name="rsvp_message" rows="2" placeholder="Ex: Merci de confirmer votre présence avant le 1er septembre."><?= htmlspecialchars($settings['rsvp_message'] ?? '') ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Message lorsque les réponses sont closes</label>
                    <textarea class="form-control" name="rsvp_closed_message" rows="2" placeholder="Ex: Les réponses sont closes. Contactez-nous au 06..."><?= htmlspecialchars($settings['rsvp_closed_message'] ?? '') ?></textarea>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="allow_modif" name="allow_rsvp_edit" value="1" <?= (!isset($settings['allow_rsvp_edit']) || $settings['allow_rsvp_edit']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="allow_modif">Autoriser les invités à modifier leur réponse</label>
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="fw-bold mb-3">Champs du formulaire</h6>

                <div class="row g-2 mb-3">
                    <?php
                    $fields = [
                        'ask_menu' => 'Menu',
                        'ask_allergie' => 'Allergies / régimes',
                        'ask_hebergement' => 'Hébergement',
                        'ask_transport' => 'Transport / navette',
                    ];
                    foreach ($fields as $field => $label):
                        $checked = !isset($settings[$field]) || $settings[$field];
                    ?>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="<?= $field ?>" name="<?= $field ?>" value="1" <?= $checked ? 'checked' : '' ?>>
                                <label class="form-check-label" for="<?= $field ?>"><?= $label ?></label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mb-2">
                    <label class="form-label fw-medium">Options de menu (une par ligne)</label>
                    <?php
                    $menus = !empty($settings['menus']) ? $settings['menus'] : ['Standard', 'Végétarien', 'Végan', 'Sans porc'];
                    ?>
                    <textarea class="form-control" name="menus" rows="3" placeholder="Standard&#10;Végétarien"><?= htmlspecialchars(implode("\n", $menus)) ?></textarea>
                </div>
            </div>
            
            <div class="card-footer bg-light p-3 text-end border-top-0 rounded-bottom">
                <button type="submit" class="btn btn-primary px-4">Enregistrer les paramètres</button>
            </div>
        </form>
    </div>
    
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body p-4 text-center">
                <div class="icon-circle bg-white text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; font-size: 2rem; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                    <i class="bi bi-qr-code"></i>
                </div>
                <h5 class="fw-bold">Le parcours invité</h5>
                <p class="text-muted small">Voici comment vos invités répondent à l'invitation :</p>
                
                <ol class="text-start text-muted mt-4 fs-6">
                    <li class="mb-3">L'invité reçoit son code d'invitation (par SMS, WhatsApp, etc).</li>
                    <li class="mb-3">Il se rend sur <strong><?= BASE_URL ?>/invitation/[SON-CODE]</strong> ou sur votre page événement rubrique "RSVP".</li>
                    <li class="mb-3">Il renseigne s'il vient ou non, et précise le nombre de places utilisées.</li>
                    <li>S'il modifie d'avis avant la date limite, il peut retourner sur son lien pour changer son statut.</li>
                </ol>
                
                <hr>
                
                <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests') ?>" class="btn btn-outline-primary rounded-pill w-100 mt-2">
                    Voir la liste des réponses
                </a>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>

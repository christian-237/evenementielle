<?php ob_start(); ?>

<style>
    .rsvp-page {
        min-height: 100vh;
        background-color: #f7f9fa;
        display: flex;
        flex-direction: column;
        <?php if($event->photo_couverture): ?>
        background-image: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.95)), url('<?= \App\Core\Helpers::upload($event->photo_couverture) ?>');
        background-size: cover;
        background-attachment: fixed;
        <?php endif; ?>
    }
    .rsvp-container {
        max-width: 700px;
        margin: 40px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .rsvp-header {
        background-color: var(--event-primary);
        color: white;
        padding: 40px 30px;
        text-align: center;
        border-bottom: 5px solid var(--event-secondary);
    }
    .rsvp-body { padding: 40px 30px; }
    .radio-card {
        border: 2px solid #eee;
        border-radius: 8px;
        padding: 15px;
        cursor: pointer;
        transition: all 0.2s;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .radio-card:hover { border-color: #ddd; background: #f8f9fa; }
    .radio-card input[type="radio"] { display: none; }
    .radio-card input[type="radio"]:checked + .radio-content { color: var(--event-primary); }
    .active-card {
        border-color: var(--event-primary) !important;
        background-color: rgba(212, 165, 116, 0.08) !important;
    }
    .icon-large { font-size: 2.5rem; margin-bottom: 10px; }
    .step-section { display: none; }
    .step-section.active { display: block; animation: fadeIn 0.5s; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .qr-box { border: 1px dashed #ddd; border-radius: 12px; padding: 16px; background: #fafafa; }
    .qr-box canvas, .qr-box img { max-width: 140px; height: auto !important; }
</style>

<div class="rsvp-page">
    <div class="container flex-grow-1 d-flex flex-column justify-content-center">
        <div class="rsvp-container w-100">
            <div class="rsvp-header">
                <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee) ?>" class="text-white text-decoration-none d-inline-block mb-3">
                    <i class="bi bi-arrow-left"></i> Retour au site
                </a>
                <h2 class="fw-bold mb-2 font-title" style="color: white;"><?= htmlspecialchars($event->nom) ?></h2>
                <p class="mb-0 text-white-50"><?= \App\Core\Helpers::formatDate($event->date_debut, 'long') ?> • <?= htmlspecialchars($event->lieu) ?></p>
            </div>

            <div class="rsvp-body">
                <div class="text-center mb-5">
                    <h4 class="mb-3">Bonjour <?= htmlspecialchars($guest->prenom) ?> !</h4>
                    <?php if (!empty($settings['rsvp_message'])): ?>
                        <p class="text-muted"><?= nl2br(htmlspecialchars($settings['rsvp_message'])) ?></p>
                    <?php else: ?>
                        <p class="text-muted">Merci de confirmer votre présence avant le <?= $event->date_limite_rsvp ? \App\Core\Helpers::formatDate($event->date_limite_rsvp, 'short') : 'jour J' ?>.</p>
                    <?php endif; ?>
                </div>

                <?php if ($rsvpClosed): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-lock-fill text-warning" style="font-size: 3.5rem;"></i>
                        <h3 class="mt-3">Les réponses sont closes</h3>
                        <p class="text-muted mb-0">
                            <?= !empty($settings['rsvp_closed_message']) ? nl2br(htmlspecialchars($settings['rsvp_closed_message'])) : 'La date limite de réponse est dépassée. Contactez directement les organisateurs pour toute modification.' ?>
                        </p>
                        <div class="mt-4">
                            <?= \App\Core\Helpers::rsvpBadge($guest->statut_rsvp) ?>
                        </div>
                    </div>
                <?php else: ?>
                <form id="rsvpForm" action="<?= \App\Core\Helpers::url('rsvp/process') ?>" method="POST">
                    <?= \App\Core\Helpers::csrfField() ?>
                    <input type="hidden" name="guest_id" value="<?= $guest->id ?>">
                    <input type="hidden" name="code" value="<?= htmlspecialchars($guest->code_invitation) ?>">

                    <div id="step-1" class="step-section active">
                        <h5 class="text-center mb-4"><i class="bi bi-question-circle text-primary-event me-2"></i> Serez-vous des nôtres ?</h5>

                        <div class="row g-3 justify-content-center mb-4">
                            <div class="col-sm-4">
                                <label class="radio-card w-100 <?= $guest->statut_rsvp === 'confirme' ? 'active-card' : '' ?>" id="card-present">
                                    <input type="radio" name="statut_rsvp" value="confirme" <?= $guest->statut_rsvp === 'confirme' ? 'checked' : '' ?> required>
                                    <div class="radio-content">
                                        <i class="bi bi-emoji-smile icon-large d-block"></i>
                                        <h6 class="fw-bold mb-0">Oui, avec joie !</h6>
                                    </div>
                                </label>
                            </div>
                            <div class="col-sm-4">
                                <label class="radio-card w-100 <?= $guest->statut_rsvp === 'refuse' ? 'active-card' : '' ?>" id="card-absent">
                                    <input type="radio" name="statut_rsvp" value="refuse" <?= $guest->statut_rsvp === 'refuse' ? 'checked' : '' ?>>
                                    <div class="radio-content">
                                        <i class="bi bi-emoji-frown icon-large d-block"></i>
                                        <h6 class="fw-bold mb-0">Non, désolé(e)</h6>
                                    </div>
                                </label>
                            </div>
                            <div class="col-sm-4">
                                <label class="radio-card w-100 <?= $guest->statut_rsvp === 'peut_etre' ? 'active-card' : '' ?>" id="card-maybe">
                                    <input type="radio" name="statut_rsvp" value="peut_etre" <?= $guest->statut_rsvp === 'peut_etre' ? 'checked' : '' ?>>
                                    <div class="radio-content">
                                        <i class="bi bi-emoji-neutral icon-large d-block"></i>
                                        <h6 class="fw-bold mb-0">Peut-être</h6>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="step-details" class="step-section pb-4 border-bottom mb-4">
                        <h5 class="mb-4 text-center"><i class="bi bi-people text-primary-event me-2"></i> Combien serez-vous ?</h5>
                        <?php
                        $maxPlaces = (int)$guest->nombre_places;
                        $defaultPlaces = (int)($existingRsvpData['nombre_personnes'] ?? 1);
                        if ($defaultPlaces < 1) $defaultPlaces = 1;
                        if ($defaultPlaces > $maxPlaces) $defaultPlaces = $maxPlaces;
                        ?>
                        <div class="d-flex justify-content-center align-items-center mb-3">
                            <button type="button" class="btn btn-outline-secondary rounded-circle" id="btn-minus" style="width: 45px; height: 45px;"><i class="bi bi-dash fs-4"></i></button>
                            <input type="number" name="personnes_presentes" id="input-persons" class="form-control text-center fs-3 fw-bold border-0 mx-3" style="width: 80px;" value="<?= $defaultPlaces ?>" min="1" max="<?= $maxPlaces ?>" readonly>
                            <button type="button" class="btn btn-outline-secondary rounded-circle" id="btn-plus" style="width: 45px; height: 45px;"><i class="bi bi-plus fs-4"></i></button>
                        </div>
                        <div class="text-center text-muted small">
                            L'invitation est valable pour <strong><?= $maxPlaces ?> personne(s) maximum</strong>.
                        </div>
                    </div>

                    <div id="step-preferences" class="step-section pb-4">
                        <h5 class="mb-4 text-center"><i class="bi bi-cup-hot text-primary-event me-2"></i> Vos préférences</h5>

                        <?php if (!isset($settings['ask_menu']) || $settings['ask_menu']): ?>
                        <div class="mb-3">
                            <label class="form-label">Menu souhaité</label>
                            <?php
                            $menus = !empty($settings['menus']) ? $settings['menus'] : ['Standard', 'Végétarien', 'Végan', 'Sans porc'];
                            $selectedMenu = $existingRsvpData['menu'] ?? '';
                            ?>
                            <select class="form-select" name="menu">
                                <option value="">-- Choisir --</option>
                                <?php foreach ($menus as $menu): ?>
                                    <option value="<?= htmlspecialchars($menu) ?>" <?= $selectedMenu === $menu ? 'selected' : '' ?>><?= htmlspecialchars($menu) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>

                        <?php if (!isset($settings['ask_allergie']) || $settings['ask_allergie']): ?>
                        <div class="mb-3">
                            <label class="form-label">Allergies / régimes particuliers</label>
                            <input type="text" class="form-control" name="allergie" maxlength="255" placeholder="Ex: arachides, sans gluten..." value="<?= htmlspecialchars($existingRsvpData['allergie'] ?? '') ?>">
                        </div>
                        <?php endif; ?>

                        <?php if (!isset($settings['ask_hebergement']) || $settings['ask_hebergement']): ?>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="hebergement" id="hebergement" value="1" <?= !empty($existingRsvpData['besoin_hebergement']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="hebergement">J'ai besoin d'un hébergement</label>
                        </div>
                        <?php endif; ?>

                        <?php if (!isset($settings['ask_transport']) || $settings['ask_transport']): ?>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="transport" id="transport" value="1" <?= !empty($existingRsvpData['besoin_transport']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="transport">J'ai besoin d'une navette / transport</label>
                        </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">Un petit mot pour les organisateurs</label>
                            <textarea class="form-control" name="message" rows="3" maxlength="1000" placeholder="Facultatif..."><?= htmlspecialchars($existingRsvpData['message'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div id="step-success" class="step-section text-center py-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                        <h3 class="mt-3 text-success">Réponse enregistrée !</h3>
                        <p class="text-muted message-success"></p>
                    </div>

                    <div id="action-buttons" class="text-center mt-4 pt-3">
                        <button type="button" id="btn-submit" class="btn-event btn-lg px-5 shadow-sm">Confirmer ma réponse</button>
                    </div>
                </form>
                <?php endif; ?>

                <!-- QR code d'accès -->
                <div class="qr-box mt-4 d-flex align-items-center gap-3 flex-wrap">
                    <div id="qrcode"></div>
                    <div>
                        <h6 class="fw-bold mb-1"><i class="bi bi-qr-code me-1"></i>Votre QR code d'accès</h6>
                        <p class="text-muted small mb-1">Présentez-le à l'entrée le jour J pour un check-in rapide.</p>
                        <span class="badge bg-light text-dark font-monospace"><?= htmlspecialchars($guest->code_invitation) ?></span>
                    </div>
                </div>
            </div>

            <div class="bg-light p-3 text-center small text-muted">
                <?php if (!isset($settings['allow_rsvp_edit']) || $settings['allow_rsvp_edit']): ?>
                    Vous pourrez modifier votre réponse jusqu'au <?= $event->date_limite_rsvp ? \App\Core\Helpers::formatDate($event->date_limite_rsvp, 'short') : 'jour de l\'événement' ?>.
                <?php else: ?>
                    La modification des réponses est désactivée. Contactez les organisateurs si besoin.
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script src="<?= \App\Core\Helpers::asset('js/qrcode.min.js') ?>"></script>
<script>
    $(document).ready(function() {
        // QR code
        if (document.getElementById('qrcode') && typeof QRCode !== 'undefined') {
            new QRCode(document.getElementById('qrcode'), {
                text: "<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . BASE_URL . '/invitation/' . $guest->code_invitation ?>",
                width: 140,
                height: 140,
                correctLevel: QRCode.CorrectLevel.M
            });
        }

        // Init state
        checkState();

        $('.radio-card input[type="radio"]').change(function() {
            $('.radio-card').removeClass('active-card');
            $(this).closest('.radio-card').addClass('active-card');
            checkState();
        });

        function checkState() {
            let val = $('input[name="statut_rsvp"]:checked').val();
            if (val === 'confirme') {
                $('#step-details').addClass('active');
                $('#step-preferences').addClass('active');
            } else {
                $('#step-details').removeClass('active');
                $('#step-preferences').removeClass('active');
            }
        }

        // Counter
        let max = <?= (int)$guest->nombre_places ?>;
        let min = 1;
        $('#btn-minus').click(function() {
            let val = parseInt($('#input-persons').val());
            if (val > min) $('#input-persons').val(val - 1);
        });
        $('#btn-plus').click(function() {
            let val = parseInt($('#input-persons').val());
            if (val < max) $('#input-persons').val(val + 1);
        });

        // Submit AJAX
        $('#btn-submit').click(function(e) {
            e.preventDefault();

            let val = $('input[name="statut_rsvp"]:checked').val();
            if (!val) {
                Swal.fire({icon: 'warning', title: 'Oups', text: 'Veuillez choisir une réponse.'});
                return;
            }

            let formData = $('#rsvpForm').serialize();

            $.ajax({
                url: $('#rsvpForm').attr('action'),
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        $('#step-1, #step-details, #step-preferences, #action-buttons, .rsvp-body > .text-center').slideUp();
                        $('#step-success .message-success').text(res.message);
                        $('#step-success').fadeIn();
                    } else {
                        Swal.fire({icon: 'error', title: 'Erreur', text: res.message});
                    }
                },
                error: function(xhr) {
                    let message = "Impossible d'enregistrer la réponse. Veuillez réessayer.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    Swal.fire({icon: 'error', title: 'Erreur', text: message});
                }
            });
        });
    });
</script>
<?php $extraJs = ob_get_clean(); ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/public.php';
?>

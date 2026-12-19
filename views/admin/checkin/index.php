<?php ob_start(); ?>

<style>
    .checkin-search {
        max-width: 500px;
    }
    .checkin-search .form-control {
        border-radius: 50px;
        padding: 12px 20px 12px 50px;
        font-size: 1.1rem;
        border: 2px solid #e9ecef;
        transition: all 0.3s;
    }
    .checkin-search .form-control:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.2rem rgba(13,110,253,.15);
    }
    .checkin-search .search-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #adb5bd;
        font-size: 1.2rem;
    }

    .guest-checkin-card {
        transition: all 0.3s ease;
        cursor: pointer;
        border: 2px solid transparent !important;
    }
    .guest-checkin-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
    .guest-checkin-card.checked-in {
        border-color: #198754 !important;
        background: linear-gradient(135deg, #f0fff4 0%, #ffffff 100%) !important;
    }
    .guest-checkin-card.checked-in .checkin-indicator {
        background: #198754;
        color: white;
    }

    .checkin-indicator {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        background: #e9ecef;
        color: #adb5bd;
        transition: all 0.3s;
        flex-shrink: 0;
    }

    .stat-card-checkin {
        border-radius: 16px;
        overflow: hidden;
        position: relative;
    }
    .stat-card-checkin .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        line-height: 1;
    }

    .progress-checkin {
        height: 8px;
        border-radius: 4px;
        background: rgba(0,0,0,0.08);
    }
    .progress-checkin .progress-bar {
        border-radius: 4px;
        transition: width 0.6s ease;
    }

    .pulse-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #198754;
        display: inline-block;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(25,135,84,0.5); }
        70% { box-shadow: 0 0 0 8px rgba(25,135,84,0); }
        100% { box-shadow: 0 0 0 0 rgba(25,135,84,0); }
    }

    .checkin-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
    }
</style>

<!-- En-tête avec stats -->
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">
                <span class="pulse-dot me-2"></span>
                Check-in — Jour J
            </h4>
            <p class="text-muted mb-0">Marquez la présence de vos invités en temps réel.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests') ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-people me-1"></i> Liste invités
            </a>
        </div>
    </div>
</div>

<!-- Statistiques check-in -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm stat-card-checkin h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small text-muted fw-semibold text-uppercase">Présents</span>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3" id="badge-presents"><?= $stats['presents'] ?> / <?= $stats['total'] ?></span>
                </div>
                <div class="stat-number text-success" id="stat-presents"><?= $stats['presents'] ?></div>
                <div class="progress progress-checkin mt-3">
                    <div class="progress-bar bg-success" id="progress-presents" style="width: <?= $stats['total'] > 0 ? round(($stats['presents'] / $stats['total']) * 100) : 0 ?>%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm stat-card-checkin h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small text-muted fw-semibold text-uppercase">Confirmés</span>
                    <i class="bi bi-check2-all text-primary fs-5"></i>
                </div>
                <div class="stat-number text-primary" id="stat-confirmes"><?= $stats['confirmes'] ?></div>
                <div class="small text-muted mt-2">ayant répondu oui</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm stat-card-checkin h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small text-muted fw-semibold text-uppercase">Attendus</span>
                    <i class="bi bi-hourglass-split text-warning fs-5"></i>
                </div>
                <div class="stat-number text-warning" id="stat-absents"><?= $stats['absents'] ?></div>
                <div class="small text-muted mt-2">confirmés non arrivés</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm stat-card-checkin h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small text-muted fw-semibold text-uppercase">Taux</span>
                    <i class="bi bi-graph-up-arrow text-info fs-5"></i>
                </div>
                <div class="stat-number text-info" id="stat-taux">
                    <?= $stats['total'] > 0 ? round(($stats['presents'] / $stats['total']) * 100) : 0 ?>%
                </div>
                <div class="small text-muted mt-2">de présence</div>
            </div>
        </div>
    </div>
</div>

<!-- Barre de recherche -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-4 d-flex justify-content-center">
        <div class="checkin-search position-relative w-100" style="max-width:550px;">
            <i class="bi bi-search search-icon"></i>
            <input type="text" class="form-control" id="searchGuest" placeholder="Rechercher par nom, prénom ou code invitation..." autocomplete="off">
        </div>
    </div>
</div>

<!-- Liste des invités -->
<div class="row g-3" id="guestList">
    <?php foreach ($guests as $guest): ?>
        <div class="col-md-6 col-lg-4 guest-item"
            data-name="<?= strtolower($guest->prenom . ' ' . $guest->nom) ?>"
            data-code="<?= strtolower($guest->code_invitation) ?>">
            <div class="card border-0 shadow-sm guest-checkin-card <?= $guest->is_present ? 'checked-in' : '' ?>"
                data-guest-id="<?= $guest->id ?>"
                id="guest-card-<?= $guest->id ?>">
                <div class="card-body d-flex align-items-center gap-3 p-3">

                    <!-- Indicateur -->
                    <div class="checkin-indicator <?= $guest->is_present ? '' : '' ?>"
                        id="indicator-<?= $guest->id ?>">
                        <?php if ($guest->is_present): ?>
                            <i class="bi bi-check-lg"></i>
                        <?php else: ?>
                            <i class="bi bi-person"></i>
                        <?php endif; ?>
                    </div>

                    <!-- Infos -->
                    <div class="flex-grow-1 min-width-0">
                        <div class="fw-bold text-truncate"><?= htmlspecialchars($guest->prenom . ' ' . $guest->nom) ?></div>
                        <div class="d-flex gap-2 align-items-center flex-wrap">
                            <span class="badge bg-light text-dark font-monospace small"><?= $guest->code_invitation ?></span>
                            <?= \App\Core\Helpers::rsvpBadge($guest->statut_rsvp) ?>
                            <?php if ($guest->nombre_places > 1): ?>
                                <span class="badge bg-info bg-opacity-10 text-info"><?= $guest->nombre_places ?> pers</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Bouton toggle -->
                    <button class="btn btn-sm rounded-pill px-3 btn-checkin <?= $guest->is_present ? 'btn-outline-success' : 'btn-success' ?>"
                        data-guest-id="<?= $guest->id ?>"
                        id="btn-<?= $guest->id ?>">
                        <?php if ($guest->is_present): ?>
                            <i class="bi bi-x-lg me-1"></i>Annuler
                        <?php else: ?>
                            <i class="bi bi-check-lg me-1"></i>Arrivé
                        <?php endif; ?>
                    </button>

                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if (empty($guests)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-people fs-1 text-muted opacity-50 mb-3 d-block"></i>
            <h5 class="text-muted">Aucun invité pour cet événement</h5>
            <p class="text-muted mb-4">Ajoutez d'abord des invités à votre événement.</p>
            <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests') ?>" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-person-plus me-1"></i> Gérer les invités
            </a>
        </div>
    </div>
<?php endif; ?>

<!-- Toast de confirmation -->
<div id="checkinToast" class="checkin-toast" style="display:none;">
    <div class="alert shadow-lg border-0 d-flex align-items-center gap-2 mb-0" id="toastContent">
    </div>
</div>

<?php ob_start(); ?>
<script>
$(document).ready(function() {
    const csrfToken = '<?= \App\Core\Helpers::csrfToken() ?>';
    const totalGuests = <?= $stats['total'] ?>;

    // Recherche en temps réel
    $('#searchGuest').on('input', function() {
        let query = $(this).val().toLowerCase().trim();
        $('.guest-item').each(function() {
            let name = $(this).data('name');
            let code = $(this).data('code');
            if (name.indexOf(query) !== -1 || code.indexOf(query) !== -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Toggle check-in via AJAX
    $(document).on('click', '.btn-checkin', function(e) {
        e.stopPropagation();
        let btn = $(this);
        let guestId = btn.data('guest-id');
        btn.prop('disabled', true);

        $.ajax({
            url: '<?= \App\Core\Helpers::url('admin/checkin/') ?>' + guestId + '/toggle',
            method: 'POST',
            data: { _csrf_token: csrfToken },
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(res) {
                if (res.success) {
                    let card = $('#guest-card-' + guestId);
                    let indicator = $('#indicator-' + guestId);

                    if (res.is_present) {
                        card.addClass('checked-in');
                        indicator.html('<i class="bi bi-check-lg"></i>');
                        btn.removeClass('btn-success').addClass('btn-outline-success');
                        btn.html('<i class="bi bi-x-lg me-1"></i>Annuler');
                        showToast('success', '<i class="bi bi-check-circle-fill me-2"></i><strong>' + res.guest_name + '</strong> est arrivé(e) !');
                    } else {
                        card.removeClass('checked-in');
                        indicator.html('<i class="bi bi-person"></i>');
                        btn.removeClass('btn-outline-success').addClass('btn-success');
                        btn.html('<i class="bi bi-check-lg me-1"></i>Arrivé');
                        showToast('warning', '<i class="bi bi-arrow-counterclockwise me-2"></i>Check-in annulé pour <strong>' + res.guest_name + '</strong>');
                    }

                    // Update stats
                    let s = res.stats;
                    $('#stat-presents').text(s.presents);
                    $('#badge-presents').text(s.presents + ' / ' + s.total);
                    let pct = s.total > 0 ? Math.round((s.presents / s.total) * 100) : 0;
                    $('#progress-presents').css('width', pct + '%');
                    $('#stat-taux').text(pct + '%');
                    let absents = s.confirmes - s.presents;
                    $('#stat-absents').text(absents > 0 ? absents : 0);
                }
                btn.prop('disabled', false);
            },
            error: function() {
                showToast('danger', '<i class="bi bi-exclamation-triangle me-2"></i>Erreur de connexion. Réessayez.');
                btn.prop('disabled', false);
            }
        });
    });

    // On peut aussi cliquer sur la carte entière
    $(document).on('click', '.guest-checkin-card', function(e) {
        if (!$(e.target).closest('.btn-checkin').length) {
            $(this).find('.btn-checkin').click();
        }
    });

    function showToast(type, message) {
        let toast = $('#checkinToast');
        let content = $('#toastContent');
        content.attr('class', 'alert shadow-lg border-0 d-flex align-items-center gap-2 mb-0 alert-' + type);
        content.html(message);
        toast.stop(true, true).fadeIn(200);
        setTimeout(function() { toast.fadeOut(400); }, 2500);
    }
});
</script>
<?php $extraJs = ob_get_clean(); ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>

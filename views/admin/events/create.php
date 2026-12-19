<?php ob_start(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= \App\Core\Helpers::url('admin/events') ?>">Événements</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nouveau</li>
                </ol>
            </nav>
            <h4 class="mb-0 fw-bold">Créer un événement</h4>
        </div>
        <a href="<?= \App\Core\Helpers::url('admin/events') ?>" class="btn btn-light rounded-pill px-4">
            Annuler
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <form action="<?= \App\Core\Helpers::url('admin/events/store') ?>" method="POST" enctype="multipart/form-data" class="card shadow-sm border-0">
            <?= \App\Core\Helpers::csrfField() ?>
            
            <div class="card-body p-4">
                <h5 class="mb-4 text-primary">Informations de base</h5>
                
                <div class="row mb-4">
                    <div class="col-md-8">
                        <label class="form-label fw-medium">Nom de l'événement <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" name="nom" required placeholder="Ex: Mariage de Sarah & Marc">
                    </div>
                    <div class="col-md-4 mt-3 mt-md-0">
                        <label class="form-label fw-medium">Type <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg" name="type" required>
                            <option value="mariage">Mariage</option>
                            <option value="anniversaire">Anniversaire</option>
                            <option value="fiancailles">Fiançailles</option>
                            <option value="bapteme">Baptême</option>
                            <option value="reunion">Réunion de famille</option>
                            <option value="autres">Autres</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Date & Heure <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" name="date_debut" required>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label fw-medium">Lieu (Ville ou Nom du lieu) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="lieu" required placeholder="Ex: Château de Versailles">
                    </div>
                    <div class="col-md-6 mt-3">
                        <label class="form-label fw-medium">Date de fin</label>
                        <input type="datetime-local" class="form-control" name="date_fin">
                    </div>
                    <div class="col-md-6 mt-3">
                        <label class="form-label fw-medium">Date limite de réponse RSVP</label>
                        <input type="date" class="form-control" name="date_limite_rsvp">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Description / Message d'accueil</label>
                    <textarea class="form-control" name="description" rows="3" placeholder="Présentez votre événement à vos invités..."></textarea>
                </div>

                <hr class="my-4">
                <h5 class="mb-4 text-primary">Design & Personnalisation</h5>

                <div class="mb-4">
                    <label class="form-label fw-medium d-block mb-3">Thème prédéfini</label>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="card h-100 border-2 cursor-pointer theme-select active">
                                <input type="radio" name="theme" value="elegant" checked class="d-none">
                                <div class="card-body text-center p-3">
                                    <div class="rounded-pill d-inline-block p-1 mb-2" style="background: linear-gradient(135deg, #D4A574 50%, #8B6F47 50%); width:40px;height:40px;"></div>
                                    <h6 class="mb-0">Élégant</h6>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-4">
                            <label class="card h-100 border cursor-pointer theme-select">
                                <input type="radio" name="theme" value="classique" class="d-none">
                                <div class="card-body text-center p-3">
                                    <div class="rounded-pill d-inline-block p-1 mb-2" style="background: linear-gradient(135deg, #2C3E50 50%, #E74C3C 50%); width:40px;height:40px;"></div>
                                    <h6 class="mb-0">Classique</h6>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-4">
                            <label class="card h-100 border cursor-pointer theme-select">
                                <input type="radio" name="theme" value="floral" class="d-none">
                                <div class="card-body text-center p-3">
                                    <div class="rounded-pill d-inline-block p-1 mb-2" style="background: linear-gradient(135deg, #27AE60 50%, #2ECC71 50%); width:40px;height:40px;"></div>
                                    <h6 class="mb-0">Floral</h6>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Photo de couverture</label>
                    <div class="input-group">
                        <input type="file" class="form-control" name="photo_couverture" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="form-text">Formats recommandés : paysage (ex: 1920x1080), JPG, PNG, WebP (Max: 5Mo)</div>
                </div>

            </div>
            
            <div class="card-footer bg-light p-4 text-end border-top-0 rounded-bottom">
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-medium shadow-sm">Créer l'événement</button>
            </div>
        </form>
    </div>
    
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card shadow-sm border-0 border-top border-4 border-warning bg-light">
            <div class="card-body">
                <h5 class="fw-bold"><i class="bi bi-lightbulb text-warning me-2"></i>Conseil</h5>
                <p class="mb-0 text-muted small">Vous pourrez personnaliser davantage votre événement (couleurs, logo, URL, options) après sa création, depuis les paramètres.</p>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    $(document).ready(function() {
        $('.theme-select').on('click', function() {
            $('.theme-select').removeClass('border-2 active shadow-sm border-primary').addClass('border');
            $(this).addClass('border-2 active shadow-sm border-primary').removeClass('border');
        });
    });
</script>
<style>
    .cursor-pointer { cursor: pointer; transition: all 0.2s; }
    .theme-select:hover { transform: translateY(-2px); }
</style>
<?php $extraJs = ob_get_clean(); ?>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>

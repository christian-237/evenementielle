<?php ob_start(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= \App\Core\Helpers::url('admin/events') ?>">Événements</a></li>
                    <li class="breadcrumb-item"><a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests') ?>">Invités</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Importer</li>
                </ol>
            </nav>
            <h4 class="mb-0 fw-bold">Importer une liste d'invités</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <?php if (!empty($importSuccessCount)): ?>
            <div class="alert alert-warning border-0">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong><?= (int)$importSuccessCount ?> invité(s)</strong> importé(s), mais certaines lignes ont été ignorées :
            </div>
        <?php elseif (!empty($importErrors)): ?>
            <div class="alert alert-danger border-0">
                <i class="bi bi-x-circle me-2"></i> Aucune ligne n'a pu être importée :
            </div>
        <?php endif; ?>

        <?php if (!empty($importErrors)): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Détail des erreurs</h6>
                    <ul class="mb-0 small text-danger">
                        <?php foreach ($importErrors as $error): ?>
                            <li><?= htmlspecialchars(is_array($error) ? implode(' - ', $error) : $error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4 text-center border-bottom">
                <i class="bi bi-file-earmark-spreadsheet text-success mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 class="fw-bold">Envoyer votre fichier CSV</h5>
                <p class="text-muted small mb-0">Un code secret unique sera automatiquement généré pour chaque invité importé.</p>
            </div>
            <form action="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/guests/import') ?>" method="POST" enctype="multipart/form-data" class="p-4">
                <?= \App\Core\Helpers::csrfField() ?>
                <div class="mb-4">
                    <label class="form-label fw-medium">Fichier (.csv) <span class="text-danger">*</span></label>
                    <input class="form-control" type="file" name="csv_file" accept=".csv" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-medium">Importer la liste</button>
            </form>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 border-top border-4 border-info">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-info me-2"></i>Format requis (Modèle)</h5>
                <p class="text-muted small">Votre fichier CSV doit être encodé en UTF-8, utiliser le point-virgule (;) comme séparateur de colonnes, et comprendre les en-têtes suivants sur la première ligne :</p>
                
                <div class="p-3 bg-light rounded text-monospace small mb-3 overflow-auto">
                    <code>
                    nom;prenom;email;telephone;categorie;cote;nombre_places<br>
                    Dupont;Marie;marie@mail.com;06000000;famille;mariee;2<br>
                    Martin;Jean;;;ami;neutre;1
                    </code>
                </div>
                
                <ul class="text-muted small list-unstyled">
                    <li><i class="bi bi-check2 text-success me-1"></i> <strong>nom</strong> & <strong>prenom</strong> sont obligatoires.</li>
                    <li><i class="bi bi-check2 text-success me-1"></i> <strong>email</strong> et <strong>telephone</strong> sont facultatifs mais parfaits pour l'envoi.</li>
                    <li><i class="bi bi-check2 text-success me-1"></i> <strong>nombre_places</strong> (par défaut 1 si vide).</li>
                    <li><i class="bi bi-check2 text-success me-1"></i> <strong>categorie</strong> (ex: ami, famille - par défaut 'ami' si vide).</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>

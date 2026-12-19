<?php ob_start(); ?>

<style>
    .gallery-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        aspect-ratio: 1;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s;
    }
    .gallery-item:hover {
        transform: translateY(-5px);
    }
    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .gallery-actions {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        opacity: 0;
        transition: opacity 0.3s;
    }
    .gallery-item:hover .gallery-actions {
        opacity: 1;
    }
    .gallery-label {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        padding: 20px 15px 10px;
        color: white;
    }
    
    .upload-zone {
        border: 2px dashed #dee2e6;
        border-radius: 12px;
        background: #f8f9fa;
        text-align: center;
        padding: 40px 20px;
        cursor: pointer;
        transition: border-color 0.3s, background 0.3s;
    }
    .upload-zone:hover {
        border-color: var(--bs-primary);
        background: #f1f8ff;
    }
</style>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-bold">Galerie Photos</h4>
            <p class="text-muted mb-0">Centralisez et organisez les photos de votre événement.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee . '/galerie') ?>" target="_blank" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-box-arrow-up-right me-1"></i> Vue Publique
            </a>
            <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-cloud-arrow-up me-1"></i> Ajouter des photos
            </button>
        </div>
    </div>
</div>

<!-- Filtres Albums -->
<?php if (!empty($albums)): ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-2 d-flex flex-wrap gap-2">
        <a href="<?= \App\Core\Helpers::url('admin/events/' . $event->id . '/gallery') ?>" class="btn rounded-pill px-3 <?= empty($currentAlbum) ? 'btn-primary' : 'btn-light text-muted' ?>">
            Tous les albums
        </a>
        <?php foreach ($albums as $album): ?>
            <a href="?album=<?= urlencode($album) ?>" class="btn rounded-pill px-3 <?= $currentAlbum === $album ? 'btn-primary' : 'btn-light text-muted' ?>">
                <?= htmlspecialchars($album) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Grille Galerie -->
<div class="row g-4">
    <?php if (empty($media)): ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="bi bi-images fs-1 text-muted opacity-50 mb-3 d-block"></i>
                    <h5 class="text-muted">Aucune photo dans cette galerie</h5>
                    <p class="text-muted mb-4">Uploadez vos premières photos pour enrichir l'événement.</p>
                    <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#uploadModal">
                        <i class="bi bi-cloud-arrow-up me-1"></i> Uploader des photos
                    </button>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($media as $img): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="gallery-item">
                <img src="<?= \App\Core\Helpers::upload($img->fichier) ?>" alt="<?= htmlspecialchars($img->legende ?? '') ?>">
                
                <?php if (!empty($img->legende) || !empty($img->album_nom)): ?>
                <div class="gallery-label">
                    <div class="small fw-bold text-truncate"><?= htmlspecialchars($img->legende ?? '') ?></div>
                    <div class="small opacity-75"><i class="bi bi-folder2 me-1"></i><?= htmlspecialchars($img->album_nom ?? 'Défaut') ?></div>
                </div>
                <?php endif; ?>

                <div class="gallery-actions">
                    <button class="btn btn-light rounded-circle edit-img" 
                            data-id="<?= $img->id ?>" 
                            data-legende="<?= htmlspecialchars($img->legende ?? '') ?>" 
                            data-album="<?= htmlspecialchars($img->album_nom ?? 'Défaut') ?>"
                            data-bs-toggle="tooltip" title="Modifier">
                        <i class="bi bi-pencil-square text-primary"></i>
                    </button>
                    
                    <form action="<?= \App\Core\Helpers::url('admin/gallery/' . $img->id . '/delete') ?>" method="POST" onsubmit="return confirm('Supprimer définitivement cette image ?');">
                        <?= \App\Core\Helpers::csrfField() ?>
                        <button type="submit" class="btn btn-light rounded-circle" data-bs-toggle="tooltip" title="Supprimer">
                            <i class="bi bi-trash text-danger"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal Upload -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= \App\Core\Helpers::url('admin/gallery/store') ?>" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow">
            <?= \App\Core\Helpers::csrfField() ?>
            <input type="hidden" name="event_id" value="<?= $event->id ?>">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-cloud-arrow-up me-2 text-primary"></i>Ajouter des photos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="mb-3">
                    <label class="form-label form-label-sm">Classer dans un album</label>
                    <input type="text" class="form-control" name="album_nom" placeholder="Ex: Cérémonie, Soirée, Préparatifs..." value="<?= htmlspecialchars($currentAlbum) ?>" list="albumList">
                    <datalist id="albumList">
                        <?php foreach ($albums as $al): ?>
                        <option value="<?= htmlspecialchars($al) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>

                <div class="upload-zone" onclick="document.getElementById('photosInput').click()">
                    <i class="bi bi-images fs-1 text-primary mb-2 d-block"></i>
                    <h6 class="fw-bold">Cliquez pour sélectionner des fichiers</h6>
                    <p class="text-muted small mb-0">JPG, PNG, WEBP (Max 10Mo/photo)<br>Sélection multiple autorisée.</p>
                    <input type="file" name="photos[]" id="photosInput" class="d-none" accept="image/jpeg, image/png, image/webp" multiple required onchange="updateFileList(this)">
                </div>
                <div id="fileInfo" class="mt-2 small text-center text-primary"></div>

            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-upload me-1"></i>Envoyer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Modifier Média -->
<div class="modal fade" id="editMediaModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editMediaForm" action="" method="POST" class="modal-content border-0 shadow">
            <?= \App\Core\Helpers::csrfField() ?>
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold">Modifier l'image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label form-label-sm">Album</label>
                    <input type="text" class="form-control" name="album_nom" id="edit_album" list="albumList2" required>
                    <datalist id="albumList2">
                        <?php foreach ($albums as $al): ?>
                        <option value="<?= htmlspecialchars($al) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
                <div class="mb-3">
                    <label class="form-label form-label-sm">Légende</label>
                    <input type="text" class="form-control" name="legende" id="edit_legende">
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php ob_start(); ?>
<script>
    function updateFileList(input) {
        if (input.files && input.files.length > 0) {
            document.getElementById('fileInfo').innerHTML = '<strong>' + input.files.length + '</strong> fichier(s) sélectionné(s)';
        } else {
            document.getElementById('fileInfo').innerHTML = '';
        }
    }

    $(document).ready(function() {
        $('.edit-img').click(function() {
            let id = $(this).data('id');
            let legende = $(this).data('legende');
            let album = $(this).data('album');
            
            $('#editMediaForm').attr('action', "<?= \App\Core\Helpers::url('admin/gallery/') ?>" + id + "/update");
            $('#edit_legende').val(legende);
            $('#edit_album').val(album);

            $('#editMediaModal').modal('show');
        });
    });
</script>
<?php $extraJs = ob_get_clean(); ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>

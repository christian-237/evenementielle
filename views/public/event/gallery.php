<?php ob_start(); ?>

<style>
    .page-header {
        background-color: var(--event-primary);
        color: white;
        padding: 60px 0;
        text-align: center;
    }
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
    }
    .gallery-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        aspect-ratio: 1;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,.08);
        transition: transform .3s, box-shadow .3s;
    }
    .gallery-item:hover { transform: scale(1.02); box-shadow: 0 8px 25px rgba(0,0,0,.15); }
    .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
    .gallery-item:hover img { transform: scale(1.05); }
    .gallery-overlay {
        position: absolute; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to top, rgba(0,0,0,.8), transparent);
        padding: 20px 10px 10px;
        color: #fff;
        opacity: 0;
        transition: opacity .3s;
    }
    .gallery-item:hover .gallery-overlay { opacity: 1; }
</style>

<div class="page-header mb-4">
    <div class="container">
        <h1 class="text-white mb-1">Galerie</h1>
        <p class="mb-0 opacity-75"><?= htmlspecialchars($event->nom) ?></p>
    </div>
</div>

<div class="container pb-5 mb-5">
    <?php if (!empty($albums)): ?>
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-4">
            <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee . '/galerie') ?>" class="btn rounded-pill px-3 <?= empty($currentAlbum) ? 'btn-event' : 'btn-light text-muted' ?>">
                Tous les albums
            </a>
            <?php foreach ($albums as $album): ?>
                <a href="?album=<?= urlencode($album) ?>" class="btn rounded-pill px-3 <?= $currentAlbum === $album ? 'btn-event' : 'btn-light text-muted' ?>">
                    <?= htmlspecialchars($album) ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($media)): ?>
        <div class="text-center py-5">
            <i class="bi bi-images fs-1 text-muted opacity-50 mb-3 d-block"></i>
            <h4 class="text-muted">Aucune photo pour le moment</h4>
            <p class="text-muted">Les plus beaux souvenirs de cet événement apparaîtront ici.</p>
        </div>
    <?php else: ?>
        <div class="gallery-grid">
            <?php foreach ($media as $img): ?>
                <div class="gallery-item"
                     data-bs-toggle="modal"
                     data-bs-target="#lightboxModal"
                     data-src="<?= \App\Core\Helpers::upload($img->fichier) ?>"
                     data-caption="<?= htmlspecialchars($img->legende ?? '') ?>">
                    <img src="<?= \App\Core\Helpers::upload($img->fichier) ?>" alt="<?= htmlspecialchars($img->legende ?? 'Photo') ?>" loading="lazy">
                    <?php if (!empty($img->legende)): ?>
                        <div class="gallery-overlay">
                            <h6 class="mb-0 text-truncate fw-bold w-100" style="font-size:.9rem;"><?= htmlspecialchars($img->legende) ?></h6>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="text-center mt-5">
        <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee) ?>" class="btn-event-outline text-decoration-none d-inline-block">
            <i class="bi bi-arrow-left me-1"></i> Retour à l'accueil
        </a>
    </div>
</div>

<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content" style="background: rgba(0,0,0,.9); border: none;">
            <div class="modal-header" style="border-bottom: none;">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1) grayscale(100%) brightness(200%); opacity: 1;"></button>
            </div>
            <div class="modal-body d-flex flex-column align-items-center justify-content-center text-center p-0">
                <img src="" id="lightboxImage" class="img-fluid" alt="Photo" style="max-height: 80vh; width: auto; max-width: 100%; box-shadow: 0 10px 40px rgba(0,0,0,.5); border-radius: 8px;">
                <div id="lightboxCaption" style="margin-top: 15px; font-size: 1.1rem; color: white; text-shadow: 0 2px 4px rgba(0,0,0,.5);"></div>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    $('#lightboxModal').on('show.bs.modal', function (event) {
        var trigger = $(event.relatedTarget);
        var modal = $(this);
        modal.find('#lightboxImage').attr('src', trigger.data('src'));
        var caption = trigger.data('caption');
        if (caption) {
            modal.find('#lightboxCaption').text(caption).show();
        } else {
            modal.find('#lightboxCaption').hide();
        }
    });
    $('#lightboxModal').on('hidden.bs.modal', function () {
        $(this).find('#lightboxImage').attr('src', '');
    });
</script>
<?php $extraJs = ob_get_clean(); ?>

<?php $content = ob_get_clean(); require __DIR__ . '/../../layouts/public.php'; ?>

<?php ob_start(); ?>

<style>
    .hero-section {
        position: relative;
        height: 75vh;
        min-height: 500px;
        background-color: var(--event-secondary);
        <?php if($event->photo_couverture): ?>
        background-image: url('<?= \App\Core\Helpers::upload($event->photo_couverture) ?>');
        background-size: cover;
        background-position: center;
        <?php endif; ?>
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    
    .hero-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.4);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
        padding: 0 20px;
    }

    .hero-title {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        color: white !important;
        margin-bottom: 20px;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
    }
    
    .hero-date {
        font-size: 1.5rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 300;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
    }

    /* Compte à rebours */
    .countdown-box {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        margin-top: -60px;
        position: relative;
        z-index: 10;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .cd-item {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    .cd-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--event-primary);
        line-height: 1;
        font-family: var(--font-title);
    }
    
    .cd-label {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #777;
        margin-top: 5px;
    }
    
    .cd-divider {
        font-size: 2rem;
        color: #ddd;
        font-weight: 300;
    }

    /* RSVP Section */
    .rsvp-section {
        padding: 80px 0;
        background-color: var(--event-primary);
        color: white;
        text-align: center;
    }
    
    .rsvp-section h2 {
        color: white !important;
    }
</style>

<!-- Hero Banner -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="mb-4">
            <span class="badge bg-white text-dark px-3 py-2 rounded-pill mb-3 text-uppercase">
                Nous vous invitons !
            </span>
        </div>
        <h1 class="hero-title"><?= htmlspecialchars($event->nom) ?></h1>
        <div class="hero-date">
            <?= \App\Core\Helpers::formatDate($event->date_debut, 'long') ?>
        </div>
    </div>
</section>

<!-- Countdown -->
<section class="container px-4">
    <div class="countdown-box text-center">
        <h5 class="mb-4 text-muted">COMPTE À REBOURS</h5>
        <div class="row g-0 justify-content-center align-items-center" id="countdown-timer">
            <div class="col-2 cd-item">
                <span class="cd-number" id="cd-days">...</span>
                <span class="cd-label">Jours</span>
            </div>
            <div class="col-1 cd-divider">:</div>
            <div class="col-2 cd-item">
                <span class="cd-number" id="cd-hours">...</span>
                <span class="cd-label">Heures</span>
            </div>
            <div class="col-1 cd-divider">:</div>
            <div class="col-2 cd-item">
                <span class="cd-number" id="cd-mins">...</span>
                <span class="cd-label">Min</span>
            </div>
            <div class="col-1 cd-divider d-none d-sm-block">:</div>
            <div class="col-2 cd-item d-none d-sm-flex">
                <span class="cd-number" id="cd-secs">...</span>
                <span class="cd-label">Sec</span>
            </div>
        </div>
    </div>
</section>

<!-- Introduction / Message -->
<section class="py-5 mt-5">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <i class="bi bi-suit-heart-fill text-primary-event fs-1 mb-3"></i>
                <h2 class="mb-4">Bienvenue !</h2>
                <p class="lead text-muted" style="line-height: 1.8;">
                    Nous sommes incroyablement heureux de pouvoir célébrer ce moment important entourés de nos familles et de nos amis.
                    Sur ce site, vous trouverez toutes les informations nécessaires à la bonne organisation de cette journée.
                </p>

                <?php if(!empty($media)): ?>
                <style>
                    .gallery-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                        gap: 15px;
                        margin-top: 40px;
                    }

                    .gallery-public-item {
                        position: relative;
                        border-radius: 12px;
                        overflow: hidden;
                        aspect-ratio: 1;
                        cursor: pointer;
                        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                    }
                    
                    .gallery-public-item:hover {
                        transform: scale(1.02);
                        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
                    }
                    
                    .gallery-public-item img {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                        transition: transform 0.5s ease;
                    }
                    
                    .gallery-public-item:hover img {
                        transform: scale(1.05);
                    }

                    .gallery-public-overlay {
                        position: absolute;
                        bottom: 0;
                        left: 0;
                        right: 0;
                        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
                        padding: 20px 10px 10px;
                        color: white;
                        opacity: 0;
                        transition: opacity 0.3s;
                    }

                    .gallery-public-item:hover .gallery-public-overlay {
                        opacity: 1;
                    }
                </style>

                <h3 id="galerie" class="mt-5 mb-4 font-title" style="color: var(--event-primary);">Notre Galerie</h3>
                <div class="gallery-grid">
                    <?php foreach ($media as $img): ?>
                        <div class="gallery-public-item" 
                             data-bs-toggle="modal" 
                             data-bs-target="#lightboxModal" 
                             data-src="<?= \App\Core\Helpers::upload($img->fichier) ?>" 
                             data-caption="<?= htmlspecialchars($img->legende ?? '') ?>">
                            
                            <img src="<?= \App\Core\Helpers::upload($img->fichier) ?>" alt="<?= htmlspecialchars($img->legende ?? 'Photo') ?>" loading="lazy">
                            
                            <?php if (!empty($img->legende)): ?>
                                <div class="gallery-public-overlay">
                                    <h6 class="mb-0 text-truncate fw-bold w-100" style="font-size: 0.9rem;"><?= htmlspecialchars($img->legende) ?></h6>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Lightbox Modal -->
                <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
                        <div class="modal-content" style="background: rgba(0,0,0,0.9); border: none;">
                            <div class="modal-header" style="border-bottom: none;">
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1) grayscale(100%) brightness(200%); opacity: 1;"></button>
                            </div>
                            <div class="modal-body d-flex flex-column align-items-center justify-content-center text-center p-0">
                                <img src="" id="lightboxImage" class="img-fluid" alt="Photo" style="max-height: 80vh; width: auto; max-width: 100%; box-shadow: 0 10px 40px rgba(0,0,0,0.5); border-radius: 8px;">
                                <div id="lightboxCaption" style="margin-top: 15px; font-size: 1.1rem; color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.5);"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php endif; ?>

                <?php if(!empty($activities)): ?>
                <style>
                    .timeline {
                        position: relative;
                        padding: 30px 0;
                        margin-top: 40px;
                        text-align: left;
                    }
                    
                    .timeline::before {
                        content: '';
                        position: absolute;
                        top: 0;
                        bottom: 0;
                        left: 50%;
                        width: 2px;
                        background-color: var(--event-primary);
                        opacity: 0.3;
                        transform: translateX(-50%);
                    }
                    
                    .timeline-item {
                        position: relative;
                        margin-bottom: 50px;
                    }
                    
                    .timeline-item::after {
                        content: '';
                        display: table;
                        clear: both;
                    }
                    
                    .timeline-content {
                        width: 45%;
                        background: #fff;
                        padding: 30px;
                        border-radius: 15px;
                        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
                        position: relative;
                    }
                    
                    .timeline-item:nth-child(even) .timeline-content {
                        float: right;
                    }
                    
                    .timeline-item:nth-child(odd) .timeline-content {
                        float: left;
                        text-align: right;
                    }
                    
                    .timeline-dot {
                        position: absolute;
                        top: 30px;
                        left: 50%;
                        transform: translateX(-50%);
                        width: 20px;
                        height: 20px;
                        background-color: white;
                        border: 4px solid var(--event-primary);
                        border-radius: 50%;
                        z-index: 2;
                    }
                    
                    .timeline-time {
                        font-family: var(--font-title);
                        font-size: 1.5rem;
                        color: var(--event-primary);
                        font-weight: bold;
                        margin-bottom: 10px;
                    }
                    
                    .timeline-image {
                        width: 100%;
                        height: 200px;
                        object-fit: cover;
                        border-radius: 10px;
                        margin-top: 15px;
                    }

                    @media (max-width: 768px) {
                        .timeline::before {
                            left: 30px;
                        }
                        .timeline-content {
                            width: calc(100% - 70px);
                            float: right !important;
                            text-align: left !important;
                            margin-left: 70px;
                        }
                        .timeline-dot {
                            left: 30px;
                        }
                    }
                </style>
                
                <h3 id="programme" class="mt-5 mb-4 font-title" style="color: var(--event-primary);">Programme de la journée</h3>
                
                <div class="timeline">
                    <?php foreach($activities as $activity): 
                            $activity = (object)$activity;
                    ?>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-time">
                                    <?= \App\Core\Helpers::formatDate($activity->date_heure, 'time') ?>
                                </div>
                                <h4 class="fw-bold mb-2 text-dark"><?= htmlspecialchars($activity->titre) ?></h4>
                                
                                <?php if(!empty($activity->lieu)): ?>
                                <p class="text-muted mb-3">
                                    <i class="bi bi-geo-alt-fill text-primary-event me-1"></i>
                                    <?= htmlspecialchars($activity->lieu) ?>
                                </p>
                                <?php endif; ?>
                                
                                <?php if(!empty($activity->description)): ?>
                                <p class="mb-0 text-muted">
                                    <?= nl2br(htmlspecialchars($activity->description)) ?>
                                </p>
                                <?php endif; ?>
                                
                                <?php if(!empty($activity->image)): ?>
                                <img src="<?= \App\Core\Helpers::upload($activity->image) ?>" class="timeline-image mt-4" alt="<?= htmlspecialchars($activity->titre) ?>">
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Aperçu du livre d'or -->
<?php if (!empty($messages)): ?>
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="font-title" style="color: var(--event-primary);">Livre d'or</h2>
            <p class="text-muted">Quelques mots de vos proches</p>
        </div>
        <div class="row g-3 justify-content-center">
            <?php foreach ($messages as $msg): ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                        <div class="card-body p-4">
                            <i class="bi bi-quote fs-2 text-primary-event opacity-50"></i>
                            <p class="mb-3"><?= nl2br(htmlspecialchars(\App\Core\Helpers::truncate($msg->message, 160))) ?></p>
                            <strong class="small"><?= htmlspecialchars($msg->auteur_nom ?: 'Anonyme') ?></strong>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee . '/livre-or') ?>" class="btn-event-outline text-decoration-none d-inline-block">
                <i class="bi bi-chat-heart me-1"></i> Voir tous les messages
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- RSVP Call to Action -->
<?php if(!isset($event->is_rsvp_visible) || $event->is_rsvp_visible): ?>
<section id="rsvp" class="rsvp-section mt-5">
    <div class="container">
        <h2>Confirmez votre présence</h2>
        <p class="lead mb-5 opacity-75">Veuillez répondre avant le <?= $event->date_limite_rsvp ? \App\Core\Helpers::formatDate($event->date_limite_rsvp, 'short') : 'plus vite possible' ?>.</p>
        
        <div class="bg-white p-4 p-md-5 rounded text-dark mx-auto shadow-lg" style="max-width: 600px;">
            <p class="mb-4">Saisissez le code secret présent sur votre invitation personnelle pour accéder à votre formulaire RSVP.</p>
            <form action="<?= \App\Core\Helpers::url('rsvp/submit') ?>" method="POST" class="d-flex align-items-center">
                <?= \App\Core\Helpers::csrfField() ?>
                <input type="text" class="form-control form-control-lg me-2 text-center text-uppercase fw-bold" placeholder="EX: AB45XZ" name="code" required maxlength="10">
                <button type="submit" class="btn-event border-0">Accéder</button>
            </form>
        </div>
    </div>
</section>
<?php endif; ?>

<?php ob_start(); ?>
<script>
    // Configuration du compte à rebours
    const targetDate = new Date("<?= date('Y-m-d\TH:i:s', strtotime($event->date_debut)) ?>").getTime();

    const timer = setInterval(function() {
        const now = new Date().getTime();
        const distance = targetDate - now;

        if (distance < 0) {
            clearInterval(timer);
            document.getElementById("countdown-timer").innerHTML = "<div class='col-12'><h4 class='text-primary-event'>C'est le grand jour !</h4></div>";
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("cd-days").textContent = days;
        document.getElementById("cd-hours").textContent = String(hours).padStart(2, '0');
        document.getElementById("cd-mins").textContent = String(minutes).padStart(2, '0');
        if(document.getElementById("cd-secs")) {
            document.getElementById("cd-secs").textContent = String(seconds).padStart(2, '0');
        }
    }, 1000);

    $(document).ready(function() {
        $('#lightboxModal').on('show.bs.modal', function (event) {
            var trigger = $(event.relatedTarget);
            var src = trigger.data('src');
            var caption = trigger.data('caption');
            
            var modal = $(this);
            modal.find('#lightboxImage').attr('src', src);
            if(caption) {
                modal.find('#lightboxCaption').text(caption).show();
            } else {
                modal.find('#lightboxCaption').hide();
            }
        });
        
        $('#lightboxModal').on('hidden.bs.modal', function () {
            $(this).find('#lightboxImage').attr('src', '');
        });
    });
</script>
<?php $extraJs = ob_get_clean(); ?>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/public.php';
?>

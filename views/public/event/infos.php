<?php ob_start(); ?>

<style>
    .page-header {
        background-color: var(--event-primary);
        color: white;
        padding: 60px 0;
        text-align: center;
    }
    
    .info-card {
        background: #fff;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        height: 100%;
        text-align: center;
    }
    
    .info-icon {
        width: 70px;
        height: 70px;
        background: rgba(var(--event-primary-rgb), 0.1);
        color: var(--event-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 20px auto;
    }
    
    #map { 
        height: 400px; 
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        z-index: 1;
    }
</style>

<div class="page-header mb-5">
    <div class="container">
        <h1 class="text-white mb-0">Informations Pratiques</h1>
    </div>
</div>

<div class="container pb-5 mb-5">
    
    <!-- Lieux principal (carte) -->
    <div class="row align-items-center mb-5 pb-4">
        <div class="col-lg-5 mb-4 mb-lg-0">
            <h3 class="mb-4">Se rendre sur place</h3>
            
            <div class="d-flex mb-4">
                <i class="bi bi-geo-alt-fill fs-3 text-primary-event me-3"></i>
                <div>
                    <h5 class="fw-bold mb-1">Cérémonie & Réception</h5>
                    <p class="text-muted mb-0"><?= nl2br(htmlspecialchars($event->lieu)) ?></p>
                </div>
            </div>
            
            <?php if(!empty($event->contact_urgence)): ?>
            <div class="d-flex mb-4">
                <i class="bi bi-telephone-fill fs-3 text-primary-event me-3"></i>
                <div>
                    <h5 class="fw-bold mb-1">Contact le jour J</h5>
                    <p class="text-muted mb-0"><?= htmlspecialchars($event->contact_urgence) ?></p>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if(!empty($event->code_vestimentaire)): ?>
            <div class="d-flex">
                <i class="bi bi-person-hearts fs-3 text-primary-event me-3"></i>
                <div>
                    <h5 class="fw-bold mb-1">Code Vestimentaire</h5>
                    <p class="text-muted mb-0"><?= htmlspecialchars($event->code_vestimentaire) ?></p>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="col-lg-7">
            <!-- La géolocalisation Leaflet sera intégrée là : pour cela on passera par une iframe ou JS Leaflet simple. On met un bloc en attendant. -->
            <div id="map" class="bg-light d-flex align-items-center justify-content-center text-muted">
                <!-- Fallback si pas de JS/API => Google Maps Embed if latitude/longitude exist, otherwise static link -->
                <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($event->lieu) ?>" target="_blank" class="btn btn-primary d-lg-none">
                    Ouvrir dans Google Maps
                </a>
            </div>
        </div>
    </div>
    
</div>

<?php ob_start(); ?>
<script src="<?= \App\Core\Helpers::asset('js/leaflet.js') ?>"></script>
<script>
    // Initialisation simple de la carte
    $(document).ready(function() {
        // En prod on ferait un géocodage de $event->lieu, mais pour démo on met un point par défaut (Paris)
        // car on n'a pas forcément de latitude/longitude sauvegardée.
        var map = L.map('map').setView([48.8566, 2.3522], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        
        // Marker
        var marker = L.marker([48.8566, 2.3522]).addTo(map)
            .bindPopup("<b><?= addslashes($event->nom) ?></b><br><?= addslashes($event->lieu) ?>")
            .openPopup();
    });
</script>
<?php $extraJs = ob_get_clean(); ?>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/public.php';
?>

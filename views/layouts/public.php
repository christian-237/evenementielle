<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? $event->nom ?></title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/favicon.png">
    
    <!-- Meta SEO -->
    <meta name="description" content="<?= htmlspecialchars($event->nom) ?>">
    
    <!-- CSS -->
    <link href="<?= \App\Core\Helpers::asset('css/bootstrap.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/bootstrap-icons.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/leaflet.css') ?>?v=2" rel="stylesheet">
    
    <!-- Design Automatique selon le Thème -->
    <style>
        :root {
            --event-primary: <?= $event->couleur_primaire ?>;
            --event-secondary: <?= $event->couleur_secondaire ?? '#333' ?>;
            --font-title: '<?= $event->police_titre ?? 'Playfair Display' ?>', serif;
            --font-text: '<?= $event->police_texte ?? 'Inter' ?>', sans-serif;
        }
        
        body {
            font-family: var(--font-text);
            background-color: #fdfdfd;
            color: #333;
        }

        h1, h2, h3, h4, h5, h6, .display-1, .display-2 {
            font-family: var(--font-title);
            color: var(--event-primary);
        }

        .btn-event {
            background-color: var(--event-primary);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-event:hover {
            background-color: var(--event-secondary);
            color: white;
            transform: translateY(-2px);
        }

        .btn-event-outline {
            background-color: transparent;
            color: var(--event-primary);
            border: 2px solid var(--event-primary);
            border-radius: 50px;
            padding: 10px 28px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-event-outline:hover {
            background-color: var(--event-primary);
            color: white;
        }

        /* Navigation */
        .event-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .event-nav .nav-link {
            color: #555;
            font-weight: 500;
            padding: 8px 15px;
            position: relative;
            transition: color 0.3s;
        }

        .event-nav .nav-link:hover, .event-nav .nav-link.active {
            color: var(--event-primary);
        }
        
        .event-nav .navbar-toggler {
            border: none;
        }

        /* Footer */
        .event-footer {
            background: #f8f9fa;
            padding: 40px 0;
            text-align: center;
            border-top: 1px solid #eee;
        }
        
        /* Utilitaires communs */
        .text-primary-event { color: var(--event-primary) !important; }
        .bg-primary-event { background-color: var(--event-primary) !important; color: white !important; }
    </style>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <?php if(isset($extraCss)) echo $extraCss; ?>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light event-nav">
        <div class="container">
            <a class="navbar-brand fw-bold" style="font-family: var(--font-title); color: var(--event-primary); font-size: 1.5rem;" href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee) ?>">
                <?= explode(' ', $event->nom)[0] ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#eventNavbar">
                <i class="bi bi-list fs-2 text-primary-event"></i>
            </button>
            <div class="collapse navbar-collapse" id="eventNavbar">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee) ?>">Accueil</a>
                    </li>
                    <?php if(!isset($event->is_programme_visible) || $event->is_programme_visible): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/programme') !== false ? 'active' : '' ?>" href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee . '/programme') ?>">Programme</a>
                    </li>
                    <?php endif; ?>
                    <?php if(!isset($event->is_infos_visible) || $event->is_infos_visible): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/infos') !== false ? 'active' : '' ?>" href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee . '/infos') ?>">Infos</a>
                    </li>
                    <?php endif; ?>
                    <?php if(!isset($event->is_galerie_visible) || $event->is_galerie_visible): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/galerie') !== false ? 'active' : '' ?>" href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee . '/galerie') ?>">Galerie</a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/livre-or') !== false ? 'active' : '' ?>" href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee . '/livre-or') ?>">Livre d'or</a>
                    </li>
                    <?php if(!isset($event->is_rsvp_visible) || $event->is_rsvp_visible): ?>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a class="btn-event text-decoration-none d-inline-block" href="<?= \App\Core\Helpers::url('e/' . $event->url_personnalisee) ?>#rsvp">RSVP</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?php $flashHtml = \App\Core\Helpers::flashMessages(); ?>
        <?php if ($flashHtml !== ''): ?>
            <div class="container pt-3">
                <?= $flashHtml ?>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="event-footer mt-5">
        <div class="container">
            <h5 class="mb-3 font-title"><?= htmlspecialchars($event->nom) ?></h5>
            <p class="text-muted mb-0"><?= \App\Core\Helpers::formatDate($event->date_debut, 'long') ?></p>
            <small class="text-muted mt-4 d-block">Propulsé par Plateforme Événementielle</small>
        </div>
    </footer>

    <!-- JS Scripts -->
    <script src="<?= \App\Core\Helpers::asset('js/jquery.min.js') ?>"></script>
    <script src="<?= \App\Core\Helpers::asset('js/bootstrap.bundle.min.js') ?>"></script>
    <?php if(isset($extraJs)) echo $extraJs; ?>
</body>
</html>

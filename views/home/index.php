<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Plateforme Événementielle') ?></title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/favicon.png">
    <link href="<?= \App\Core\Helpers::asset('css/bootstrap.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/bootstrap-icons.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/app.css') ?>?v=2" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .landing-hero {
            min-height: 92vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #2C3E50 0%, #8B6F47 100%);
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .landing-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 80% 20%, rgba(212,165,116,0.35), transparent 45%);
        }
        .landing-hero .container { position: relative; z-index: 2; }
        .landing-title { font-family: 'Playfair Display', serif; font-size: clamp(2.4rem, 6vw, 4rem); }
        .feature-card { border: 0; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); height: 100%; transition: transform .2s; }
        .feature-card:hover { transform: translateY(-4px); }
        .feature-icon { width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; background: rgba(212,165,116,.15); color: var(--primary-color); }
        .navbar-landing { background: rgba(255,255,255,.92); backdrop-filter: blur(10px); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light navbar-landing sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= \App\Core\Helpers::url('') ?>">
                Événements <span style="color: var(--primary-color);">SaaS</span>
            </a>
            <div class="ms-auto d-flex gap-2">
                <a href="<?= \App\Core\Helpers::url('auth/login') ?>" class="btn btn-outline-secondary rounded-pill px-4">Connexion</a>
                <a href="<?= \App\Core\Helpers::url('auth/register') ?>" class="btn btn-primary rounded-pill px-4">Créer un compte</a>
            </div>
        </div>
    </nav>

    <section class="landing-hero">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill mb-4 text-uppercase">Mariages · Anniversaires · Baptêmes</span>
                    <h1 class="landing-title fw-bold mb-4">Créez des souvenirs inoubliables</h1>
                    <p class="lead mb-4 opacity-75">
                        La plateforme tout-en-un pour gérer vos invités, vos RSVP, votre programme,
                        votre galerie photo et le check-in du jour J.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?= \App\Core\Helpers::url('auth/register') ?>" class="btn btn-light btn-lg rounded-pill px-4 fw-semibold">
                            <i class="bi bi-stars me-2"></i>Commencer gratuitement
                        </a>
                        <a href="<?= \App\Core\Helpers::url('auth/login') ?>" class="btn btn-outline-light btn-lg rounded-pill px-4">
                            J'ai déjà un compte
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="bg-white text-dark rounded-4 p-4 shadow-lg">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-calendar-heart fs-2 me-3" style="color: var(--primary-color);"></i>
                            <div>
                                <h5 class="mb-0 fw-bold">Mariage de Sarah & Marc</h5>
                                <small class="text-muted">Samedi 12 Septembre 2026</small>
                            </div>
                        </div>
                        <div class="row text-center g-2 mb-3">
                            <div class="col-4"><div class="bg-light rounded-3 py-2"><strong class="d-block fs-5">128</strong><small class="text-muted">Invités</small></div></div>
                            <div class="col-4"><div class="bg-light rounded-3 py-2"><strong class="d-block fs-5 text-success">96</strong><small class="text-muted">Confirmés</small></div></div>
                            <div class="col-4"><div class="bg-light rounded-3 py-2"><strong class="d-block fs-5 text-primary">245</strong><small class="text-muted">Vues</small></div></div>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 75%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Tout ce qu'il faut pour un événement réussi</h2>
                <p class="text-muted">Une suite d'outils simples et élégants.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-people"></i></div>
                        <h5 class="fw-bold">Invités & RSVP</h5>
                        <p class="text-muted mb-0">Invitations personnalisées, codes secrets et suivi des réponses en temps réel.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-list-task"></i></div>
                        <h5 class="fw-bold">Programme</h5>
                        <p class="text-muted mb-0">Publiez le déroulé de votre journée sur une timeline élégante.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-qr-code-scan"></i></div>
                        <h5 class="fw-bold">Check-in</h5>
                        <p class="text-muted mb-0">Accueillez vos invités et suivez les arrivées en direct le jour J.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-images"></i></div>
                        <h5 class="fw-bold">Galerie & Livre d'or</h5>
                        <p class="text-muted mb-0">Partagez les photos et recueillez les plus beaux messages.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 bg-dark text-white-50 text-center">
        <div class="container">
            <small>© <?= date('Y') ?> Plateforme Événementielle. Tous droits réservés.</small>
        </div>
    </footer>

    <script src="<?= \App\Core\Helpers::asset('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>

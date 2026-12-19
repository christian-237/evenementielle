<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Administration' ?> - Plateforme Événementielle</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/favicon.png">
    
    <!-- CSS -->
    <link href="<?= \App\Core\Helpers::asset('css/bootstrap.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/bootstrap-icons.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/datatables.bootstrap5.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/sweetalert2.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/app.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/admin.css') ?>?v=2" rel="stylesheet">
    <?php if(isset($extraCss)) echo $extraCss; ?>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar d-flex flex-column p-3" style="width: 280px; position: fixed; top: 0; bottom: 0; overflow-y: auto;">
            <a href="<?= \App\Core\Helpers::url('admin') ?>" class="d-flex align-items-center mb-4 text-white text-decoration-none border-bottom pb-3">
                <span class="fs-4 fw-bold">Événements <span style="color: var(--primary-color);">SaaS</span></span>
            </a>
            
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="<?= \App\Core\Helpers::url('admin') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin') === strlen(BASE_URL) || strpos($_SERVER['REQUEST_URI'], '/admin') === strlen(BASE_URL) + 1 ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i>
                        Tableau de bord
                    </a>
                </li>
                <li>
                    <a href="<?= \App\Core\Helpers::url('admin/events') ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'admin/events') !== false ? 'active' : '' ?>">
                        <i class="bi bi-calendar-heart"></i>
                        Mes événements
                    </a>
                </li>
                <?php if(isset($activeEventId)): ?>
                <div class="mt-4 mb-2 pb-1 border-bottom border-secondary text-uppercase text-muted small fw-bold px-3">
                    Gestion (Sélectionné)
                </div>
                <li>
                    <a href="<?= \App\Core\Helpers::url("admin/events/{$activeEventId}/guests") ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/guests') !== false ? 'active' : '' ?>">
                        <i class="bi bi-people"></i> Guests & RSVP
                    </a>
                </li>
                <li>
                    <a href="<?= \App\Core\Helpers::url("admin/events/{$activeEventId}/activities") ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/activities') !== false ? 'active' : '' ?>">
                        <i class="bi bi-list-task"></i> Programme
                    </a>
                </li>
                <li>
                    <a href="<?= \App\Core\Helpers::url("admin/events/{$activeEventId}/checkin") ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/checkin') !== false ? 'active' : '' ?>">
                        <i class="bi bi-qr-code-scan"></i> Check-in
                    </a>
                </li>
                <li>
                    <a href="<?= \App\Core\Helpers::url("admin/events/{$activeEventId}/gallery") ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/gallery') !== false ? 'active' : '' ?>">
                        <i class="bi bi-images"></i> Galerie Photos
                    </a>
                </li>
                <li>
                    <a href="<?= \App\Core\Helpers::url("admin/events/{$activeEventId}/guestbook") ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/guestbook') !== false ? 'active' : '' ?>">
                        <i class="bi bi-chat-heart"></i> Livre d'or
                    </a>
                </li>
                <li>
                    <a href="<?= \App\Core\Helpers::url("admin/events/{$activeEventId}/rsvp") ?>" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/rsvp') !== false ? 'active' : '' ?>">
                        <i class="bi bi-sliders"></i> Config. RSVP
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            
            <hr>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']) ?>&background=random" alt="" width="32" height="32" class="rounded-circle me-2">
                    <strong><?= htmlspecialchars($_SESSION['user_prenom']) ?></strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                    <li><a class="dropdown-item" href="<?= \App\Core\Helpers::url('admin/profile') ?>">Profil</a></li>
                    <li><a class="dropdown-item" href="<?= \App\Core\Helpers::url('admin/profile') ?>">Paramètres</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= \App\Core\Helpers::url('auth/logout') ?>">Déconnexion</a></li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="w-100 bg-light" style="margin-left: 280px; min-height: 100vh;">
            
            <!-- Topbar -->
            <header class="topbar d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0 fw-bold"><?= $title ?? 'Administration' ?></h5>
                </div>
                <div>
                    <a href="<?= \App\Core\Helpers::url('admin/events/create') ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-lg me-1"></i> Nouvel Événement
                    </a>
                </div>
            </header>

            <!-- Container -->
            <div class="container-fluid px-4 pb-5">
                <?= \App\Core\Helpers::flashMessages() ?>
                
                <?= $content ?>
            </div>
            
        </main>
    </div>

    <!-- JS Scripts -->
    <script src="<?= \App\Core\Helpers::asset('js/jquery.min.js') ?>"></script>
    <script src="<?= \App\Core\Helpers::asset('js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= \App\Core\Helpers::asset('js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= \App\Core\Helpers::asset('js/dataTables.bootstrap5.min.js') ?>"></script>
    <script src="<?= \App\Core\Helpers::asset('js/sweetalert2.all.min.js') ?>"></script>
    <script src="<?= \App\Core\Helpers::asset('js/chart.umd.min.js') ?>"></script>
    
    <!-- Custom Init -->
    <script>
        $(document).ready(function() {
            // Enable tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Init DataTables mostly
            if($('.datatable').length) {
                $('.datatable').DataTable({
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/fr-FR.json'
                    }
                });
            }
        });

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.toggle-password');
            if (!btn) return;
            const input = document.getElementById(btn.dataset.target);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
            btn.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            const icon = btn.querySelector('i');
            if (icon) icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
    <?php if(isset($extraJs)) echo $extraJs; ?>
</body>
</html>

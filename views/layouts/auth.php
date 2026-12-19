<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Plateforme Événementielle' ?></title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/favicon.png">
    
    <!-- CSS -->
    <link href="<?= \App\Core\Helpers::asset('css/bootstrap.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/bootstrap-icons.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/app.css') ?>?v=2" rel="stylesheet">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    
    <div class="auth-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <div class="auth-card row g-0">
                        <!-- Partie Image -->
                        <div class="col-md-5 d-none d-md-block">
                            <div class="auth-cover">
                                <div class="auth-cover-text w-100 px-4">
                                    <h2 class="fw-bold mb-3">Créez des souvenirs inoubliables</h2>
                                    <p class="mb-0">La plateforme tout-en-un pour gérer vos mariages et événements.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Partie Formulaire -->
                        <div class="col-md-7 p-4 p-md-5">
                            <div class="text-center mb-4">
                                <h3 class="fw-bold text-primary" style="color: var(--primary-color) !important;">Plateforme Événementielle</h3>
                            </div>
                            
                            <!-- Messages Flash -->
                            <?= \App\Core\Helpers::flashMessages() ?>
                            
                            <!-- Contenu Spécifique -->
                            <?= $content ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="<?= \App\Core\Helpers::asset('js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= \App\Core\Helpers::asset('js/jquery.min.js') ?>"></script>
    <script>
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
</body>
</html>

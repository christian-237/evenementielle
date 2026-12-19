<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Erreur') ?> - Plateforme Événementielle</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/favicon.png">
    <link href="<?= \App\Core\Helpers::asset('css/bootstrap.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/bootstrap-icons.min.css') ?>?v=2" rel="stylesheet">
    <link href="<?= \App\Core\Helpers::asset('css/app.css') ?>?v=2" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="card border-0 shadow-sm text-center" style="max-width: 520px; width: 100%;">
            <div class="card-body p-5">
                <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-4" style="width: 90px; height: 90px;">
                    <i class="bi bi-exclamation-triangle fs-1 text-warning"></i>
                </div>
                <h3 class="fw-bold mb-3"><?= htmlspecialchars($title ?? 'Une erreur est survenue') ?></h3>
                <p class="text-muted mb-4"><?= htmlspecialchars($message ?? 'La page demandée est indisponible.') ?></p>
                <a href="<?= \App\Core\Helpers::url('') ?>" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-house me-1"></i> Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
</body>
</html>

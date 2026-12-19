<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page introuvable</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/favicon.png">
    <link href="<?= BASE_URL ?>/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="text-center">
            <i class="bi bi-compass fs-1 text-muted mb-3 d-block"></i>
            <h1 class="display-4 fw-bold">404</h1>
            <p class="lead text-muted">Désolé, la page demandée n'existe pas.</p>
            <a href="<?= BASE_URL ?>/" class="btn btn-primary rounded-pill px-4">Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>

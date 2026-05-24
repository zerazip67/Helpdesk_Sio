<?php
session_start();

$est_connecte = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Accueil Helpdesk</title>
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="container text-center">
        <div class="card p-5 shadow-sm mx-auto" style="max-width: 500px;">
            
            <?php if (!$est_connecte): ?>
                <div class="text-danger mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
                        <path d="M8 1a3 3 0 0 1 3 3v3H5V4a3 3 0 0 1 3-3m5 6V7a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1M7.5 11a.5.5 0 0 1 1 0v1.5a.5.5 0 0 1-1 0z"/>
                    </svg>
                </div>
                <h2 class="mb-3">Accès Restreint</h2>
                <p class="text-muted mb-4">Vous devez être authentifié pour accéder à la plateforme de gestion des tickets.</p>
                <a href="login.php" class="btn btn-primary btn-lg w-100">Se connecter</a> <hr>
                <a href="inscription.php" class="btn btn-primary btn-lg w-100">S'inscrire</a>

            <?php endif; ?>
            <?php if ($est_connecte): ?>
                <a href="dashboard.php" class="btn btn-primary btn-lg w-100">Vos tickets</a>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>

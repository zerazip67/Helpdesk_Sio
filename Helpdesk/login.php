<?php
session_start();
require_once 'sql.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
$erreur = "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Connexion - Helpdesk</title>
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="container" style="max-width: 400px;">
        <div class="card p-4 shadow-sm">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary">Helpdesk SIO</h3>
                <p class="text-muted mb-0">Connexion avec identifiant</p>
            </div>

            <?php 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $login = trim($_POST['login']);
                $password = $_POST['password'];

                if (!empty($login) && !empty($password)) {
                    $user = verifierConnexion($login, $password);

                    if ($user && password_verify($password, $user['mot_de_passe'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_nom'] = $user['nom'];
                        $_SESSION['user_role'] = $user['role_nom'];

                        header('Location: dashboard.php');
                        exit;
                    } else {
                        $erreur = "Identifiants incorrects (login ou mot de passe erroné).";
                    }
                } else {
                    $erreur = "Veuillez remplir tous les champs.";
                }
            }
            if (!empty($erreur)): 
            ?>
                <div class="alert alert-danger text-center py-2" role="alert">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>


            <form action="login.php" method="POST">
                
                <div class="mb-3">
                    <label for="login" class="form-label">Identifiant (Login)</label>
                    <input type="text" name="login" id="login" class="form-control"  
                           value="<?php if(isset($_POST['login'])) echo htmlspecialchars($_POST['login']); ?>" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Se connecter</button>
            </form>
        </div>
    </div>

</body>
</html>
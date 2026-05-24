<?php
session_start();
require_once 'sql.php';

// Si déjà connecté, on redirige
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$erreur = "";
$succes = "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Inscription - Helpdesk</title>
</head>
<body class="bg-light d-flex align-items-center justify-content-center py-5" style="min-height: 100vh;">

    <div class="container" style="max-width: 450px;">
        <div class="card p-4 shadow-sm my-4">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-success">Créer un compte</h3>
                <p class="text-muted mb-0">Accès l'espace client Helpdesk</p>
            </div>

            <?php 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nom = trim($_POST['nom']);
                $login = trim($_POST['login']);
                $email = trim($_POST['email']);
                $password = $_POST['password'];
                $password_conf = $_POST['password_confirm'];

                if (!empty($nom) && !empty($login) && !empty($email) && !empty($password)) {
                    
                    if ($password !== $password_conf) {
                        $erreur = "Les deux mots de passe ne sont pas identiques.";
                    } else {
                        
                        $mdp_hache = password_hash($password, PASSWORD_BCRYPT);

                        $inscription_ok = inscrireUtilisateur($nom, $login, $email, $mdp_hache);

                        if ($inscription_ok) {
                            $succes = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                        } else {
                            $erreur = "Impossible de vous inscrire. L'identifiant ou l'email est peut-être déjà utilisé.";
                        }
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

            <?php if (!empty($succes)): ?>
                <div class="alert alert-success text-center py-2" role="alert">
                    <?= htmlspecialchars($succes) ?>
                </div>
            <?php endif; ?>


            <form action="inscription.php" method="POST">
                
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom complet</label>
                    <input type="text" name="nom" id="nom" class="form-control" placeholder="Ex: Jean Dupont" 
                           value="<?php if(isset($_POST['nom'])) echo htmlspecialchars($_POST['nom']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="login" class="form-label">Identifiant (Login)</label>
                    <input type="text" name="login" id="login" class="form-control" placeholder="Ex: jdupont" 
                           value="<?php if(isset($_POST['login'])) echo htmlspecialchars($_POST['login']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Adresse Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Ex: jean.dupont@test.com" 
                           value="<?php if(isset($_POST['email'])) echo htmlspecialchars($_POST['email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="mb-4">
                    <label for="password_confirm" class="form-label">Confirmez le mot de passe</label>
                    <input type="password" name="password_confirm" id="password_confirm" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn bg-success text-white w-100 py-2 mb-3">S'inscrire</button>
                
                <div class="text-center">
                    <a href="login.php" class="text-decoration-none small">Déjà un compte ? Se connecter</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
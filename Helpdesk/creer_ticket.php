<?php
session_start();
require_once 'sql.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'client') {
    header('Location: dashboard.php');
    exit;
}

$id_client = $_SESSION['user_id'];
$erreur = "";
$succes = "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Ouvrir un ticket - Helpdesk</title>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Helpdesk SIO - Espace Client</span>
            <div class="d-flex align-items-center gap-3">
                <a href="dashboard.php" class="btn btn-outline-light btn-sm">🏠 Mon Tableau de Bord</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container" style="max-width: 600px;">
        <div class="card p-4 shadow-sm my-4">
            <div class="mb-4">
                <h3 class="fw-bold text-success">➕ Déclarer un nouvel incident</h3>
                <p class="text-muted mb-0">Décrivez précisément votre problème pour qu'un technicien le prenne en charge.</p>
            </div>

            <?php 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $titre = trim($_POST['titre']);
                $description = trim($_POST['description']);

                if (!empty($titre) && !empty($description)) {
                    
                    $ticket_ok = ajouterTicket($titre, $description, $id_client);

                    if ($ticket_ok) {
                        $succes = "Votre ticket a bien été enregistré. Un technicien va le prendre en charge.";
                        $titre = "";
                        $description = "";
                    } else {
                        $erreur = "Une erreur est survenue lors de la création du ticket. Veuillez réessayer.";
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


            <form action="creer_ticket.php" method="POST">
                
                <div class="mb-3">
                    <label for="titre" class="form-label fw-bold">Titre du problème</label>
                    <input type="text" name="titre" id="titre" class="form-control" 
                           placeholder="Ex: Problème d'impression, Écran noir..." 
                           value="<?php if(isset($titre)) echo htmlspecialchars($titre); ?>" required>
                    <div class="form-text">Résumez le problème en quelques mots.</div>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label fw-bold">Description détaillée</label>
                    <textarea name="description" id="description" class="form-control" rows="6" 
                              placeholder="Indiquez ici les détails de l'incident (messages d'erreur, actions effectuées, numéro du poste...)" required><?php if(isset($description)) echo htmlspecialchars($description); ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100 py-2">✉️ Envoyer le ticket</button>
                    <a href="dashboard.php" class="btn btn-light border w-50 py-2">Annuler</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
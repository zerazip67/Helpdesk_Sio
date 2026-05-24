<?php
session_start();
require_once 'sql.php';

// Sécurité : si pas connecté, retour au login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Récupération du ticket demandé dans l'URL
$id_ticket = isset($_GET['id']) ? intval($_GET['id']) : 0;
$ticket = obtenirTicketParId($id_ticket);

// Sécurité : Si le ticket n'existe pas, ou si un client tente de voir le ticket d'un autre client
if (!$ticket || ($_SESSION['user_role'] === 'client' && $ticket['id_client'] != $_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$id_user = $_SESSION['user_id'];
$erreur = "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Ticket #<?= $ticket['id'] ?> - Discussion</title>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Helpdesk SIO - Suivi de l'incident</span>
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">🏠 Retour Dashboard</a>
        </div>
    </nav>

    <div class="container" style="max-width: 800px;">

        <?php
        // -----------------------------------------------------------------
        // TRAITEMENT AU FUR ET À MESURE : Envoi d'un nouveau commentaire
        // -----------------------------------------------------------------
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_commentaire'])) {
            $message = trim($_POST['libelleCommentaire']);
            
            if (!empty($message)) {
                ajouterCommentaire($id_ticket, $id_user, $message);
                // On recharge pour vider le formulaire et voir le message s'afficher
                header("Location: ticket_details.php?id=" . $id_ticket);
                exit;
            } else {
                $erreur = "Le message ne peut pas être vide.";
            }
        }

        // On charge les commentaires existants au fur et à mesure
        $commentaires = obtenirCommentairesTicket($id_ticket);
        ?>

        <div class="card mb-4 shadow-sm border-primary">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Ticket #<?= $ticket['id'] ?> : <?= htmlspecialchars($ticket['titre']) ?></span>
                <span class="badge bg-light text-dark"><?= htmlspecialchars($ticket['statut_nom']) ?></span>
            </div>
            <div class="card-body">
                <p class="card-text text-muted" style="font-size: 0.85rem;">
                    Ouvert le <?= date('d/m/Y à H:i', strtotime($ticket['date_creation'])) ?> par <strong><?= htmlspecialchars($ticket['client_nom']) ?></strong><br>
                    Technicien en charge : <strong><?= htmlspecialchars($ticket['tech_nom'] ?? 'Aucun pour le moment') ?></strong>
                </p>
                <hr>
                <p class="mb-0 fw-semibold">Description initiale de l'incident :</p>
                <p class="bg-light p-3 rounded border text-secondary mb-0"><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>
            </div>
        </div>

        <h4 class="mb-3">💬 Échanges et commentaires</h4>
        
        <div class="mb-4">
            <?php if (empty($commentaires)): ?>
                <div class="alert alert-light text-center border py-4 text-muted">Aucun message pour le moment. Soyez le premier à écrire !</div>
            <?php else: ?>
                <?php foreach ($commentaires as $c): 
                    // Style différent si c'est notre propre message ou pas
                    $est_mon_message = ($c['id_utilisateur'] == $id_user);
                    $couleur_badge = ($c['auteur_role'] === 'technicien') ? 'bg-danger' : 'bg-secondary';
                ?>
                    <div class="card mb-2 shadow-sm <?= $est_mon_message ? 'border-success ms-5 bg-white' : 'me-5' ?>">
                        <div class="card-body py-2 px-3">
                            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.85rem;">
                                <span>
                                    <strong><?= htmlspecialchars($c['auteur_nom']) ?></strong> 
                                    <span class="badge <?= $couleur_badge ?> style="font-size: 0.7rem;"><?= $c['auteur_role'] ?></span>
                                </span>
                                <span class="text-muted"><?= date('d/m/Y H:i', strtotime($c['date_commentaire'])) ?></span>
                            </div>
                            <p class="mb-0 text-dark"><?= nl2br(htmlspecialchars($c['libelleCommentaire'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($erreur)): ?>
            <div class="alert alert-danger py-2"><?= $erreur ?></div>
        <?php endif; ?>

        <div class="card p-3 shadow-sm mb-5">
            <form method="POST">
                <div class="mb-3">
                    <label for="libelleCommentaire" class="form-label fw-bold">Votre réponse :</label>
                    <textarea name="libelleCommentaire" id="libelleCommentaire" class="form-control" rows="3" placeholder="Écrivez votre message ici..." required></textarea>
                </div>
                <button type="submit" name="action_commentaire" class="btn btn-success w-100">Répondre ➔</button>
            </form>
        </div>

    </div>
</body>
</html>
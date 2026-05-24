<?php
session_start();
require_once 'sql.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id_user   = $_SESSION['user_id'];
$role_user = $_SESSION['user_role'];
$nom_user  = $_SESSION['user_nom'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Tableau de bord - Helpdesk</title>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Helpdesk SIO</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">
                    Bonjour, <strong><?= htmlspecialchars($nom_user) ?></strong> 
                    <span class="badge bg-secondary"><?= ucfirst($role_user) ?></span>
                </span>
                <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container">

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $role_user === 'technicien') {
            $id_ticket = intval($_POST['id_ticket']);
            $nouveau_statut = intval($_POST['id_statut']);
            
            if ($id_ticket > 0 && $nouveau_statut > 0) {
                modifierStatutTicket($id_ticket, $nouveau_statut);
                header('Location: dashboard.php');
                exit;
            }
        }
        ?>

        <?php if ($role_user === 'client'): 
            $tickets = obtenirTicketsActifsClient($id_user);
        ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Mes tickets actifs <small class="text-muted">(Ouverts & En cours)</small></h2>
                <a href="creer_ticket.php" class="btn btn-success">➕ Ouvrir un nouveau ticket</a>
            </div>

            <div class="card shadow-sm">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Date de création</th>
                            <th>Titre (Cliquer pour discuter)</th>
                            <th>Description</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tickets)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Vous n'avez aucun ticket actif en cours.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($tickets as $t): ?>
                                <tr class="align-middle">
                                    <td><?= date('d/m/Y H:i', strtotime($t['date_creation'])) ?></td>
                                    <td>
                                        <a href="ticket_details.php?id=<?= $t['id'] ?>" class="text-decoration-none fw-bold text-primary">
                                            📂 <?= htmlspecialchars($t['titre']) ?>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars($t['description']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $t['statut_nom'] == 'Ouvert' ? 'danger' : 'warning text-dark' ?>">
                                            <?= htmlspecialchars($t['statut_nom']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($role_user === 'technicien'): 
            $tickets = obtenirTicketsAssignesTech($id_user);
            $liste_statuts = obtenirTousLesStatuts();
        ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Mes tickets en cours</h2>
                <a href="gestion_tickets.php" class="btn btn-primary">🔍 Voir les tickets non assignés & clôturés</a>
            </div>

            <div class="card shadow-sm">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Auteur</th>
                            <th>Titre (Cliquer pour discuter)</th>
                            <th>Description</th>
                            <th>Statut actuel</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tickets)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Aucun ticket "En cours" ne vous est assigné. Allez en récupérer dans l'espace global !
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($tickets as $t): ?>
                                <tr class="align-middle">
                                    <td><?= date('d/m/Y H:i', strtotime($t['date_creation'])) ?></td>
                                    <td><?= htmlspecialchars($t['client_nom']) ?></td>
                                    <td>
                                        <a href="ticket_details.php?id=<?= $t['id'] ?>" class="text-decoration-none fw-bold text-primary">
                                            📂 <?= htmlspecialchars($t['titre']) ?>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars($t['description']) ?></td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            <?= htmlspecialchars($t['statut_nom']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" class="d-flex gap-2" style="max-width: 220px;">
                                            <input type="hidden" name="id_ticket" value="<?= $t['id'] ?>">
                                            <select name="id_statut" class="form-select form-select-sm">
                                                <?php foreach ($liste_statuts as $st): ?>
                                                    <option value="<?= $st['id'] ?>" <?= $t['id_statut'] == $st['id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($st['libelle']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn btn-primary btn-sm">OK</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>
            <div class="alert alert-danger my-4 text-center shadow-sm">
                <h4 class="alert-heading fw-bold">Erreur de rôle</h4>
                <p class="mb-0">Votre rôle (<strong><?= htmlspecialchars($role_user) ?></strong>) n'existe pas dans le système.</p>
                <hr>
                <a href="logout.php" class="btn btn-danger btn-sm">Retourner à la connexion</a>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>
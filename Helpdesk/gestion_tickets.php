<?php
session_start();
require_once 'sql.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'technicien') {
    header('Location: dashboard.php');
    exit;
}

$id_tech = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Gestion Globale des Tickets - Helpdesk</title>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Helpdesk SIO - Espace Tech</span>
            <div class="d-flex align-items-center gap-3">
                <a href="dashboard.php" class="btn btn-outline-light btn-sm">🏠 Mon Tableau de Bord</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container">

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_prendre'])) {
            $id_ticket_a_prendre = intval($_POST['id_ticket']);
            if ($id_ticket_a_prendre > 0) {
                sApproprierTicket($id_ticket_a_prendre, $id_tech);
                header('Location: gestion_tickets.php');
                exit;
            }
        }

        $tickets_sans_tech = obtenirTicketsNonAssignes();
        $tickets_clotures = obtenirTicketsClotures();
        ?>

        <div class="mb-5">
            <h3 class="text-warning fw-bold mb-3">📥 Tickets non assignés (À prendre en charge)</h3>
            <div class="card shadow-sm">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-warning">
                        <tr>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tickets_sans_tech)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Super ! Aucun ticket en attente de prise en charge.</td></tr>
                        <?php else: ?>
                            <?php foreach ($tickets_sans_tech as $t): ?>
                                <tr class="align-middle">
                                    <td><?= date('d/m/Y H:i', strtotime($t['date_creation'])) ?></td>
                                    <td><?= htmlspecialchars($t['client_nom']) ?></td>
                                    <td><strong><?= htmlspecialchars($t['titre']) ?></strong></td>
                                    <td><?= htmlspecialchars($t['description']) ?></td>
                                    <td>
                                        <form method="POST">
                                            <input type="hidden" name="id_ticket" value="<?= $t['id'] ?>">
                                            <button type="submit" name="action_prendre" class="btn btn-success btn-sm">🛠️ M'approprier le ticket</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>


        <div class="mb-5">
            <h3 class="text-secondary fw-bold mb-3">✅ Historique des tickets clôturés</h3>
            <div class="card shadow-sm">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th>Date Création</th>
                            <th>Client</th>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Technicien ayant géré</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tickets_clotures)): ?>
                            <tr><td colspan="6" class="text-center py-4 text-muted">Aucun ticket n'a encore été clôturé.</td></tr>
                        <?php else: ?>
                            <?php foreach ($tickets_clotures as $t): ?>
                                <tr class="align-middle text-muted">
                                    <td><?= date('d/m/Y H:i', strtotime($t['date_creation'])) ?></td>
                                    <td><?= htmlspecialchars($t['client_nom']) ?></td>
                                    <td><del><?= htmlspecialchars($t['titre']) ?></del></td>
                                    <td><?= htmlspecialchars($t['description']) ?></td>
                                    <td><em><?= htmlspecialchars($t['tech_nom'] ?? 'Non renseigné') ?></em></td>
                                    <td><span class="badge bg-success">Clôturé</span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>
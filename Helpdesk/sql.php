<?php

require_once 'db.php';


function verifierConnexion($login, $password) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT u.*, r.libelle AS role_nom 
            FROM utilisateurs u 
            JOIN roles r ON u.id_role = r.id 
            WHERE u.login = ?
        ");
        
        $stmt->execute([$login]);
        $user = $stmt->fetch(); 

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            return $user; 
        }

        return false; 
        
    } catch (PDOException $e) {
        return false; 
    }
}

function inscrireUtilisateur($nom, $login, $email, $mot_de_passe_hache) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO utilisateurs (nom, login, email, mot_de_passe, id_role) 
            VALUES (?, ?, ?, ?, 1)
        ");
        
        return $stmt->execute([$nom, $login, $email, $mot_de_passe_hache]);
        
    } catch (PDOException $e) {

        return false;
    }
}

function obtenirTicketsActifsClient($id_client) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT t.id, t.titre, t.description, t.date_creation, s.libelle AS statut_nom 
            FROM tickets t 
            JOIN ticketStatus s ON t.id_statut = s.id 
            WHERE t.id_client = ? AND t.id_statut IN (1, 2) -- 1 = Ouvert, 2 = En cours
            ORDER BY t.date_creation DESC
        ");
        $stmt->execute([$id_client]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function obtenirTousLesStatuts() {
    global $pdo;
    try {
        return $pdo->query("SELECT * FROM ticketStatus")->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function modifierStatutTicket($id_ticket, $id_statut) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE tickets SET id_statut = ? WHERE id = ?");
        return $stmt->execute([$id_statut, $id_ticket]);
    } catch (PDOException $e) {
        return false;
    }
}

function obtenirTicketsNonAssignes() {
    global $pdo;
    try {
        $stmt = $pdo->query("
            SELECT t.id, t.titre, t.description, t.date_creation, u.nom AS client_nom, s.libelle AS statut_nom 
            FROM tickets t 
            JOIN utilisateurs u ON t.id_client = u.id 
            JOIN ticketStatus s ON t.id_statut = s.id 
            WHERE t.id_technicien IS NULL
            ORDER BY t.date_creation ASC
        ");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function obtenirTicketsClotures() {
    global $pdo;
    try {
        $stmt = $pdo->query("
            SELECT t.id, t.titre, t.description, t.date_creation, 
                   u_client.nom AS client_nom, u_tech.nom AS tech_nom, s.libelle AS statut_nom 
            FROM tickets t 
            JOIN utilisateurs u_client ON t.id_client = u_client.id 
            LEFT JOIN utilisateurs u_tech ON t.id_technicien = u_tech.id 
            JOIN ticketStatus s ON t.id_statut = s.id 
            WHERE t.id_statut = 3 -- 3 = Clôturé
            ORDER BY t.date_creation DESC
        ");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function obtenirTicketsAssignesTech($id_technicien) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT t.id, t.titre, t.description, t.date_creation, t.id_statut,
                   u.nom AS client_nom, s.libelle AS statut_nom 
            FROM tickets t 
            JOIN utilisateurs u ON t.id_client = u.id 
            JOIN ticketStatus s ON t.id_statut = s.id 
            WHERE t.id_technicien = ? 
              AND t.id_statut = 2
            ORDER BY t.date_creation DESC
        ");
        $stmt->execute([$id_technicien]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function sApproprierTicket($id_ticket, $id_technicien) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            UPDATE tickets 
            SET id_technicien = ?, id_statut = 2 -- 2 = En cours
            WHERE id = ? AND id_technicien IS NULL
        ");
        return $stmt->execute([$id_technicien, $id_ticket]);
    } catch (PDOException $e) {
        return false;
    }
}

function ajouterTicket($titre, $description, $id_client) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            INSERT INTO tickets (titre, description, id_client, id_statut, id_technicien) 
            VALUES (?, ?, ?, 1, NULL)
        ");
        return $stmt->execute([$titre, $description, $id_client]);
    } catch (PDOException $e) {
        return false;
    }
}

function obtenirTicketParId($id_ticket) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, s.libelle AS statut_nom, 
                   u_client.nom AS client_nom, u_tech.nom AS tech_nom
            FROM tickets t
            JOIN ticketStatus s ON t.id_statut = s.id
            JOIN utilisateurs u_client ON t.id_client = u_client.id
            LEFT JOIN utilisateurs u_tech ON t.id_technicien = u_tech.id
            WHERE t.id = ?
        ");
        $stmt->execute([$id_ticket]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return false;
    }
}

function obtenirCommentairesTicket($id_ticket) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, u.nom AS auteur_nom, r.libelle AS auteur_role
            FROM commentaires c
            JOIN utilisateurs u ON c.id_utilisateur = u.id
            JOIN roles r ON u.id_role = r.id
            WHERE c.id_ticket = ?
            ORDER BY c.date_commentaire ASC
        ");
        $stmt->execute([$id_ticket]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function ajouterCommentaire($id_ticket, $id_utilisateur, $libelleCommentaire) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            INSERT INTO commentaires (id_ticket, id_utilisateur, libelleCommentaire) 
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([$id_ticket, $id_utilisateur, $libelleCommentaire]);
    } catch (PDOException $e) {
        return false;
    }
}
?>
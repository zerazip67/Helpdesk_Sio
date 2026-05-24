<?php
require_once 'db.php';

$nom = "Jean dupont";
$login = "jdupont";
$email = "jdupont@test.com";
$password_clair = "jdupont"; 
$id_role_tech = 2; 

$password_hache = password_hash($password_clair, PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("
        INSERT INTO utilisateurs (nom, login, email, mot_de_passe, id_role) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([$nom, $login, $email, $password_hache, $id_role_tech]);
    
    echo "<h3>Le compte Technicien a été créé avec succès !</h3>";
    echo "Login : <code>" . $login . "</code><br>";
    echo "Mot de passe : <code>" . $password_clair . "</code>";

} catch (PDOException $e) {
    echo "Erreur : L'identifiant ou l'email existe déjà. " . $e->getMessage();
}
?>
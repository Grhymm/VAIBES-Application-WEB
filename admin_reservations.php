<?php
// admin_reservations.php

session_start();

// VÉRIFICATION DE SÉCURITÉ : Redirige si l'utilisateur n'est pas connecté
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Configuration de la Base de Données
$servername = "localhost";
$username = "votre_utilisateur_db"; 
$password = "votre_mot_de_passe_db"; 
$dbname = "votre_nom_de_base_de_donnees"; 

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer toutes les réservations
    $stmt = $conn->prepare("SELECT id, nom, prenom, email, pack_choisi, statut FROM reservations ORDER BY date_reservation DESC");
    $stmt->execute();
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    echo "Erreur de connexion/récupération : " . $e->getMessage();
    $reservations = [];
}
$conn = null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Administration Réservations</title>
    </head>
<body>
    <h1>Liste des Réservations</h1>
    
    <a href="logout.php" style="float: right; margin-bottom: 20px;">Se Déconnecter</a>

    <table border="1">
        </table>
</body>
</html>
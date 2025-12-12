<?php
// Configuration de la Base de Données
$servername = "localhost";
$username = "votre_utilisateur_db"; // À modifier
$password = "votre_mot_de_passe_db"; // À modifier
$dbname = "votre_nom_de_base_de_donnees"; // À modifier

// Récupération des données du formulaire (Sécurité : filtrage)
$nom = filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_STRING);
$prenom = filter_input(INPUT_POST, 'prenom', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$telephone = filter_input(INPUT_POST, 'telephone', FILTER_SANITIZE_STRING);
$passeport = filter_input(INPUT_POST, 'passeport', FILTER_SANITIZE_STRING);
$pack_choisi = filter_input(INPUT_POST, 'pack_choisi', FILTER_SANITIZE_STRING);


// Vérification des champs requis
if (empty($nom) || empty($prenom) || empty($email) || empty($telephone) || empty($passeport) || empty($pack_choisi)) {
    // Rediriger l'utilisateur vers le formulaire avec un message d'erreur
    header("Location: formulaire_reservation.php?error=champs_manquants");
    exit();
}

try {
    // Création de la connexion PDO
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Préparation de la requête d'insertion (méthode sécurisée avec requêtes préparées)
    $stmt = $conn->prepare("INSERT INTO reservations (nom, prenom, email, telephone, numero_passeport, pack_choisi) 
                            VALUES (:nom, :prenom, :email, :telephone, :passeport, :pack)");

    // Liaison des paramètres
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':telephone', $telephone);
    $stmt->bindParam(':passeport', $passeport);
    $stmt->bindParam(':pack', $pack_choisi);

    // Exécution
    $stmt->execute();

    // Redirection après succès
    header("Location: confirmation.html?success=true&pack=" . urlencode($pack_choisi));
    exit();

} catch(PDOException $e) {
    // En cas d'erreur de base de données
    echo "Erreur : " . $e->getMessage();
    // Vous pouvez aussi rediriger vers une page d'erreur
    // header("Location: erreur.html");
    // exit();
}

// Fermeture de la connexion
$conn = null;
?>
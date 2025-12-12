<?php
// On récupère le nom du pack depuis l'URL pour l'afficher
$pack_nom = "votre réservation";
if (isset($_GET['pack'])) {
    $pack_choisi = htmlspecialchars($_GET['pack']);
    // Logique simple pour rendre le nom plus lisible
    if ($pack_choisi === 'basique') {
        $pack_nom = "le **Pack Basique**";
    } elseif ($pack_choisi === 'full') {
        $pack_nom = "le **Pack FULL Parcours**";
    } else {
        $pack_nom = "votre réservation";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de Réservation | Vaibes</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

    <header id="header">
        <div class="container">
            <div class="logo">
                <a href="Index.html">
                    <img src="Images/vaibes-logo.png" alt="Logo Vaibes">
                </a>
            </div> 
            <nav id="navbar">
                <a href="Index.html" class="nav-link">Accueil</a>
                <a href="packs.html" class="nav-link">NOS PACKS</a>
                <a href="about.html" class="nav-link">À Propos</a>
            </nav>
            <div class="header-actions">
                <a href="panier.html" class="cart-icon-link" aria-label="Voir le Panier">
                    <span class="cart-icon">🛒</span>
                    <span id="cart-count" class="cart-badge">0</span> </a>
                <a href="contact.html" class="cta-contact">Contactez-nous</a>
            </div>
        </div>
    </header>

    <section id="confirmation-message" class="section-padding text-center">
        <div class="container">
            
            <span class="icon-success">🎉</span>
            <h1 class="section-title">Félicitations ! Réservation Réussie.</h1>
            
            <div class="confirmation-box">
                <p class="lead-text">
                    Nous avons bien reçu vos informations pour <?php echo $pack_nom; ?>.
                </p>
                
                <h2>Prochaines Étapes :</h2>
                <ul class="steps-list">
                    <li>**1. Vérification :** Un e-mail de confirmation détaillé (récapitulatif et procédure de paiement) vous a été envoyé à l'adresse fournie.</li>
                    <li>**2. Contact :** Un membre de l'équipe Vaibes vous contactera sous **24 heures ouvrées** sur votre numéro de téléphone pour finaliser les détails (choix de la catégorie d'hébergement, etc.).</li>
                    <li>**3. Paiement :** Vous pourrez ensuite procéder au paiement selon la méthode convenue.</li>
                </ul>
                
                <p class="reassurance-text">
                    Merci pour votre confiance. Préparez-vous à vivre une aventure inoubliable !
                </p>
                
                <a href="Index.html" class="cta-hero margin-top-20">RETOUR À L'ACCUEIL</a>
                <a href="contact.html" class="cta-secondary">BESOIN D'AIDE ?</a>
            </div>
            
        </div>
    </section>

    <footer id="footer">
        </footer>
    
    <script src="main.js"></script>
</body>
</html>
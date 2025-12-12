<?php
// 1. Récupérer le pack choisi depuis l'URL
$pack_choisi = isset($_GET['pack']) ? htmlspecialchars($_GET['pack']) : 'Non spécifié';

// 2. Définir les détails pour le récapitulatif
$packs_details = [
    'basique' => [
        'titre' => 'Pack Basique',
        'prix' => '[Prix Basique] FCFA',
        'description' => 'Phases de Poule',
    ],
    'full' => [
        'titre' => 'Pack FULL Parcours',
        'prix' => '[Prix Full] FCFA',
        'description' => 'Jusqu’à la Finale',
    ],
];

$details = $packs_details[$pack_choisi] ?? $packs_details['basique'];
?>

<section id="checkout" class="section-padding">
    <div class="container">
        <h2 class="section-title">Finalisez Votre Réservation</h2>
        
        <div class="checkout-grid">
            
            <div class="cart-summary-area">
                <h3>Récapitulatif de votre Pack</h3>
                <div class="pack-recap">
                    <h4><?php echo $details['titre']; ?></h4>
                    <p>**Description :** <?php echo $details['description']; ?></p>
                    <p class="grand-total">**Prix :** <?php echo $details['prix']; ?></p>
                </div>
                <a href="packs.html" class="back-to-packs">← Modifier ma sélection de Packs</a>
            </div>

            <div class="payment-form-area">
                <h3>Vos Informations Personnelles</h3>
                <form id="reservationForm" action="traiter_reservation.php" method="POST">
                    
                    <input type="hidden" name="pack_choisi" value="<?php echo $pack_choisi; ?>">
                    
                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" id="nom" name="nom" required>
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" id="prenom" name="prenom" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Adresse E-mail *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="telephone">Numéro de Téléphone *</label>
                        <input type="tel" id="telephone" name="telephone" required>
                    </div>
                    <div class="form-group">
                        <label for="passeport">Numéro de Passeport *</label>
                        <input type="text" id="passeport" name="passeport" required>
                    </div>

                    <button type="submit" class="cta-place-order">
                        <i class="icon-lock">🔒</i> VALIDER MA RÉSERVATION
                    </button>

                </form>
            </div>
        </div>
        
    </div>
</section>
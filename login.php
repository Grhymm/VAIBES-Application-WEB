<?php
// login.php

session_start();
$erreur_message = '';

// --- CONFIGURATION SÉCURISÉE ---
// NOTE : En production, les identifiants devraient être chiffrés (hashés) et non en clair.
// Pour cet exemple, nous utilisons des valeurs en clair.
$USER = 'admin_vaibes'; 
$PASS = 'MotDePasseTresSecret123!'; 
// -------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Vérification simple des identifiants
    if ($username === $USER && $password === $PASS) {
        // Succès : Crée la session d'authentification
        $_SESSION['logged_in'] = true;
        
        // Redirection vers l'interface d'administration
        header('Location: admin_reservations.php');
        exit();
    } else {
        $erreur_message = 'Nom d\'utilisateur ou mot de passe incorrect.';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Administration</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f9; }
        .login-box { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; margin: 8px 0 20px 0; display: inline-block; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #004d99; color: white; padding: 14px 20px; margin: 8px 0; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Espace Administration Vaibes</h2>
        <?php if ($erreur_message): ?>
            <p class="error"><?php echo $erreur_message; ?></p>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <label for="username">Utilisateur:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Mot de Passe:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Se Connecter</button>
        </form>
    </div>
</body>
</html>
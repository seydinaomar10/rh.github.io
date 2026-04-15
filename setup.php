<?php
/**
 * Script d'initialisation des données de démonstration
 * À exécuter une seule fois après l'installation
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$success = false;

// Créer les utilisateurs de démonstration
try {
    $utilisateurs_demo = [
        ['admin@sirh.fr', 'admin', 'admin123', 'admin'],
        ['rh@sirh.fr', 'rh', 'rh123', 'rh'],
        ['employe@sirh.fr', 'employe', 'emp123', 'employe'],
    ];

    foreach ($utilisateurs_demo as $utilisateur) {
        creerUtilisateur($utilisateur[0], $utilisateur[1], $utilisateur[2], $utilisateur[3]);
    }

    $success = true;
} catch (Exception $e) {
    $success = false;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initialisation SIRH MVP</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="card">
        <h1>Initialisation du SIRH MVP</h1>

        <?php if ($success): ?>
            <p style="color: green; font-weight: bold;">✓ Initialisation réussie !</p>
            <p>Les utilisateurs de démonstration ont été créés. Vous pouvez maintenant :</p>
            <ul>
                <li><strong>Admin :</strong> admin@sirh.fr / admin123</li>
                <li><strong>RH :</strong> rh@sirh.fr / rh123</li>
                <li><strong>Employé :</strong> employe@sirh.fr / emp123</li>
            </ul>
            <p><a href="login.php">Aller à la page de connexion</a></p>
        <?php else: ?>
            <p style="color: red; font-weight: bold;">✗ Les utilisateurs existent déjà ou une erreur s'est produite.</p>
            <p><a href="index.php">Retour</a></p>
        <?php endif; ?>
    </main>
</body>
</html>

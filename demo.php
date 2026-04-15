<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Démonstration fonctionnelle</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Démonstration fonctionnelle</h1>
    </header>

    <nav class="main-nav">
        <a href="index.php">Dashboard</a>
        <a href="employes/list.php">Employés</a>
        <a href="conges/index.php">Congés</a>
        <a href="paie/index.php">Paie</a>
        <a href="demo.php" class="active">Démonstration</a>
    </nav>

    <main class="card">
        <section>
            <h2>Objectif</h2>
            <p>Montrer le fonctionnement complet du SIRH MVP : gestion des employés, traitements des demandes de congé et calcul de paie.</p>
        </section>

        <section>
            <h2>Étapes de démonstration</h2>
            <ol>
                <li>Vérifier le tableau de bord principal avec les compteurs d'employés, de congés et de bulletins.</li>
                <li>Ajouter un employé via <strong>Employés → Ajouter un nouvel employé</strong>.</li>
                <li>Créer une demande de congé depuis <strong>Congés → Nouvelle demande</strong> et la valider.</li>
                <li>Calculer la paie dans <strong>Paie → Calculer une paie</strong> pour un employé, prendre en compte les absences et les primes.</li>
                <li>Consulter l'historique des bulletins depuis <strong>Paie → Voir l'historique des bulletins</strong> et ouvrir un bulletin détaillé.</li>
            </ol>
        </section>

        <section>
            <h2>Fonctionnalités couvertes</h2>
            <ul>
                <li>Ajout, modification, suppression et consultation des employés.</li>
                <li>Gestion des demandes de congé avec validation.</li>
                <li>Calcul de paie intégrant salaire de base, primes, heures supplémentaires et retenues.</li>
                <li>Historique des bulletins de paie et consultation détaillée.</li>
            </ul>
        </section>

        <section>
            <h2>Liens rapides</h2>
            <p><a href="employes/list.php">Accéder à la gestion des employés</a></p>
            <p><a href="conges/index.php">Accéder au module congés</a></p>
            <p><a href="paie/index.php">Accéder au module paie</a></p>
        </section>
    </main>
</body>
</html>

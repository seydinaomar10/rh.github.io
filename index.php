<?php
require_once __DIR__ . '/auth.php';

requerirAuthentification();

$employeeCount = $pdo->query('SELECT COUNT(*) FROM employe')->fetchColumn();
$absenceCount = $pdo->query('SELECT COUNT(*) FROM absence')->fetchColumn();
$paieCount = $pdo->query('SELECT COUNT(*) FROM paie')->fetchColumn();

$utilisateur = obtenirUtilisateur();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIRH MVP - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .user-info {
            color: white;
            font-size: 14px;
        }

        .user-info strong {
            display: block;
            font-size: 12px;
            opacity: 0.9;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 16px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body>
    <header>
        <div class="header-top">
            <div>
                <h1>SIRH MVP</h1>
                <p>Tableau de bord - gestion administrative, congés et paie</p>
            </div>
            <div class="user-info">
                <strong><?php echo htmlspecialchars($utilisateur['nom_utilisateur']); ?></strong>
                <div><?php echo strtoupper($utilisateur['role']); ?></div>
                <a href="logout.php" class="logout-btn">Déconnexion</a>
            </div>
        </div>
    </header>

    <nav class="main-nav">
        <a href="index.php" class="active">Dashboard</a>
        <a href="employes/list.php">Employés</a>
        <a href="conges/index.php">Congés</a>
        <a href="paie/index.php">Paie</a>
        <a href="demo.php">Démonstration</a>
        <?php if (aRole('admin')): ?>
            <a href="admin/users.php">Admin - Utilisateurs</a>
        <?php endif; ?>
    </nav>

    <main>
        <section class="dashboard-grid">
            <article class="dashboard-card">
                <h2>Employés</h2>
                <p class="dashboard-value"><?php echo htmlspecialchars($employeeCount); ?></p>
                <p>Nombre total d'employés</p>
                <p><a href="employes/list.php">Voir les employés</a></p>
            </article>

            <article class="dashboard-card">
                <h2>Demandes de congé</h2>
                <p class="dashboard-value"><?php echo htmlspecialchars($absenceCount); ?></p>
                <p>Demandes enregistrées</p>
                <p><a href="conges/list.php">Voir les congés</a></p>
            </article>

            <article class="dashboard-card">
                <h2>Bulletins</h2>
                <p class="dashboard-value"><?php echo htmlspecialchars($paieCount); ?></p>
                <p>Bulletins de paie créés</p>
                <p><a href="paie/list.php">Voir les bulletins</a></p>
            </article>

            <article class="dashboard-card">
                <h2>Démonstration</h2>
                <p>Guide de démonstration fonctionnelle du MVP</p>
                <p><a href="demo.php">Voir la démonstration</a></p>
            </article>
        </section>
    </main>
</body>
</html>

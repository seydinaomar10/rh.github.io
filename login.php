<?php
require_once __DIR__ . '/config.php';
session_start();

$erreur = '';

// Si déjà connecté, aller au dashboard
if (isset($_SESSION['utilisateur_id'])) {
    header('Location: index.php');
    exit;
}

// Traiter la connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $motdepasse = $_POST['motdepasse'] ?? '';
    
    if (empty($email) || empty($motdepasse)) {
        $erreur = 'Email et mot de passe requis';
    } else {
        require_once __DIR__ . '/auth.php';
        
        if (seConnecter($email, $motdepasse)) {
            // Redirection après connexion
            $redirection = $_SESSION['redirection'] ?? 'index.php';
            unset($_SESSION['redirection']);
            header('Location: ' . $redirection);
            exit;
        } else {
            $erreur = 'Email ou mot de passe incorrect';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SIRH MVP</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #1f497d 0%, #163d68 100%);
        }

        .login-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            color: #1f497d;
            margin: 0 0 10px 0;
            font-size: 28px;
        }

        .login-header p {
            color: #666;
            margin: 0;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2b2b2b;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd0d8;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #1f497d;
            box-shadow: 0 0 0 3px rgba(31, 73, 125, 0.1);
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background: #1f497d;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        .submit-btn:hover {
            background: #163d68;
        }

        .demo-info {
            background: #f0f4f8;
            border-left: 4px solid #1f497d;
            padding: 12px;
            margin-top: 20px;
            border-radius: 4px;
            font-size: 13px;
            color: #555;
        }

        .demo-info strong {
            display: block;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>SIRH MVP</h1>
            <p>Système de gestion du personnel</p>
        </div>

        <?php if (!empty($erreur)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($erreur); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="email">Email ou Nom d'utilisateur</label>
                <input type="text" id="email" name="email" placeholder="admin@sirh.fr" required autofocus>
            </div>

            <div class="form-group">
                <label for="motdepasse">Mot de passe</label>
                <input type="password" id="motdepasse" name="motdepasse" placeholder="Entrez votre mot de passe" required>
            </div>

            <button type="submit" class="submit-btn">Se connecter</button>
        </form>

        <div class="demo-info">
            <strong>Identifiants de démonstration :</strong>
            <div>Admin : <code>admin@sirh.fr</code> / <code>admin123</code></div>
            <div>RH : <code>rh@sirh.fr</code> / <code>rh123</code></div>
            <div>Employé : <code>employe@sirh.fr</code> / <code>emp123</code></div>
        </div>
    </div>
</body>
</html>

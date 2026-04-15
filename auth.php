<?php
/**
 * Système d'authentification et d'autorisation
 * SIRH MVP - Phase 6.1
 */

session_start();

require_once __DIR__ . '/config.php';

/**
 * Vérifier si l'utilisateur est connecté
 */
function estConnecte() {
    return isset($_SESSION['utilisateur_id']) && !empty($_SESSION['utilisateur_id']);
}

/**
 * Vérifier si l'utilisateur a un rôle spécifique
 * @param string|array $roles Rôle(s) à vérifier
 * @return bool
 */
function aRole($roles) {
    if (!estConnecte()) {
        return false;
    }
    
    if (is_string($roles)) {
        $roles = [$roles];
    }
    
    return in_array($_SESSION['role'], $roles);
}

/**
 * Obtenir les informations de l'utilisateur connecté
 * @return array|null
 */
function obtenirUtilisateur() {
    if (!estConnecte()) {
        return null;
    }
    
    global $pdo;
    $stmt = $pdo->prepare('SELECT id, nom_utilisateur, email, role, employe_id FROM utilisateur WHERE id = :id AND statut = :statut');
    $stmt->execute([':id' => $_SESSION['utilisateur_id'], ':statut' => 'actif']);
    return $stmt->fetch();
}

/**
 * Se connecter avec email et mot de passe
 * @param string $email
 * @param string $motdepasse
 * @return bool
 */
function seConnecter($email, $motdepasse) {
    global $pdo;
    
    $stmt = $pdo->prepare('SELECT id, nom_utilisateur, email, role, mot_de_passe, employe_id FROM utilisateur WHERE (email = :email OR nom_utilisateur = :email) AND statut = :statut');
    $stmt->execute([':email' => $email, ':statut' => 'actif']);
    $utilisateur = $stmt->fetch();
    
    if (!$utilisateur) {
        return false;
    }
    
    if (!password_verify($motdepasse, $utilisateur['mot_de_passe'])) {
        return false;
    }
    
    // Enregistrer la session
    $_SESSION['utilisateur_id'] = $utilisateur['id'];
    $_SESSION['nom_utilisateur'] = $utilisateur['nom_utilisateur'];
    $_SESSION['email'] = $utilisateur['email'];
    $_SESSION['role'] = $utilisateur['role'];
    $_SESSION['employe_id'] = $utilisateur['employe_id'];
    
    // Mettre à jour la date de dernière connexion
    $stmt = $pdo->prepare('UPDATE utilisateur SET date_derniere_connexion = NOW() WHERE id = :id');
    $stmt->execute([':id' => $utilisateur['id']]);
    
    // Logger l'action
    enregistrerLog('connexion', 'utilisateur', $utilisateur['id'], ['ip' => $_SERVER['REMOTE_ADDR']]);
    
    return true;
}

/**
 * Se déconnecter
 */
function seDeconnecter() {
    if (estConnecte()) {
        enregistrerLog('deconnexion', 'utilisateur', $_SESSION['utilisateur_id'], ['ip' => $_SERVER['REMOTE_ADDR']]);
    }
    
    session_destroy();
    header('Location: login.php');
    exit;
}

/**
 * Enregistrer une action dans le journal d'audit
 * @param string $action Nom de l'action
 * @param string $entite Type d'entité (utilisateur, employe, etc.)
 * @param int $entite_id ID de l'entité
 * @param array $details Détails supplémentaires
 */
function enregistrerLog($action, $entite, $entite_id, $details = []) {
    global $pdo;
    
    $utilisateur_id = estConnecte() ? $_SESSION['utilisateur_id'] : null;
    $adresse_ip = $_SERVER['REMOTE_ADDR'] ?? null;
    
    $stmt = $pdo->prepare('INSERT INTO audit_log (utilisateur_id, action, entite, entite_id, details, adresse_ip) VALUES (:utilisateur_id, :action, :entite, :entite_id, :details, :adresse_ip)');
    $stmt->execute([
        ':utilisateur_id' => $utilisateur_id,
        ':action' => $action,
        ':entite' => $entite,
        ':entite_id' => $entite_id,
        ':details' => !empty($details) ? json_encode($details) : null,
        ':adresse_ip' => $adresse_ip,
    ]);
}

/**
 * Exiger l'authentification
 * Redirige vers login si pas connecté
 */
function requerirAuthentification() {
    if (!estConnecte()) {
        $_SESSION['redirection'] = $_SERVER['REQUEST_URI'] ?? 'index.php';
        header('Location: login.php');
        exit;
    }
}

/**
 * Exiger un rôle spécifique
 * @param string|array $roles
 */
function requerirRole($roles) {
    requerirAuthentification();
    
    if (!aRole($roles)) {
        http_response_code(403);
        die('Accès refusé. Vous n\'avez pas les permissions nécessaires.');
    }
}

/**
 * Créer un nouvel utilisateur
 * @param string $email
 * @param string $nom_utilisateur
 * @param string $motdepasse
 * @param string $role
 * @param int $employe_id (optionnel)
 * @return bool
 */
function creerUtilisateur($email, $nom_utilisateur, $motdepasse, $role = 'employe', $employe_id = null) {
    global $pdo;
    
    // Vérifier que l'email et le nom d'utilisateur ne sont pas déjà utilisés
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE email = :email OR nom_utilisateur = :nom_utilisateur');
    $stmt->execute([':email' => $email, ':nom_utilisateur' => $nom_utilisateur]);
    
    if ($stmt->fetchColumn() > 0) {
        return false;
    }
    
    $motdepasse_hash = password_hash($motdepasse, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare('INSERT INTO utilisateur (email, nom_utilisateur, mot_de_passe, role, employe_id) VALUES (:email, :nom_utilisateur, :mot_de_passe, :role, :employe_id)');
    $resultat = $stmt->execute([
        ':email' => $email,
        ':nom_utilisateur' => $nom_utilisateur,
        ':mot_de_passe' => $motdepasse_hash,
        ':role' => $role,
        ':employe_id' => $employe_id,
    ]);
    
    if ($resultat) {
        enregistrerLog('creation_utilisateur', 'utilisateur', $pdo->lastInsertId(), ['role' => $role]);
    }
    
    return $resultat;
}

/**
 * Obtenir la liste des utilisateurs (admin seulement)
 * @return array
 */
function obtenirUtilisateurs() {
    global $pdo;
    
    $stmt = $pdo->query('SELECT u.id, u.email, u.nom_utilisateur, u.role, u.statut, u.date_creation, u.date_derniere_connexion, e.nom, e.prenom FROM utilisateur u LEFT JOIN employe e ON u.employe_id = e.id ORDER BY u.date_creation DESC');
    return $stmt->fetchAll();
}

/**
 * Mettre à jour le statut d'un utilisateur
 * @param int $utilisateur_id
 * @param string $statut
 * @return bool
 */
function mettreAJourStatutUtilisateur($utilisateur_id, $statut) {
    global $pdo;
    
    $stmt = $pdo->prepare('UPDATE utilisateur SET statut = :statut WHERE id = :id');
    $resultat = $stmt->execute([':statut' => $statut, ':id' => $utilisateur_id]);
    
    if ($resultat) {
        enregistrerLog('modification_utilisateur', 'utilisateur', $utilisateur_id, ['statut' => $statut]);
    }
    
    return $resultat;
}

/**
 * Changer le rôle d'un utilisateur
 * @param int $utilisateur_id
 * @param string $nouveau_role
 * @return bool
 */
function changerRoleUtilisateur($utilisateur_id, $nouveau_role) {
    global $pdo;
    
    $stmt = $pdo->prepare('UPDATE utilisateur SET role = :role WHERE id = :id');
    $resultat = $stmt->execute([':role' => $nouveau_role, ':id' => $utilisateur_id]);
    
    if ($resultat) {
        enregistrerLog('changement_role', 'utilisateur', $utilisateur_id, ['nouveau_role' => $nouveau_role]);
    }
    
    return $resultat;
}

/**
 * Réinitialiser le mot de passe d'un utilisateur
 * @param int $utilisateur_id
 * @param string $nouveau_motdepasse
 * @return bool
 */
function reinitialiserMotdepasse($utilisateur_id, $nouveau_motdepasse) {
    global $pdo;
    
    $motdepasse_hash = password_hash($nouveau_motdepasse, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare('UPDATE utilisateur SET mot_de_passe = :mot_de_passe WHERE id = :id');
    $resultat = $stmt->execute([':mot_de_passe' => $motdepasse_hash, ':id' => $utilisateur_id]);
    
    if ($resultat) {
        enregistrerLog('reinitialisation_motdepasse', 'utilisateur', $utilisateur_id);
    }
    
    return $resultat;
}
?>

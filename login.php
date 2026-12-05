<?php
require_once __DIR__ . '/includes/fonctions.php';

if (estConnecte()) {
    rediriger('admin/livres.php');
}

$erreur = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim((string) ($_POST['login'] ?? ''));
    $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

    if (!verifierCsrf()) {
        $erreur = 'Session expirée, merci de réessayer.';
    } elseif ($login === '' || $motDePasse === '') {
        $erreur = 'Veuillez remplir les deux champs.';
    } else {
        $utilisateur = trouverUtilisateur($login);
        if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['utilisateur'] = [
                'id' => (int) $utilisateur['id'],
                'login' => $utilisateur['login'],
                'role' => $utilisateur['role'],
            ];
            flash('succes', 'Bienvenue, ' . $utilisateur['login'] . ' !');
            rediriger('admin/livres.php');
        }
        $erreur = 'Identifiant ou mot de passe incorrect.';
    }
}

$titrePage = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<section class="connexion">
    <div class="connexion-visuel">
        <img src="img/favicon.png" alt="" width="64" height="64">
        <h2>Espace bibliothécaire</h2>
        <p>Gérez le catalogue de la médiathèque : ajoutez des ouvrages, mettez à jour les disponibilités et organisez les catégories.</p>
        <ul>
            <li>Ajout et modification des livres</li>
            <li>Gestion des catégories</li>
            <li>Accès protégé par session</li>
        </ul>
    </div>
    <div class="connexion-form">
        <h1>Connexion</h1>
        <p class="muted">Accès réservé au personnel de la médiathèque.</p>
        <?php if ($erreur !== ''): ?>
            <div class="alerte alerte-erreur"><?= e($erreur) ?></div>
        <?php endif; ?>
        <form method="post" action="login.php" class="formulaire" novalidate>
            <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
            <label>Identifiant
                <input type="text" name="login" value="<?= e($login) ?>" autocomplete="username" required autofocus>
            </label>
            <label>Mot de passe
                <input type="password" name="mot_de_passe" autocomplete="current-password" required>
            </label>
            <button type="submit" class="btn btn-primaire btn-plein">Se connecter</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

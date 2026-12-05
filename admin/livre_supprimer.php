<?php
require_once __DIR__ . '/../includes/fonctions.php';
exigerConnexion();

$id = lireId($_GET['id'] ?? null);
$livre = $id !== null ? getLivre($id) : null;

if ($livre === null) {
    flash('erreur', 'Livre introuvable.');
    rediriger('livres.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        flash('erreur', 'Session expirée, suppression annulée.');
    } else {
        supprimerLivre($id);
        flash('succes', '« ' . $livre['titre'] . ' » a été supprimé du catalogue.');
    }
    rediriger('livres.php');
}

$racine = '../';
$titrePage = 'Supprimer un livre';
$pageActive = 'admin';
require __DIR__ . '/../includes/header.php';
?>
<section class="section conteneur">
    <div class="confirmation">
        <?= couverture($livre, 'couverture-moyenne') ?>
        <div>
            <span class="surtitre surtitre-danger">Suppression définitive</span>
            <h1>Supprimer ce livre ?</h1>
            <p>Vous êtes sur le point de supprimer <strong>« <?= e($livre['titre']) ?> »</strong> de <?= e($livre['auteur']) ?> (<?= (int) $livre['annee'] ?>). Cette action est irréversible.</p>
            <form method="post" action="livre_supprimer.php?id=<?= (int) $id ?>" class="actions">
                <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
                <a class="btn btn-ghost" href="livres.php">Annuler</a>
                <button type="submit" class="btn btn-danger-plein">Oui, supprimer</button>
            </form>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

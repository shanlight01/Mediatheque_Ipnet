<?php
require_once __DIR__ . '/../includes/fonctions.php';
exigerConnexion();

$nom = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim((string) ($_POST['nom'] ?? ''));
    if (!verifierCsrf()) {
        $erreur = 'Session expirée, merci de réessayer.';
    } elseif ($nom === '') {
        $erreur = 'Le nom de la catégorie est obligatoire.';
    } elseif (mb_strlen($nom) > 100) {
        $erreur = 'Le nom ne doit pas dépasser 100 caractères.';
    } elseif (categorieExiste($nom)) {
        $erreur = 'Cette catégorie existe déjà.';
    } else {
        ajouterCategorie($nom);
        flash('succes', 'La catégorie « ' . $nom . ' » a été créée.');
        rediriger('categories.php');
    }
}

$categories = getCategories();

$racine = '../';
$titrePage = 'Catégories';
$pageActive = 'admin';
require __DIR__ . '/../includes/header.php';
?>
<section class="section conteneur">
    <div class="admin-tete">
        <div>
            <span class="surtitre">Administration</span>
            <h1>Catégories</h1>
        </div>
    </div>
    <?= ongletsAdmin('categories') ?>

    <div class="deux-colonnes">
        <div class="panneau">
            <table class="table">
                <thead><tr><th>#</th><th>Catégorie</th><th class="num">Livres</th><th class="num"></th></tr></thead>
                <tbody>
                <?php foreach ($categories as $categorie): ?>
                    <tr>
                        <td class="muted"><?= (int) $categorie['id'] ?></td>
                        <td><span class="puce" style="--h:<?= teinteCategorie((int) $categorie['id']) ?>"><?= e($categorie['nom']) ?></span></td>
                        <td class="num"><?= (int) $categorie['nb_livres'] ?></td>
                        <td class="num"><a class="lien" href="../catalogue.php?categorie=<?= (int) $categorie['id'] ?>">Voir →</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="panneau panneau-form">
            <h2 class="panneau-titre">Nouvelle catégorie</h2>
            <?php if ($erreur !== ''): ?>
                <div class="alerte alerte-erreur"><?= e($erreur) ?></div>
            <?php endif; ?>
            <form method="post" action="categories.php" class="formulaire" novalidate>
                <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
                <label>Nom
                    <input type="text" name="nom" maxlength="100" value="<?= e($nom) ?>" placeholder="Ex. : Philosophie" required>
                </label>
                <button type="submit" class="btn btn-primaire btn-plein">Ajouter la catégorie</button>
            </form>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

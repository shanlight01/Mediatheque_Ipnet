<?php
require_once __DIR__ . '/../includes/fonctions.php';
exigerConnexion();

$categories = getCategories();
$livre = ['titre' => '', 'auteur' => '', 'annee' => '', 'categorie_id' => '', 'prix' => '', 'disponible' => 1];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        $erreurs['global'] = 'Session expirée, merci de renvoyer le formulaire.';
    } else {
        [$livre, $erreurs] = validerLivre($_POST);
        if (!$erreurs) {
            ajouterLivre($livre);
            flash('succes', '« ' . $livre['titre'] . ' » a été ajouté au catalogue.');
            rediriger('livres.php');
        }
    }
}

$racine = '../';
$titrePage = 'Ajouter un livre';
$pageActive = 'admin';
require __DIR__ . '/../includes/header.php';
?>
<section class="section conteneur">
    <div class="admin-tete">
        <div>
            <span class="surtitre">Administration</span>
            <h1>Ajouter un livre</h1>
        </div>
    </div>
    <?= ongletsAdmin('ajouter') ?>

    <div class="panneau panneau-form">
        <?php if ($erreurs): ?>
            <div class="alerte alerte-erreur"><?= e($erreurs['global'] ?? 'Le formulaire contient des erreurs, corrigez les champs indiqués.') ?></div>
        <?php endif; ?>
        <form method="post" action="livre_ajouter.php" class="formulaire grille-form" novalidate>
            <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
            <label class="pleine">Titre *
                <input type="text" name="titre" maxlength="255" value="<?= e($livre['titre']) ?>" required>
                <?= champErreur($erreurs, 'titre') ?>
            </label>
            <label class="pleine">Auteur *
                <input type="text" name="auteur" maxlength="150" value="<?= e($livre['auteur']) ?>" required>
                <?= champErreur($erreurs, 'auteur') ?>
            </label>
            <label>Année *
                <input type="number" name="annee" min="1000" max="<?= date('Y') ?>" value="<?= e($livre['annee']) ?>" required>
                <?= champErreur($erreurs, 'annee') ?>
            </label>
            <label>Prix (FCFA) *
                <input type="text" name="prix" inputmode="decimal" value="<?= e($livre['prix']) ?>" required>
                <?= champErreur($erreurs, 'prix') ?>
            </label>
            <label class="pleine">Catégorie *
                <select name="categorie_id" required>
                    <option value="">— Choisir —</option>
                    <?php foreach ($categories as $categorie): ?>
                        <option value="<?= (int) $categorie['id'] ?>" <?= (string) $livre['categorie_id'] === (string) $categorie['id'] ? 'selected' : '' ?>><?= e($categorie['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= champErreur($erreurs, 'categorie_id') ?>
            </label>
            <label class="case pleine">
                <input type="checkbox" name="disponible" value="1" <?= (int) $livre['disponible'] === 1 ? 'checked' : '' ?>>
                Disponible en rayon
            </label>
            <div class="actions pleine">
                <a class="btn btn-ghost" href="livres.php">Annuler</a>
                <button type="submit" class="btn btn-primaire">Enregistrer le livre</button>
            </div>
        </form>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

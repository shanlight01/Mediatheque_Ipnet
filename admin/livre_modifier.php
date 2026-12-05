<?php
require_once __DIR__ . '/../includes/fonctions.php';
exigerConnexion();

$id = lireId($_GET['id'] ?? null);
$existant = $id !== null ? getLivre($id) : null;

if ($existant === null) {
    flash('erreur', 'Livre introuvable.');
    rediriger('livres.php');
}

$categories = getCategories();
$livre = $existant;
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        $erreurs['global'] = 'Session expirée, merci de renvoyer le formulaire.';
    } else {
        [$livre, $erreurs] = validerLivre($_POST);
        if (!$erreurs) {
            modifierLivre($id, $livre);
            flash('succes', '« ' . $livre['titre'] . ' » a été mis à jour.');
            rediriger('livres.php');
        }
    }
}

$racine = '../';
$titrePage = 'Modifier un livre';
$pageActive = 'admin';
require __DIR__ . '/../includes/header.php';
?>
<section class="section conteneur">
    <div class="admin-tete">
        <div>
            <span class="surtitre">Administration · Livre n°<?= (int) $id ?></span>
            <h1>Modifier « <?= e($existant['titre']) ?> »</h1>
        </div>
    </div>
    <?= ongletsAdmin('livres') ?>

    <div class="edition">
        <?= couverture($existant, 'couverture-moyenne') ?>
        <div class="panneau panneau-form">
            <?php if ($erreurs): ?>
                <div class="alerte alerte-erreur"><?= e($erreurs['global'] ?? 'Le formulaire contient des erreurs, corrigez les champs indiqués.') ?></div>
            <?php endif; ?>
            <form method="post" action="livre_modifier.php?id=<?= (int) $id ?>" class="formulaire grille-form" novalidate>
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
                    <button type="submit" class="btn btn-primaire">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/fonctions.php';

$recherche = trim((string) ($_GET['q'] ?? ''));
$recherche = mb_substr($recherche, 0, 100);
$categorieId = lireId($_GET['categorie'] ?? null);
$categorieActive = $categorieId !== null ? getCategorie($categorieId) : null;

if ($categorieActive === null) {
    $categorieId = null;
} else {
    setcookie(COOKIE_CATEGORIE, (string) $categorieId, [
        'expires' => time() + 7 * 24 * 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

$livres = rechercherLivres($recherche, $categorieId);
$categories = getCategories();

$titrePage = 'Catalogue';
$pageActive = 'catalogue';
require __DIR__ . '/includes/header.php';
?>
<section class="bandeau">
    <div class="conteneur">
        <span class="surtitre">Catalogue</span>
        <h1><?= $categorieActive ? e($categorieActive['nom']) : 'Tous les livres' ?></h1>
        <form class="barre-recherche" method="get" action="catalogue.php" role="search">
            <input type="search" name="q" value="<?= e($recherche) ?>" placeholder="Rechercher par titre ou auteur…" aria-label="Recherche">
            <select name="categorie" aria-label="Catégorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= (int) $categorie['id'] ?>" <?= $categorieId === (int) $categorie['id'] ? 'selected' : '' ?>><?= e($categorie['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primaire" type="submit">Filtrer</button>
        </form>
    </div>
</section>

<section class="section conteneur catalogue">
    <aside class="filtres">
        <h3>Catégories</h3>
        <a href="catalogue.php<?= $recherche !== '' ? '?q=' . urlencode($recherche) : '' ?>" class="<?= $categorieId === null ? 'actif' : '' ?>">Toutes</a>
        <?php foreach ($categories as $categorie): ?>
            <a href="catalogue.php?<?= e(http_build_query(['q' => $recherche, 'categorie' => $categorie['id']])) ?>"
               class="<?= $categorieId === (int) $categorie['id'] ? 'actif' : '' ?>"
               style="--h:<?= teinteCategorie((int) $categorie['id']) ?>">
                <span class="tuile-pastille"></span><?= e($categorie['nom']) ?>
                <small><?= (int) $categorie['nb_livres'] ?></small>
            </a>
        <?php endforeach; ?>
    </aside>

    <div>
        <p class="resultat">
            <strong><?= count($livres) ?></strong> résultat<?= count($livres) > 1 ? 's' : '' ?>
            <?php if ($recherche !== ''): ?> pour « <?= e($recherche) ?> »<?php endif; ?>
            <?php if ($recherche !== '' || $categorieId !== null): ?>
                · <a class="lien" href="catalogue.php">Réinitialiser</a>
            <?php endif; ?>
        </p>
        <?php if ($livres): ?>
            <div class="grille-livres">
                <?php foreach ($livres as $livre): ?>
                    <?= carteLivre($livre) ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="vide">
                <h3>Aucun livre trouvé</h3>
                <p class="muted">Essayez un autre mot-clé ou une autre catégorie.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

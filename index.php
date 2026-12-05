<?php
require_once __DIR__ . '/includes/fonctions.php';

$categories = getCategories();
$derniers = getDerniersLivres(5);
$pile = [];
foreach (getDerniersLivres(30) as $livre) {
    $pile[$livre['categorie_id']] ??= $livre;
}
$pile = array_slice(array_values($pile), 0, 3);
$stats = getStatistiques();

$derniereCategorie = null;
$idCookie = lireId($_COOKIE[COOKIE_CATEGORIE] ?? null);
if ($idCookie !== null) {
    $derniereCategorie = getCategorie($idCookie);
}

$titrePage = 'Accueil';
$pageActive = 'accueil';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="conteneur hero-grille">
        <div>
            <span class="surtitre">Bibliothèque numérique de l'IPNET</span>
            <h1>Le savoir, <em>à portée de main</em>.</h1>
            <p class="hero-texte">Parcourez le fonds de la médiathèque : romans, informatique, sciences, histoire. Trouvez un livre en quelques secondes et vérifiez sa disponibilité.</p>
            <form class="recherche-hero" action="catalogue.php" method="get" role="search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" placeholder="Titre ou auteur…" aria-label="Rechercher un livre">
                <button class="btn btn-primaire" type="submit">Rechercher</button>
            </form>
            <?php if ($derniereCategorie): ?>
                <a class="reprendre" href="catalogue.php?categorie=<?= (int) $derniereCategorie['id'] ?>">
                    <span>Reprendre là où vous étiez</span>
                    <strong><?= e($derniereCategorie['nom']) ?> →</strong>
                </a>
            <?php endif; ?>
        </div>
        <div class="hero-pile" aria-hidden="true">
            <?php foreach ($pile as $i => $livre): ?>
                <?= couverture($livre, 'pile-' . $i) ?>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="conteneur">
        <dl class="stats">
            <div><dt>Livres</dt><dd><?= (int) $stats['livres'] ?></dd></div>
            <div><dt>Disponibles</dt><dd><?= (int) $stats['disponibles'] ?></dd></div>
            <div><dt>Catégories</dt><dd><?= (int) $stats['categories'] ?></dd></div>
            <div><dt>Auteurs</dt><dd><?= (int) $stats['auteurs'] ?></dd></div>
        </dl>
    </div>
</section>

<section class="section conteneur">
    <div class="section-tete">
        <h2>Explorer par catégorie</h2>
        <a href="catalogue.php" class="lien">Tout le catalogue →</a>
    </div>
    <div class="grille-categories">
        <?php foreach ($categories as $categorie): ?>
            <a class="tuile-categorie" style="--h:<?= teinteCategorie((int) $categorie['id']) ?>" href="catalogue.php?categorie=<?= (int) $categorie['id'] ?>">
                <span class="tuile-pastille"></span>
                <strong><?= e($categorie['nom']) ?></strong>
                <span class="muted"><?= (int) $categorie['nb_livres'] ?> livre<?= (int) $categorie['nb_livres'] > 1 ? 's' : '' ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section conteneur">
    <div class="section-tete">
        <h2>Derniers ajouts</h2>
        <a href="catalogue.php" class="lien">Voir tout →</a>
    </div>
    <div class="grille-livres">
        <?php foreach ($derniers as $livre): ?>
            <?= carteLivre($livre) ?>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

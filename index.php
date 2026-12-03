<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'Accueil';
$total = count($livres);
$disponibles = compterLivresDisponibles($livres);
$parCategorie = compterParCategorie($livres);

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="conteneur">
        <p class="surtitre">IPNET Institut </p>
        <h1>Bienvenue à la Médiathèque IPNET</h1>
        <p class="chapeau">Retrouvez ici le catalogue de nos livres : finance, psychologie, vente, développement personnel et bien plus encore.</p>
        <a class="bouton" href="catalogue.php">Consulter le catalogue</a>
    </div>
</section>

<div class="conteneur section">
    <div class="chiffres">
        <div class="chiffre">
            <span class="chiffre-valeur"><?= $total ?></span>
            <span class="chiffre-libelle">Livres au catalogue</span>
        </div>
        <div class="chiffre">
            <span class="chiffre-valeur"><?= $disponibles ?></span>
            <span class="chiffre-libelle">Livres disponibles</span>
        </div>
        <div class="chiffre">
            <span class="chiffre-valeur"><?= count($parCategorie) ?></span>
            <span class="chiffre-libelle">Catégories</span>
        </div>
    </div>
</div>

<div class="conteneur section section-fin">
    <div class="section-tete">
        <h2>Parcourir par catégorie</h2>
        <a class="lien-fleche" href="catalogue.php">Voir tout le catalogue &rarr;</a>
    </div>
    <div class="categories">
        <?php foreach ($parCategorie as $categorie => $nombre): ?>
            <a class="carte-categorie" href="catalogue.php?categorie=<?= urlencode($categorie) ?>">
                <span class="carte-categorie-nom"><?= htmlspecialchars(libelleCategorie($categorie)) ?></span>
                <span class="carte-categorie-nombre"><?= $nombre ?> <?= $nombre > 1 ? 'livres' : 'livre' ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

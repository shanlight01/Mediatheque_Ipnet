<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'Catalogue';

// Liste des  catégories existantes, avec le nombre de livres de chacune
$parCategorie = compterParCategorie($livres);
$categories = array_keys($parCategorie);

$erreur = '';
$livresAffiches = $livres;
$categorieChoisie = '';

// Filtrage par catégorie via le paramètre GET (une valeur non textuelle est rejetée)
if (isset($_GET['categorie'])) {
    $categorieChoisie = is_string($_GET['categorie']) ? trim($_GET['categorie']) : '';

    if (in_array($categorieChoisie, $categories, true)) {
        $livresAffiches = filtrerParCategorie($livres, $categorieChoisie);
    } else {
        $erreur = "La catégorie demandée n'existe pas.";
        $livresAffiches = [];
    }
}

$nbAffiches = count($livresAffiches);

require __DIR__ . '/includes/header.php';
?>

<div class="entete-page">
    <div class="conteneur">
        <nav class="fil" aria-label="Fil d'Ariane">
            <a href="index.php">Accueil</a><span aria-hidden="true">/</span>Catalogue
        </nav>
        <h1>Catalogue</h1>
        <p class="chapeau">Consultez l'ensemble des ouvrages de la médiathèque et filtrez-les par catégorie.</p>
    </div>
</div>

<div class="conteneur section section-fin">
    <nav class="filtres" aria-label="Filtrer par catégorie">
        <a class="filtre" href="catalogue.php"<?= !isset($_GET['categorie']) ? ' aria-current="true"' : '' ?>>
            Tous <span class="filtre-compte"><?= count($livres) ?></span>
        </a>
        <?php foreach ($categories as $cat): ?>
            <a class="filtre" href="catalogue.php?categorie=<?= urlencode($cat) ?>"<?= ($erreur === '' && $cat === $categorieChoisie) ? ' aria-current="true"' : '' ?>>
                <?= htmlspecialchars(libelleCategorie($cat)) ?> <span class="filtre-compte"><?= $parCategorie[$cat] ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if ($erreur !== ''): ?>
        <div class="alerte" role="alert">
            <p><?= htmlspecialchars($erreur) ?></p>
        </div>
        <p><a class="lien-retour" href="catalogue.php">&larr; Retour au catalogue complet</a></p>
    <?php else: ?>
        <p class="resultat"><strong><?= $nbAffiches ?></strong> <?= $nbAffiches > 1 ? 'livres affichés' : 'livre affiché' ?></p>

        <div class="tableau-conteneur">
            <table class="tableau">
                <caption class="invisible">Liste des livres du catalogue</caption>
                <thead>
                    <tr>
                        <th scope="col">Titre</th>
                        <th scope="col">Auteur</th>
                        <th scope="col">Année</th>
                        <th scope="col">Catégorie</th>
                        <th scope="col" class="num">Prix</th>
                        <th scope="col">Disponibilité</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livresAffiches as $livre): ?>
                        <?= afficherLivre($livre) ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

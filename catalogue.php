<?php
require 'data/livres.php';
require 'includes/fonctions.php';

$titrePage = 'Catalogue';

// Liste des catégories existantes
$categories = array_unique(array_column($livres, 'categorie'));

$erreur = '';
$livresAffiches = $livres;
$categorieChoisie = '';

// Filtrage par catégorie via le paramètre GET
if (isset($_GET['categorie'])) {
    $categorieChoisie = trim($_GET['categorie']);

    if (in_array($categorieChoisie, $categories, true)) {
        $livresAffiches = filtrerParCategorie($livres, $categorieChoisie);
    } else {
        $erreur = "La catégorie demandée n'existe pas.";
        $livresAffiches = [];
    }
}

require 'includes/header.php';
?>

<h2>Catalogue</h2>

<div class="filtres">
    <a href="catalogue.php">Tous</a>
    <?php foreach ($categories as $cat): ?>
        <a href="catalogue.php?categorie=<?= urlencode($cat) ?>">
            <?= htmlspecialchars(ucfirst($cat)) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($erreur !== ''): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <p><a href="catalogue.php">← Retour au catalogue complet</a></p>
<?php else: ?>
    <p><strong><?= count($livresAffiches) ?></strong> livre(s) affiché(s)</p>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Année</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Disponibilité</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($livresAffiches as $livre): ?>
                <?= afficherLivre($livre) ?>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
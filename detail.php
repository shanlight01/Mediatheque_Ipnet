<?php
require 'data/livres.php';
require 'includes/fonctions.php';

$titrePage = 'Détail du livre';
$livre = null;
$erreur = '';

// Vérification du paramètre id
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    $erreur = "Identifiant absent ou invalide.";
} else {
    $livre = trouverLivreParId($livres, (int) $_GET['id']);
    if ($livre === null) {
        $erreur = "Aucun livre ne correspond à cet identifiant.";
    }
}

require 'includes/header.php';
?>

<h2>Détail du livre</h2>

<?php if ($erreur !== ''): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php else: ?>
    <div class="carte">
        <h3><?= htmlspecialchars($livre['titre']) ?></h3>
        <p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?></p>
        <p><strong>Année :</strong> <?= htmlspecialchars((string) $livre['annee']) ?></p>
        <p><strong>Catégorie :</strong> <?= htmlspecialchars($livre['categorie']) ?></p>
        <p><strong>Prix :</strong> <?= htmlspecialchars(number_format($livre['prix'], 0, ',', ' ')) ?> FCFA</p>
        <p><strong>Disponibilité :</strong> <?= $livre['disponible'] ? 'Disponible' : 'Indisponible' ?></p>
    </div>
<?php endif; ?>

<p><a href="catalogue.php">← Retour au catalogue</a></p>

<?php require 'includes/footer.php'; ?>
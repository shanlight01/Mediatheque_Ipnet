<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'Détail du livre';
$livre = null;
$erreur = '';

// Vérification du paramètre id : présent, textuel et composé uniquement de chiffres
if (!isset($_GET['id']) || !is_string($_GET['id']) || !ctype_digit($_GET['id'])) {
    $erreur = "Identifiant absent ou invalide.";
} else {
    $livre = trouverLivreParId($livres, (int) $_GET['id']);
    if ($livre === null) {
        $erreur = "Aucun livre ne correspond à cet identifiant.";
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="entete-page">
    <div class="conteneur">
        <nav class="fil" aria-label="Fil d'Ariane">
            <a href="index.php">Accueil</a><span aria-hidden="true">/</span><a href="catalogue.php">Catalogue</a><span aria-hidden="true">/</span>Détail
        </nav>
        <h1>Détail du livre</h1>
    </div>
</div>

<div class="conteneur section section-fin">
    <?php if ($erreur !== ''): ?>
        <div class="alerte" role="alert">
            <p><?= htmlspecialchars($erreur) ?></p>
        </div>
    <?php else: ?>
        <article class="fiche">
            <header class="fiche-tete">
                <p class="fiche-categorie"><?= htmlspecialchars(libelleCategorie($livre['categorie'])) ?></p>
                <h2><?= htmlspecialchars($livre['titre']) ?></h2>
            </header>
            <dl class="fiche-infos">
                <div>
                    <dt>Référence</dt>
                    <dd>N° <?= htmlspecialchars((string) $livre['id']) ?></dd>
                </div>
                <div>
                    <dt>Auteur</dt>
                    <dd><?= htmlspecialchars($livre['auteur']) ?></dd>
                </div>
                <div>
                    <dt>Année</dt>
                    <dd><?= htmlspecialchars((string) $livre['annee']) ?></dd>
                </div>
                <div>
                    <dt>Catégorie</dt>
                    <dd><?= htmlspecialchars(libelleCategorie($livre['categorie'])) ?></dd>
                </div>
                <div>
                    <dt>Prix</dt>
                    <dd><?= htmlspecialchars(formaterPrix($livre['prix'])) ?></dd>
                </div>
                <div>
                    <dt>Disponibilité</dt>
                    <dd><?= badgeDisponibilite($livre['disponible']) ?></dd>
                </div>
            </dl>
        </article>
    <?php endif; ?>

    <p class="actions"><a class="lien-retour" href="catalogue.php">&larr; Retour au catalogue</a></p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

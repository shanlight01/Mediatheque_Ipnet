<?php
require_once __DIR__ . '/includes/fonctions.php';

$id = lireId($_GET['id'] ?? null);
$livre = $id !== null ? getLivre($id) : null;

if ($livre === null) {
    http_response_code(404);
}

$similaires = ($livre && $livre['categorie_id'] !== null)
    ? getLivresMemeCategorie((int) $livre['categorie_id'], (int) $livre['id'])
    : [];

$titrePage = $livre ? $livre['titre'] : 'Livre introuvable';
$pageActive = 'catalogue';
require __DIR__ . '/includes/header.php';
?>
<section class="section conteneur">
    <?php if ($livre === null): ?>
        <div class="vide">
            <h1>Livre introuvable</h1>
            <p class="muted">Ce livre n'existe pas ou a été retiré du catalogue.</p>
            <a class="btn btn-primaire" href="catalogue.php">Retour au catalogue</a>
        </div>
    <?php else: ?>
        <nav class="fil">
            <a href="catalogue.php">Catalogue</a> /
            <?php if ($livre['categorie_id'] !== null): ?>
                <a href="catalogue.php?categorie=<?= (int) $livre['categorie_id'] ?>"><?= e($livre['categorie']) ?></a> /
            <?php endif; ?>
            <span><?= e($livre['titre']) ?></span>
        </nav>
        <article class="detail">
            <?= couverture($livre, 'couverture-grande') ?>
            <div class="detail-infos">
                <span class="surtitre"><?= e($livre['categorie'] ?? 'Sans catégorie') ?></span>
                <h1><?= e($livre['titre']) ?></h1>
                <p class="detail-auteur">par <strong><?= e($livre['auteur']) ?></strong></p>
                <?php if ((int) $livre['disponible'] === 1): ?>
                    <span class="badge badge-ok badge-lg">● Disponible en rayon</span>
                <?php else: ?>
                    <span class="badge badge-off badge-lg">● Actuellement emprunté</span>
                <?php endif; ?>
                <dl class="fiche">
                    <div><dt>Auteur</dt><dd><?= e($livre['auteur']) ?></dd></div>
                    <div><dt>Année de parution</dt><dd><?= (int) $livre['annee'] ?></dd></div>
                    <div><dt>Catégorie</dt><dd><?= e($livre['categorie'] ?? '—') ?></dd></div>
                    <div><dt>Prix</dt><dd><?= e(formatPrix($livre['prix'])) ?></dd></div>
                    <div><dt>Référence</dt><dd>MED-<?= str_pad((string) $livre['id'], 4, '0', STR_PAD_LEFT) ?></dd></div>
                </dl>
                <div class="actions">
                    <a class="btn btn-ghost" href="catalogue.php">← Retour au catalogue</a>
                    <?php if (estConnecte()): ?>
                        <a class="btn btn-primaire" href="admin/livre_modifier.php?id=<?= (int) $livre['id'] ?>">Modifier ce livre</a>
                    <?php endif; ?>
                </div>
            </div>
        </article>

        <?php if ($similaires): ?>
            <div class="section-tete section-haut">
                <h2>Dans la même catégorie</h2>
            </div>
            <div class="grille-livres">
                <?php foreach ($similaires as $autre): ?>
                    <?= carteLivre($autre) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

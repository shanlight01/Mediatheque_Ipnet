<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'À propos';
$total = count($livres);
$parCategorie = compterParCategorie($livres);

require __DIR__ . '/includes/header.php';
?>

<div class="entete-page">
    <div class="conteneur">
        <nav class="fil" aria-label="Fil d'Ariane">
            <a href="index.php">Accueil</a><span aria-hidden="true">/</span>À propos
        </nav>
        <h1>À propos de la Médiathèque IPNET</h1>
    </div>
</div>

<div class="conteneur section section-fin">
    <div class="deux-colonnes">
        <div class="texte">
            <p>La Médiathèque IPNET met à disposition des étudiants un catalogue de livres
            couvrant la finance, la psychologie, la vente, le développement personnel et la religion.</p>
            <p>Ce site est une première version réalisée en PHP, sans base de données.</p>

            <h2>Nos collections</h2>
            <ul class="liste-collections">
                <?php foreach ($parCategorie as $categorie => $nombre): ?>
                    <li>
                        <a href="catalogue.php?categorie=<?= urlencode($categorie) ?>"><?= htmlspecialchars(libelleCategorie($categorie)) ?></a>
                        <span><?= $nombre ?> <?= $nombre > 1 ? 'livres' : 'livre' ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <aside class="encart" aria-label="Repères">
            <h2>Repères</h2>
            <dl>
                <div>
                    <dt>Date du jour</dt>
                    <dd><?= htmlspecialchars(dateDuJour()) ?></dd>
                </div>
                <div>
                    <dt>Ouverture</dt>
                    <dd><?= htmlspecialchars(formaterDate(new DateTime(DATE_OUVERTURE))) ?></dd>
                </div>
                <div>
                    <dt>Jours depuis l'ouverture</dt>
                    <dd><?= htmlspecialchars(number_format(joursDepuisOuverture(), 0, ',', "\u{00A0}")) ?></dd>
                </div>
                <div>
                    <dt>Livres au catalogue</dt>
                    <dd><?= $total ?></dd>
                </div>
            </dl>
        </aside>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

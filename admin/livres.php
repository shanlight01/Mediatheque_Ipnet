<?php
require_once __DIR__ . '/../includes/fonctions.php';
exigerConnexion();

$recherche = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 100);
$livres = rechercherLivres($recherche);
$stats = getStatistiques();

$racine = '../';
$titrePage = 'Gestion des livres';
$pageActive = 'admin';
require __DIR__ . '/../includes/header.php';
?>
<section class="section conteneur">
    <div class="admin-tete">
        <div>
            <span class="surtitre">Administration</span>
            <h1>Gestion des livres</h1>
        </div>
        <a class="btn btn-primaire" href="livre_ajouter.php">+ Nouveau livre</a>
    </div>
    <?= ongletsAdmin('livres') ?>

    <dl class="stats stats-admin">
        <div><dt>Livres</dt><dd><?= (int) $stats['livres'] ?></dd></div>
        <div><dt>Disponibles</dt><dd><?= (int) $stats['disponibles'] ?></dd></div>
        <div><dt>Empruntés</dt><dd><?= (int) $stats['livres'] - (int) $stats['disponibles'] ?></dd></div>
        <div><dt>Catégories</dt><dd><?= (int) $stats['categories'] ?></dd></div>
    </dl>

    <div class="panneau">
        <form class="panneau-tete" method="get" action="livres.php">
            <input type="search" name="q" value="<?= e($recherche) ?>" placeholder="Filtrer par titre ou auteur…" aria-label="Filtrer">
            <button class="btn btn-ghost btn-sm" type="submit">Filtrer</button>
        </form>
        <div class="table-defile">
            <table class="table">
                <thead>
                <tr>
                    <th>#</th><th>Titre</th><th>Auteur</th><th>Année</th><th>Catégorie</th>
                    <th class="num">Prix</th><th>Statut</th><th class="num">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($livres as $livre): ?>
                    <tr>
                        <td class="muted"><?= (int) $livre['id'] ?></td>
                        <td><a class="table-titre" href="../detail.php?id=<?= (int) $livre['id'] ?>"><?= e($livre['titre']) ?></a></td>
                        <td><?= e($livre['auteur']) ?></td>
                        <td><?= (int) $livre['annee'] ?></td>
                        <td><span class="puce" style="--h:<?= teinteCategorie((int) $livre['categorie_id']) ?>"><?= e($livre['categorie'] ?? '—') ?></span></td>
                        <td class="num"><?= e(formatPrix($livre['prix'])) ?></td>
                        <td><?= (int) $livre['disponible'] === 1 ? '<span class="badge badge-ok">Disponible</span>' : '<span class="badge badge-off">Emprunté</span>' ?></td>
                        <td class="num actions-ligne">
                            <a class="btn btn-ghost btn-sm" href="livre_modifier.php?id=<?= (int) $livre['id'] ?>">Modifier</a>
                            <a class="btn btn-danger btn-sm" href="livre_supprimer.php?id=<?= (int) $livre['id'] ?>">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$livres): ?>
                    <tr><td colspan="8" class="vide-ligne">Aucun livre trouvé.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
// En-tête commun. $titrePage peut être défini avant l'include.
$titrePage = $titrePage ?? 'Médiathèque IPNET';

// Page courante, pour mettre en évidence le lien actif dans le menu
$pageCourante = basename($_SERVER['SCRIPT_NAME']);
if ($pageCourante === 'detail.php') {
    $pageCourante = 'catalogue.php';
}

$menu = [
    'index.php'     => 'Accueil',
    'catalogue.php' => 'Catalogue',
    'apropos.php'   => 'À propos',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?> - Médiathèque IPNET</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='6' fill='%231b3a6b'/%3E%3Ctext x='16' y='23' font-size='19' font-family='Arial' font-weight='700' text-anchor='middle' fill='white'%3EM%3C/text%3E%3C/svg%3E">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="evitement" href="#contenu">Aller au contenu</a>
<header class="entete">
    <div class="conteneur entete-barre">
        <a class="marque" href="index.php">
            <span class="marque-nom">Médiathèque</span>
            <span class="marque-org">IPNET</span>
        </a>
        <nav class="menu" aria-label="Navigation principale">
            <?php foreach ($menu as $fichier => $libelle): ?>
                <a href="<?= htmlspecialchars($fichier) ?>"<?= $fichier === $pageCourante ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($libelle) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main id="contenu">

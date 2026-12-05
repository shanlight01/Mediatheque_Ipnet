<?php
$racine = $racine ?? '';
$pageActive = $pageActive ?? '';
$titrePage = $titrePage ?? 'Médiathèque IPNET';
$flash = lireFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage) ?> · Médiathèque IPNET</title>
    <link rel="icon" href="<?= e($racine) ?>img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($racine) ?>css/style.css">
</head>
<body>
<header class="entete">
    <div class="conteneur entete-inner">
        <a class="marque" href="<?= e($racine) ?>index.php" aria-label="Accueil Médiathèque IPNET">
            <img src="<?= e($racine) ?>img/logo-ipnet.png" alt="IPNET Institute of Technology">
            <span class="marque-sep"></span>
            <span class="marque-nom">Médiathèque</span>
        </a>
        <nav class="nav">
            <a href="<?= e($racine) ?>index.php" class="<?= $pageActive === 'accueil' ? 'actif' : '' ?>">Accueil</a>
            <a href="<?= e($racine) ?>catalogue.php" class="<?= $pageActive === 'catalogue' ? 'actif' : '' ?>">Catalogue</a>
            <?php if (estConnecte()): ?>
                <a href="<?= e($racine) ?>admin/livres.php" class="<?= $pageActive === 'admin' ? 'actif' : '' ?>">Administration</a>
                <span class="nav-user"><?= e(strtoupper(mb_substr(utilisateurCourant()['login'], 0, 1))) ?></span>
                <a href="<?= e($racine) ?>logout.php" class="btn btn-ghost btn-sm">Déconnexion</a>
            <?php else: ?>
                <a href="<?= e($racine) ?>login.php" class="btn btn-primaire btn-sm">Espace bibliothécaire</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<?php if ($flash): ?>
    <div class="conteneur"><div class="alerte alerte-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div></div>
<?php endif; ?>
<main>

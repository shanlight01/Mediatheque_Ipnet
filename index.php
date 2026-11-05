<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'Accueil';
$total = count($livres);
$disponibles = compterLivresDisponibles($livres);

require __DIR__ . '/includes/header.php';
?>
<h2>Bienvenue à la Médiathèque IPNET</h2>
<p>Retrouvez ici le catalogue de nos livres.</p>

<p>Nombre total de livres : <strong><?= $total ?></strong>
   (dont <strong><?= $disponibles ?></strong> disponibles).</p>

<p><a href="catalogue.php">Consulter le catalogue</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>

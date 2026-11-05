<?php
require 'includes/fonctions.php';

$titrePage = 'À propos';

// Retourne la date du jour en français
function dateDuJour(): string
{
    $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
             'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    return date('d') . ' ' . $mois[(int) date('n') - 1] . ' ' . date('Y');
}

require 'includes/header.php';
?>

<h2>À propos de la Médiathèque IPNET</h2>
<p>La Médiathèque IPNET met à disposition des étudiants un catalogue de livres
couvrant la psychologie, la finance, la vente et le développement personnel.</p>
<p>Ce site est une première version réalisée en PHP, sans base de données.</p>
<p><strong>Date du jour :</strong> <?= htmlspecialchars(dateDuJour()) ?></p>

<?php require 'includes/footer.php'; ?>
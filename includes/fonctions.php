<?php
// Affiche un livre sous forme de ligne de tableau HTML
function afficherLivre(array $livre): string
{
    $titre = htmlspecialchars($livre['titre']);
    $auteur = htmlspecialchars($livre['auteur']);
    $annee = htmlspecialchars((string) $livre['annee']);
    $categorie = htmlspecialchars($livre['categorie']);
    $prix = htmlspecialchars(number_format($livre['prix'], 0, ',', ' '));
    $dispo = $livre['disponible'] ? 'Disponible' : 'Indisponible';
    $id = (int) $livre['id'];

    return "<tr>
        <td><a href=\"detail.php?id=$id\">$titre</a></td>
        <td>$auteur</td>
        <td>$annee</td>
        <td>$categorie</td>
        <td>$prix FCFA</td>
        <td>$dispo</td>
    </tr>";
}

// Retourne uniquement les livres d'une catégorie donnée
function filtrerParCategorie(array $livres, string $categorie): array
{
    return array_values(array_filter($livres, function ($livre) use ($categorie) {
        return $livre['categorie'] === $categorie;
    }));
}

// Retourne le livre correspondant à l'id, ou null s'il n'existe pas
function trouverLivreParId(array $livres, int $id): ?array
{
    foreach ($livres as $livre) {
        if ($livre['id'] === $id) {
            return $livre;
        }
    }
    return null;
}

// Compte les livres dont disponible vaut true
function compterLivresDisponibles(array $livres): int
{
    $total = 0;
    foreach ($livres as $livre) {
        if ($livre['disponible']) {
            $total++;
        }
    }
    return $total;
}
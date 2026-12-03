<?php
// Fonctions utilitaires du site Médiathèque IPNET.

// Fuseau horaire utilisé pour toutes les dates affichées
date_default_timezone_set('Africa/Lome');

// Date d'ouverture de la médiathèque (sert au compteur de jours de la page « À propos »)
const DATE_OUVERTURE = '2020-09-01';

// Libellés d'affichage des catégories (les clés restent celles du tableau de données)
const LIBELLES_CATEGORIES = [
    'developpement' => 'Développement personnel',
];

// Retourne le libellé d'une catégorie, avec un repli sur la clé en capitalisant la première lettre
function libelleCategorie(string $categorie): string
{
    return LIBELLES_CATEGORIES[$categorie] ?? ucfirst($categorie);
}

// Formate un prix en FCFA avec des espaces insécables (ex. : 25 000 FCFA)
function formaterPrix(int|float $prix): string
{
    return number_format($prix, 0, ',', "\u{00A0}") . "\u{00A0}FCFA";
}

// Retourne le badge HTML correspondant à la disponibilité d'un livre
function badgeDisponibilite(bool $disponible): string
{
    return $disponible
        ? '<span class="badge badge-ok">Disponible</span>'
        : '<span class="badge badge-ko">Indisponible</span>';
}

// Affiche un livre sous forme de ligne de tableau HTML
function afficherLivre(array $livre): string
{
    $id = (int) $livre['id'];
    $titre = htmlspecialchars($livre['titre']);
    $auteur = htmlspecialchars($livre['auteur']);
    $annee = htmlspecialchars((string) $livre['annee']);
    $categorie = htmlspecialchars(libelleCategorie($livre['categorie']));
    $prix = htmlspecialchars(formaterPrix($livre['prix']));
    $dispo = badgeDisponibilite($livre['disponible']);

    return <<<HTML
        <tr>
            <td data-label="Titre"><a href="detail.php?id=$id">$titre</a></td>
            <td data-label="Auteur">$auteur</td>
            <td data-label="Année">$annee</td>
            <td data-label="Catégorie">$categorie</td>
            <td data-label="Prix" class="num">$prix</td>
            <td data-label="Disponibilité">$dispo</td>
        </tr>
        HTML;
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

// Retourne le nombre de livres par catégorie, sous la forme ['finance' => 2, ...]
function compterParCategorie(array $livres): array
{
    return array_count_values(array_column($livres, 'categorie'));
}

// Formate une date en français (ex. : 5 novembre 2026)
function formaterDate(DateTimeInterface $date): string
{
    $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
             'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $jour = $date->format('j') === '1' ? '1er' : $date->format('j');

    return $jour . ' ' . $mois[(int) $date->format('n') - 1] . ' ' . $date->format('Y');
}

// Retourne la date du jour en français
function dateDuJour(): string
{
    return formaterDate(new DateTime());
}

// Retourne le nombre de jours écoulés depuis l'ouverture de la médiathèque
function joursDepuisOuverture(): int
{
    $ouverture = new DateTime(DATE_OUVERTURE);
    $aujourdhui = new DateTime('today');

    return (int) $ouverture->diff($aujourdhui)->days;
}

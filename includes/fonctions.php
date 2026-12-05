<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

const COOKIE_CATEGORIE = 'derniere_categorie';

function e(mixed $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function formatPrix(float|string $prix): string
{
    return number_format((float) $prix, 0, ',', ' ') . ' FCFA';
}

function teinteCategorie(?int $categorieId): int
{
    $teintes = [222, 12, 160, 270, 32, 190, 340, 95];
    return $teintes[($categorieId ?? 0) % count($teintes)];
}

function rediriger(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function lireFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function jetonCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verifierCsrf(): bool
{
    $jeton = $_POST['csrf'] ?? '';
    return is_string($jeton) && hash_equals(jetonCsrf(), $jeton);
}

function lireId(mixed $valeur): ?int
{
    $id = filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

function getCategories(): array
{
    $sql = 'SELECT c.id, c.nom, COUNT(l.id) AS nb_livres
            FROM categories c
            LEFT JOIN livres l ON l.categorie_id = c.id
            GROUP BY c.id, c.nom
            ORDER BY c.nom';
    $stmt = getPDO()->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getCategorie(int $id): ?array
{
    $stmt = getPDO()->prepare('SELECT id, nom FROM categories WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}

function categorieExiste(string $nom): bool
{
    $stmt = getPDO()->prepare('SELECT COUNT(*) FROM categories WHERE nom = :nom');
    $stmt->execute(['nom' => $nom]);
    return (int) $stmt->fetchColumn() > 0;
}

function ajouterCategorie(string $nom): void
{
    $stmt = getPDO()->prepare('INSERT INTO categories (nom) VALUES (:nom)');
    $stmt->execute(['nom' => $nom]);
}

function getDerniersLivres(int $nombre = 6): array
{
    $sql = 'SELECT l.*, c.nom AS categorie
            FROM livres l
            LEFT JOIN categories c ON c.id = l.categorie_id
            ORDER BY l.id DESC
            LIMIT :nombre';
    $stmt = getPDO()->prepare($sql);
    $stmt->bindValue('nombre', $nombre, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function rechercherLivres(string $recherche = '', ?int $categorieId = null): array
{
    $sql = 'SELECT l.*, c.nom AS categorie
            FROM livres l
            LEFT JOIN categories c ON c.id = l.categorie_id
            WHERE 1 = 1';
    $params = [];

    if ($recherche !== '') {
        $sql .= ' AND (l.titre LIKE :titre OR l.auteur LIKE :auteur)';
        $params['titre'] = '%' . $recherche . '%';
        $params['auteur'] = '%' . $recherche . '%';
    }
    if ($categorieId !== null) {
        $sql .= ' AND l.categorie_id = :categorie';
        $params['categorie'] = $categorieId;
    }
    $sql .= ' ORDER BY l.titre';

    $stmt = getPDO()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getLivre(int $id): ?array
{
    $sql = 'SELECT l.*, c.nom AS categorie
            FROM livres l
            LEFT JOIN categories c ON c.id = l.categorie_id
            WHERE l.id = :id';
    $stmt = getPDO()->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}

function getLivresMemeCategorie(int $categorieId, int $exclureId, int $nombre = 4): array
{
    $sql = 'SELECT l.*, c.nom AS categorie
            FROM livres l
            LEFT JOIN categories c ON c.id = l.categorie_id
            WHERE l.categorie_id = :categorie AND l.id <> :id
            ORDER BY l.id DESC
            LIMIT :nombre';
    $stmt = getPDO()->prepare($sql);
    $stmt->bindValue('categorie', $categorieId, PDO::PARAM_INT);
    $stmt->bindValue('id', $exclureId, PDO::PARAM_INT);
    $stmt->bindValue('nombre', $nombre, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getStatistiques(): array
{
    $stmt = getPDO()->prepare(
        'SELECT COUNT(*) AS livres,
                COALESCE(SUM(disponible), 0) AS disponibles,
                (SELECT COUNT(*) FROM categories) AS categories,
                COUNT(DISTINCT auteur) AS auteurs
         FROM livres'
    );
    $stmt->execute();
    return $stmt->fetch();
}

function validerLivre(array $source): array
{
    $erreurs = [];
    $donnees = [
        'titre' => trim((string) ($source['titre'] ?? '')),
        'auteur' => trim((string) ($source['auteur'] ?? '')),
        'annee' => trim((string) ($source['annee'] ?? '')),
        'categorie_id' => trim((string) ($source['categorie_id'] ?? '')),
        'prix' => str_replace(',', '.', trim((string) ($source['prix'] ?? ''))),
        'disponible' => isset($source['disponible']) ? 1 : 0,
    ];

    if ($donnees['titre'] === '') {
        $erreurs['titre'] = 'Le titre est obligatoire.';
    } elseif (mb_strlen($donnees['titre']) > 255) {
        $erreurs['titre'] = 'Le titre ne doit pas dépasser 255 caractères.';
    }

    if ($donnees['auteur'] === '') {
        $erreurs['auteur'] = "L'auteur est obligatoire.";
    } elseif (mb_strlen($donnees['auteur']) > 150) {
        $erreurs['auteur'] = "Le nom de l'auteur ne doit pas dépasser 150 caractères.";
    }

    $anneeMax = (int) date('Y');
    $annee = filter_var($donnees['annee'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => $anneeMax]]);
    if ($annee === false) {
        $erreurs['annee'] = "L'année doit être un entier entre 1000 et $anneeMax.";
    } else {
        $donnees['annee'] = $annee;
    }

    $categorieId = lireId($donnees['categorie_id']);
    if ($categorieId === null || getCategorie($categorieId) === null) {
        $erreurs['categorie_id'] = 'Choisissez une catégorie valide.';
    } else {
        $donnees['categorie_id'] = $categorieId;
    }

    $prix = filter_var($donnees['prix'], FILTER_VALIDATE_FLOAT);
    if ($prix === false || $prix < 0 || $prix > 999999.99) {
        $erreurs['prix'] = 'Le prix doit être un nombre positif (max 999 999,99).';
    } else {
        $donnees['prix'] = round($prix, 2);
    }

    return [$donnees, $erreurs];
}

function ajouterLivre(array $livre): int
{
    $sql = 'INSERT INTO livres (titre, auteur, annee, categorie_id, prix, disponible)
            VALUES (:titre, :auteur, :annee, :categorie_id, :prix, :disponible)';
    $stmt = getPDO()->prepare($sql);
    $stmt->execute($livre);
    return (int) getPDO()->lastInsertId();
}

function modifierLivre(int $id, array $livre): void
{
    $sql = 'UPDATE livres
            SET titre = :titre, auteur = :auteur, annee = :annee,
                categorie_id = :categorie_id, prix = :prix, disponible = :disponible
            WHERE id = :id';
    $stmt = getPDO()->prepare($sql);
    $stmt->execute($livre + ['id' => $id]);
}

function supprimerLivre(int $id): void
{
    $stmt = getPDO()->prepare('DELETE FROM livres WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

function trouverUtilisateur(string $login): ?array
{
    $stmt = getPDO()->prepare('SELECT id, login, mot_de_passe, role FROM utilisateurs WHERE login = :login');
    $stmt->execute(['login' => $login]);
    return $stmt->fetch() ?: null;
}

function couverture(array $livre, string $classe = ''): string
{
    $teinte = teinteCategorie(isset($livre['categorie_id']) ? (int) $livre['categorie_id'] : null);
    return '<div class="couverture ' . e($classe) . '" style="--h:' . $teinte . '">'
        . '<span class="couverture-cat">' . e($livre['categorie'] ?? 'Sans catégorie') . '</span>'
        . '<span class="couverture-titre">' . e($livre['titre']) . '</span>'
        . '<span class="couverture-auteur">' . e($livre['auteur']) . '</span>'
        . '</div>';
}

function carteLivre(array $livre, string $racine = ''): string
{
    $badge = (int) $livre['disponible'] === 1
        ? '<span class="badge badge-ok">Disponible</span>'
        : '<span class="badge badge-off">Emprunté</span>';
    return '<a class="carte-livre" href="' . e($racine) . 'detail.php?id=' . (int) $livre['id'] . '">'
        . couverture($livre)
        . '<div class="carte-infos">'
        . '<h3>' . e($livre['titre']) . '</h3>'
        . '<p class="muted">' . e($livre['auteur']) . ' · ' . (int) $livre['annee'] . '</p>'
        . '<div class="carte-bas"><strong>' . e(formatPrix($livre['prix'])) . '</strong>' . $badge . '</div>'
        . '</div></a>';
}

function ongletsAdmin(string $actif): string
{
    $onglets = [
        'livres' => ['livres.php', 'Livres'],
        'ajouter' => ['livre_ajouter.php', 'Ajouter un livre'],
        'categories' => ['categories.php', 'Catégories'],
    ];
    $html = '<nav class="onglets">';
    foreach ($onglets as $cle => [$url, $libelle]) {
        $html .= '<a href="' . $url . '" class="' . ($cle === $actif ? 'actif' : '') . '">' . e($libelle) . '</a>';
    }
    return $html . '</nav>';
}

function champErreur(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? '<span class="champ-erreur">' . e($erreurs[$champ]) . '</span>' : '';
}

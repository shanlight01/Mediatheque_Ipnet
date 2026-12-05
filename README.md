# Médiathèque IPNET — TP 3 IT 231

Catalogue dynamique de la médiathèque IPNET en PHP 8 + MySQL (PDO). Les visiteurs consultent et recherchent les livres ; le bibliothécaire se connecte pour gérer le catalogue.

## Prérequis

- PHP 8.0 ou plus, avec l'extension `pdo_mysql` (activée par défaut dans XAMPP)
- MySQL 8 ou MariaDB 10+
- Un serveur web local : XAMPP (Apache + MySQL) recommandé
- Un navigateur récent

## Installation

1. Copier le dossier `mediatheque-mp2` dans `C:\xampp\htdocs\`.
2. Démarrer **Apache** et **MySQL** depuis le panneau XAMPP.
3. Importer la base (au choix) :
   - **phpMyAdmin** : ouvrir http://localhost/phpmyadmin → onglet *Importer* → choisir `sql/mediatheque.sql` → *Exécuter*. Le script crée lui-même la base `mediatheque`.
   - **Ligne de commande** : `C:\xampp\mysql\bin\mysql.exe -u root < sql\mediatheque.sql`
4. Si votre MySQL a un mot de passe root, l'indiquer dans `config/database.php` (`DB_USER`, `DB_PASS`).
5. Ouvrir http://localhost/mediatheque-mp2/

## Identifiants administrateur de test

| Login | Mot de passe |
|-------|--------------|
| `admin` | `Admin@2026` |

Le mot de passe est stocké hashé (`password_hash`) dans la table `utilisateurs`.

## Fonctionnalités

**Partie publique**
- `index.php` : accueil avec recherche rapide, statistiques, catégories et derniers livres ajoutés ; lien « Reprendre » vers la dernière catégorie consultée (cookie).
- `catalogue.php` : liste des livres, recherche par titre ou auteur (`?q=`) et filtre par catégorie (`?categorie=`), en GET.
- `detail.php?id=X` : fiche détaillée d'un livre et livres de la même catégorie.

**Authentification**
- `login.php` : connexion vérifiée avec `password_verify()`, session `$_SESSION['utilisateur']`.
- `logout.php` : destruction de la session.
- `includes/auth.php` : `estConnecte(): bool` et `exigerConnexion(): void` (redirection vers `login.php`).

**Espace administrateur** (protégé par session)
- `admin/livres.php` : tableau de tous les livres, filtre, actions Modifier / Supprimer.
- `admin/livre_ajouter.php` : ajout avec validation serveur.
- `admin/livre_modifier.php?id=X` : formulaire pré-rempli.
- `admin/livre_supprimer.php?id=X` : page de confirmation, suppression en POST.
- `admin/categories.php` : liste et ajout de catégories (nom unique).

**Cookie**
- `derniere_categorie` : enregistré pendant 7 jours quand on filtre le catalogue par catégorie.

## Sécurité

- PDO avec `PDO::ERRMODE_EXCEPTION`, connexion unique (`getPDO()` dans `config/database.php`).
- Toutes les requêtes passent par `prepare()` / `execute()` et sont regroupées dans `includes/fonctions.php` (aucune requête SQL dans les vues).
- Entrées validées : `trim()`, `filter_var()` (entiers, réels), champs obligatoires, longueurs maximales, catégorie existante.
- Sorties échappées avec `htmlspecialchars()` (fonction `e()`).
- Mots de passe hashés (`password_hash` / `password_verify`), `session_regenerate_id()` à la connexion.
- Jeton CSRF sur tous les formulaires POST.
- Messages d'erreur génériques : les détails techniques vont dans le journal PHP, pas à l'écran.

## Structure

```
mediatheque-mp2/
├── config/database.php
├── sql/mediatheque.sql
├── includes/  header.php · footer.php · auth.php · fonctions.php
├── admin/     livres.php · livre_ajouter.php · livre_modifier.php · livre_supprimer.php · categories.php
├── css/style.css
├── img/       logo IPNET
├── index.php · catalogue.php · detail.php · login.php · logout.php
└── README.md
```

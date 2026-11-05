# Médiathèque IPNET - Catalogue dynamique

Mini-site PHP affichant le catalogue de livres de la médiathèque IPNET.
Projet du TP 1 de l'UE IT 231 - Développement Web I (Semestre 3, 2026-2027).

## Description

Les livres sont stockés dans un tableau associatif PHP (`data/livres.php`), sans base de données. Les pages HTML sont générées dynamiquement en PHP 8, sans framework.

## Prérequis

- PHP 8 ou plus (XAMPP, WAMP, MAMP ou PHP natif)
- Un navigateur web
- Git

## Installation et lancement

1. Cloner ou télécharger le projet :```bash
   git clone <url-du-depot>
   cd mediatheque-mp1
   ```
2. Lancer le serveur PHP intégré depuis le dossier du projet :
   ```bash
   php -S localhost:8000
   ```
   (avec XAMPP sous Windows : `C:\xampp\php\php.exe -S localhost:8000`)
3. Ouvrir `http://localhost:8000` dans le navigateur.

## Fonctionnalités réalisées

- Page d'accueil : message de bienvenue, lien vers le catalogue, nombre total de livres et nombre de livres disponibles
- Page catalogue : tableau de tous les livres (titre, auteur, année, catégorie, prix, disponibilité) avec le nombre de livres affichés
- Filtrage par catégorie via `catalogue.php?categorie=...`, avec message d'erreur si la catégorie n'existe pas et retour à l'affichage complet
- Page détail : `detail.php?id=...` avec vérification de l'identifiant et message d'erreur propre
- Page « À propos » avec affichage de la date du jour via une fonction PHP et un compteur de jours depuis l'ouverture de la médiathèque
- Protection des affichages avec `htmlspecialchars()` et validation des paramètres GET

## Structure du projet

```
mediatheque-mp1/
├── index.php
├── catalogue.php
├── detail.php
├── apropos.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── fonctions.php
├── data/
│   └── livres.php
├── css/
│   └── style.css
└── README.md
```

## Auteur
ALLAI Edewa Junior - GL Semestre 3
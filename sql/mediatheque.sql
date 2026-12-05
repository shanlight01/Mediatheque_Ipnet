SET NAMES utf8mb4;
DROP DATABASE IF EXISTS mediatheque;
CREATE DATABASE mediatheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mediatheque;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    auteur VARCHAR(150) NOT NULL,
    annee INT NOT NULL,
    categorie_id INT,
    prix DECIMAL(8,2) NOT NULL,
    disponible TINYINT(1) DEFAULT 1,
    CONSTRAINT fk_livres_categorie FOREIGN KEY (categorie_id)
        REFERENCES categories(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin'
) ENGINE=InnoDB;

INSERT INTO categories (nom) VALUES
('Roman africain'),
('Informatique'),
('Sciences'),
('Histoire et société');

INSERT INTO livres (titre, auteur, annee, categorie_id, prix, disponible) VALUES
('L''Enfant noir', 'Camara Laye', 1953, 1, 4500.00, 1),
('Une si longue lettre', 'Mariama Bâ', 1979, 1, 5000.00, 1),
('Les Soleils des indépendances', 'Ahmadou Kourouma', 1968, 1, 5500.00, 0),
('Le Vieux Nègre et la médaille', 'Ferdinand Oyono', 1956, 1, 4800.00, 1),
('Clean Code', 'Robert C. Martin', 2008, 2, 18500.00, 1),
('The Pragmatic Programmer', 'Andrew Hunt et David Thomas', 1999, 2, 17000.00, 1),
('Introduction to Algorithms', 'Thomas H. Cormen', 1990, 2, 32000.00, 0),
('Une brève histoire du temps', 'Stephen Hawking', 1988, 3, 9000.00, 1),
('Le Gène égoïste', 'Richard Dawkins', 1976, 3, 11000.00, 1),
('Cosmos', 'Carl Sagan', 1980, 3, 10500.00, 1),
('Les Damnés de la terre', 'Frantz Fanon', 1961, 4, 7500.00, 1),
('Sapiens', 'Yuval Noah Harari', 2011, 4, 12500.00, 1);

-- Compte de test : admin / Admin@2026
INSERT INTO utilisateurs (login, mot_de_passe, role) VALUES
('admin', '$2y$10$ZH96WAVzVEY9dQ2aOzYr2eo5iOVdv1gTlGqWKOUjwTnSlOlOQ28eS', 'admin');

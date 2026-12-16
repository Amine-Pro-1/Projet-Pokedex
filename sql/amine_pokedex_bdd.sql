-- Base de données du Pokédex
-- Crée la base, les quatre tables et les données des trois Pokémon de départ.
-- Le script peut être relancé : les tables sont supprimées puis recréées.

CREATE DATABASE IF NOT EXISTS amine_pokedex_bdd CHARACTER SET utf8mb4;
USE amine_pokedex_bdd;

-- Ordre inverse des clés étrangères
DROP TABLE IF EXISTS assoc_pokemon_type;
DROP TABLE IF EXISTS pokemon;
DROP TABLE IF EXISTS stats;
DROP TABLE IF EXISTS type;

-- ---------- Tables ----------

CREATE TABLE type (
    type_id  INT         NOT NULL,
    type_nom VARCHAR(50) NOT NULL UNIQUE,
    PRIMARY KEY (type_id)
);

-- Statistiques de base, chacune notée sur une petite échelle
CREATE TABLE stats (
    stats_id               INT NOT NULL,
    stats_pv               INT NOT NULL,
    stats_attaque          INT NOT NULL,
    stats_defense          INT NOT NULL,
    stats_attaque_speciale INT NOT NULL,
    stats_defense_speciale INT NOT NULL,
    stats_vitesse          INT NOT NULL,
    PRIMARY KEY (stats_id)
);

-- pokemon_id reprend le numéro officiel du Pokédex
CREATE TABLE pokemon (
    pokemon_id          INT           NOT NULL,
    pokemon_nom         VARCHAR(50)   NOT NULL UNIQUE,
    pokemon_img         VARCHAR(2048) NOT NULL,
    pokemon_description TEXT          NOT NULL,
    pokemon_taille      DECIMAL(5,2)  NOT NULL, -- en mètres
    pokemon_poids       DECIMAL(6,2)  NOT NULL, -- en kilogrammes
    stats_id            INT           NOT NULL UNIQUE, -- une fiche de statistiques par Pokémon
    PRIMARY KEY (pokemon_id),
    FOREIGN KEY (stats_id) REFERENCES stats (stats_id)
);

-- Un Pokémon peut avoir plusieurs types, un type concerne plusieurs Pokémon
CREATE TABLE assoc_pokemon_type (
    pokemon_id INT NOT NULL,
    type_id    INT NOT NULL,
    PRIMARY KEY (pokemon_id, type_id),
    FOREIGN KEY (pokemon_id) REFERENCES pokemon (pokemon_id),
    FOREIGN KEY (type_id) REFERENCES type (type_id)
);

-- ---------- Données ----------

INSERT INTO type (type_id, type_nom) VALUES
    (1, 'Plante'),
    (2, 'Poison'),
    (3, 'Feu'),
    (4, 'Eau');

INSERT INTO stats (stats_id, stats_pv, stats_attaque, stats_defense, stats_attaque_speciale, stats_defense_speciale, stats_vitesse) VALUES
    (1, 3, 3, 3, 4, 4, 3), -- Bulbizarre
    (2, 3, 4, 3, 4, 3, 4), -- Salamèche
    (3, 3, 3, 4, 3, 4, 3); -- Carapuce

INSERT INTO pokemon (pokemon_id, pokemon_nom, pokemon_img, pokemon_description, pokemon_taille, pokemon_poids, stats_id) VALUES
    (1, 'Bulbizarre', 'https://www.pokemon.com/static-assets/content-assets/cms2/img/pokedex/full/001.png',
     'Il porte une graine sur le dos depuis sa naissance. Elle lui fournit des nutriments et grandit avec lui.', 0.70, 6.90, 1),
    (4, 'Salamèche', 'https://www.pokemon.com/static-assets/content-assets/cms2/img/pokedex/full/004.png',
     'La flamme au bout de sa queue montre son état de forme : elle brille quand il va bien et faiblit quand il est fatigué.', 0.60, 8.50, 2),
    (7, 'Carapuce', 'https://www.pokemon.com/static-assets/content-assets/cms2/img/pokedex/full/007.png',
     'Sa carapace durcit après sa naissance. Il s’y abrite pour se défendre et projette de l’eau sur ses adversaires.', 0.50, 9.00, 3);

INSERT INTO assoc_pokemon_type (pokemon_id, type_id) VALUES
    (1, 1), -- Bulbizarre : Plante
    (1, 2), -- Bulbizarre : Poison
    (4, 3), -- Salamèche : Feu
    (7, 4); -- Carapuce : Eau

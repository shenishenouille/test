CREATE DATABASE IF NOT EXISTS `catalogue_jeux`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `catalogue_jeux`;

CREATE TABLE `jeu` (
  `id` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` VARCHAR(90) NOT NULL,
  `studio` VARCHAR(60) NOT NULL,
  `genre` VARCHAR(30) NOT NULL,
  `logo` VARCHAR(80) DEFAULT NULL,
  `telechargements` INT UNSIGNED NOT NULL,
  `variation_annuelle` INT NOT NULL,
  `note` DECIMAL(2,1) NOT NULL,
  `annee_sortie` SMALLINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
);

INSERT INTO `jeu`
  (`titre`, `studio`, `genre`, `logo`, `telechargements`, `variation_annuelle`, `note`, `annee_sortie`)
VALUES
  ('Archipel mécanique', 'Pixel Nord', 'Exploration', 'pixel-nord.svg', 92000, -4500, 8.4, 2023),
  ('Aube des lucioles', 'Atelier Lumen', 'Aventure', 'atelier-lumen.svg', 184000, 22000, 9.1, 2024),
  ('Brume sur la baie', 'Labo des marées', 'Exploration', '', 47000, 8000, 8.7, 2025),
  ('Circuit fantôme', 'Pixel Nord', 'Course', 'pixel-nord.svg', 250000, 34000, 8.9, 2022),
  ('Cosmos en papier', 'Étoile Rouge', 'Réflexion', 'etoile-rouge.svg', 156000, 12500, 9.3, 2024),
  ('Derrière les néons', 'Atelier Lumen', 'Action', 'atelier-lumen.svg', 78000, -3000, 7.8, 2021),
  ('Escale zéro', 'Chouette Bits', 'Aventure', 'chouette-bits.svg', 33000, 4100, 8.0, 2025),
  ('Fables du sous-bois', 'Labo des marées', 'Aventure', '', 121000, 9900, 9.0, 2023),
  ('Fragments d''hiver', 'Étoile Rouge', 'Réflexion', 'etoile-rouge.svg', 68000, -1200, 8.2, 2022),
  ('Glitch Garden', 'Chouette Bits', 'Action', 'chouette-bits.svg', 203000, 28000, 8.8, 2024),
  ('Horizon minuscule', 'Pixel Nord', 'Exploration', 'pixel-nord.svg', 54000, 6500, 8.5, 2025),
  ('Île à rebours', 'Atelier Lumen', 'Puzzle', 'atelier-lumen.svg', 97000, 3000, 8.6, 2021),
  ('Jardin des robots', 'Étoile Rouge', 'Stratégie', 'etoile-rouge.svg', 142000, 17800, 9.2, 2023),
  ('Kilomètre 404', 'Chouette Bits', 'Action', 'chouette-bits.svg', 86000, -7400, 7.9, 2022),
  ('Lune de poche', 'Labo des marées', 'Aventure', '', 31000, 5200, 8.3, 2025),
  ('Météore express', 'Pixel Nord', 'Course', 'pixel-nord.svg', 176000, 19500, 8.7, 2024),
  ('Nuit pixel', 'Atelier Lumen', 'Exploration', 'atelier-lumen.svg', 113000, 6400, 8.1, 2020),
  ('Ombres de cuivre', 'Étoile Rouge', 'Aventure', 'etoile-rouge.svg', 74000, -2600, 8.6, 2021),
  ('Planète pliée', 'Chouette Bits', 'Stratégie', 'chouette-bits.svg', 129000, 15100, 9.0, 2023),
  ('Quartz et vapeur', 'Labo des marées', 'Puzzle', '', 42000, 3700, 7.7, 2024),
  ('Rivage des songes', 'Atelier Lumen', 'Aventure', 'atelier-lumen.svg', 198000, 22500, 9.4, 2025),
  ('Station mirage', 'Pixel Nord', 'Exploration', 'pixel-nord.svg', 61000, -900, 8.0, 2020),
  ('Tissage cosmique', 'Étoile Rouge', 'Stratégie', 'etoile-rouge.svg', 105000, 11400, 8.8, 2022),
  ('Voyage immobile', 'Chouette Bits', 'Puzzle', 'chouette-bits.svg', 89000, 7600, 8.5, 2024);

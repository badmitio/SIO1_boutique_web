-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 04 mai 2026 à 19:28
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `badoules_boutique`
--

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
CREATE TABLE IF NOT EXISTS `categorie` (
  `id` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id`, `libelle`) VALUES
(1, 'Casque'),
(2, 'Veste'),
(3, 'Mug'),
(4, 'Modele reduit'),
(5, 'T-shirt'),
(6, 'Casquette');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(15) DEFAULT NULL,
  `passe` varchar(255) DEFAULT NULL,
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `rue` varchar(255) NOT NULL,
  `codePostal` char(5) NOT NULL,
  `ville` varchar(255) NOT NULL,
  `tel` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_client_pseudo` (`pseudo`),
  UNIQUE KEY `uq_client_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `client`
-- (mot de passe des clients de démonstration : Passe1234)
--

INSERT INTO `client` (`id`, `pseudo`, `passe`, `nom`, `prenom`, `rue`, `codePostal`, `ville`, `tel`, `email`) VALUES
(19, NULL, NULL, 'aaaa', 'aa', 'a', '11111', 'aaa', '0707070707', 'aaaaa@a.com'),
(20, 'lucie_m', '$2y$10$J62gdYbtrpQOFxgmQrFQDeJIts8LKTF8SnqPztjSzxqbq1kciutyK', 'Martin', 'Lucie', '12 rue des Lilas', '75011', 'Paris', '0601020304', 'lucie.martin@example.com'),
(21, 'theo_d', '$2y$10$v9zD3BLxiW.RuXe4JTULJeiF0UsMRKD4KRwCfUy47UCzFt6pX/B.a', 'Durand', 'Théo', '5 avenue Jean Jaurès', '69003', 'Lyon', '0612345678', 'theo.durand@example.com'),
(22, 'sarah_b', '$2y$10$42PZPhFXDQPhAfvLrMXCi.mK1GF47LpIrjHtevoXYcZTl.vP8kF/i', 'Benali', 'Sarah', '27 boulevard Gambetta', '33000', 'Bordeaux', '0698765432', 'sarah.benali@example.com'),
(23, 'hugo_l', '$2y$10$8hGnZyEGvKZ.qixDY2KO5OYS9Df.Cf7FMTJk.1nYerDKqj6QnIOny', 'Lefèvre', 'Hugo', '8 impasse du Moulin', '59000', 'Lille', '0655443322', 'hugo.lefevre@example.com'),
(24, 'emma_r', '$2y$10$uLHezlHU2KcdkpM8maa.te90iMYuHEX2BbvfBCi.PG1/2/LeqXA1K', 'Roux', 'Emma', '14 rue Saint-Michel', '44000', 'Nantes', '0644556677', 'emma.roux@example.com');

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

DROP TABLE IF EXISTS `commande`;
CREATE TABLE IF NOT EXISTS `commande` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` varchar(50) DEFAULT NULL,
  `idClient` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idClient` (`idClient`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id`, `date`, `idClient`) VALUES
(17, '2026-04-22', 19);

-- --------------------------------------------------------

--
-- Structure de la table `ecurie`
--

DROP TABLE IF EXISTS `ecurie`;
CREATE TABLE IF NOT EXISTS `ecurie` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `ecurie`
--

INSERT INTO `ecurie` (`id`, `nom`, `logo`) VALUES
(1, 'Red Bull Racing', 'https://media.formula1.com/image/upload/f_auto,c_limit,q_auto,w_1320/fom-website/teams/2025/Red-Bull-Racing'),
(2, 'McLaren', 'https://media.formula1.com/image/upload/f_auto,c_limit,q_auto,w_1320/fom-website/teams/2025/McLaren'),
(3, 'Ferrari', 'https://media.formula1.com/image/upload/f_auto,c_limit,q_auto,w_1320/fom-website/teams/2025/Ferrari'),
(4, 'Mercedes', 'https://media.formula1.com/image/upload/f_auto,c_limit,q_auto,w_1320/fom-website/teams/2025/Mercedes'),
(5, 'Aston Martin', 'https://media.formula1.com/image/upload/f_auto,c_limit,q_auto,w_1320/fom-website/teams/2025/Aston-Martin'),
(6, 'Alpine', 'https://media.formula1.com/image/upload/f_auto,c_limit,q_auto,w_1320/fom-website/teams/2025/Alpine'),
(7, 'Williams', 'https://media.formula1.com/image/upload/f_auto,c_limit,q_auto,w_1320/fom-website/teams/2025/Williams'),
(8, 'Racing Bulls', 'https://media.formula1.com/image/upload/f_auto,c_limit,q_auto,w_1320/fom-website/teams/2025/Racing-Bulls'),
(9, 'Haas', 'https://media.formula1.com/image/upload/f_auto,c_limit,q_auto,w_1320/fom-website/teams/2025/Haas'),
(10, 'Audi', 'https://media.formula1.com/image/upload/f_auto,c_limit,q_auto,w_1320/fom-website/teams/2025/Kick-Sauber'),
(11, 'test', 'ouaismagueule');

-- --------------------------------------------------------

--
-- Structure de la table `fournisseur`
--

DROP TABLE IF EXISTS `fournisseur`;
CREATE TABLE IF NOT EXISTS `fournisseur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(30) NOT NULL,
  `rue` varchar(255) NOT NULL,
  `codePostal` int NOT NULL,
  `ville` varchar(255) NOT NULL,
  `tel` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `fournisseur`
--

INSERT INTO `fournisseur` (`id`, `nom`, `rue`, `codePostal`, `ville`, `tel`, `email`) VALUES
(19, 'b', 'b', 34440, 'b', '0000000000', 'a@amail.com');

-- --------------------------------------------------------

--
-- Structure de la table `lignedecommande`
--

DROP TABLE IF EXISTS `lignedecommande`;
CREATE TABLE IF NOT EXISTS `lignedecommande` (
  `idCommande` int NOT NULL,
  `idProduit` int NOT NULL,
  `quantite` int DEFAULT NULL,
  PRIMARY KEY (`idCommande`,`idProduit`),
  KEY `idProduit` (`idProduit`),
  KEY `idCommande` (`idCommande`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `lignedecommande`
--

INSERT INTO `lignedecommande` (`idCommande`, `idProduit`, `quantite`) VALUES
(17, 51, 1),
(17, 78, 1);

-- --------------------------------------------------------

--
-- Structure de la table `pilote`
--

DROP TABLE IF EXISTS `pilote`;
CREATE TABLE IF NOT EXISTS `pilote` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `points` int DEFAULT '0',
  `idEcurie` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pilote_ecurie` (`idEcurie`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `pilote`
--

INSERT INTO `pilote` (`id`, `nom`, `prenom`, `points`, `idEcurie`) VALUES
(1, 'Verstappen', 'Max', 421, 1),
(2, 'Hadjar', 'Isack', 33, 1),
(3, 'Norris', 'Lando', 423, 2),
(4, 'Piastri', 'Oscar', 410, 2),
(5, 'Leclerc', 'Charles', 242, 3),
(6, 'Hamilton', 'Lewis', 156, 3),
(7, 'Russell', 'George', 319, 4),
(8, 'Antonelli', 'Andrea Kimi', 150, 4),
(9, 'Alonso', 'Fernando', 56, 5),
(10, 'Stroll', 'Lance', 33, 5),
(11, 'Gasly', 'Pierre', 22, 6),
(12, 'Colapinto', 'Franco', 0, 6),
(13, 'Albon', 'Alexander', 73, 7),
(14, 'Sainz', 'Carlos', 64, 7),
(15, 'Lindblad', 'Arvid', 51, 8),
(16, 'Lawson', 'Liam', 38, 8),
(17, 'Bearman', 'Oliver', 41, 9),
(18, 'Ocon', 'Esteban', 38, 9),
(19, 'Hülkenberg', 'Nico', 51, 10),
(20, 'Bortoleto', 'Gabriel', 19, 10),
(21, 'Bottas', 'Valteri', 51, 11),
(22, 'Pérez', 'Sergio', 19, 11);

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

DROP TABLE IF EXISTS `produit`;
CREATE TABLE IF NOT EXISTS `produit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL,
  `prix` decimal(6,2) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `idCategorie` int DEFAULT NULL,
  `idFournisseur` int DEFAULT NULL,
  `idEcurie` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idCategorie` (`idCategorie`),
  KEY `idFournisseur` (`idFournisseur`),
  KEY `fk_produit_ecurie` (`idEcurie`)
) ENGINE=InnoDB AUTO_INCREMENT=119 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id`, `nom`, `description`, `prix`, `image`, `idCategorie`, `idFournisseur`, `idEcurie`) VALUES
(51, 'Verstappen 2026', 'casque de Max Verstappen en 2026', 1000.00, 'verstappen2026.png', 1, NULL, 1),
(52, 'Casque Verstappen 2025', 'Réplique officielle casque Max Verstappen saison 2025', 189.99, 'verstappen_2026.png', 1, NULL, 1),
(53, 'Casque Hadjar 2025', 'Réplique officielle casque Isack Hadjar saison 2025', 149.99, 'hadjar_2026.png', 1, NULL, 1),
(54, 'Casque Norris 2025', 'Réplique officielle casque Lando Norris saison 2025', 189.99, 'norris_2026.png', 1, NULL, 2),
(55, 'Casque Piastri 2025', 'Réplique officielle casque Oscar Piastri saison 2025', 179.99, 'piastri_2026.png', 1, NULL, 2),
(56, 'Casque Leclerc 2025', 'Réplique officielle casque Charles Leclerc saison 2025', 199.99, 'leclerc_2026.png', 1, NULL, 3),
(57, 'Casque Hamilton 2025', 'Réplique officielle casque Lewis Hamilton saison 2025', 219.99, 'hamilton_2026.png', 1, NULL, 3),
(58, 'Casque Russell 2025', 'Réplique officielle casque George Russell saison 2025', 179.99, 'russell_2026.png', 1, NULL, 4),
(59, 'Casque Antonelli 2025', 'Réplique officielle casque Andrea Kimi Antonelli saison 2025', 159.99, 'antonelli_2026.png', 1, NULL, 4),
(60, 'Casque Alonso 2025', 'Réplique officielle casque Fernando Alonso saison 2025', 199.99, 'alonso_2025.png', 1, NULL, 5),
(61, 'Casque Stroll 2025', 'Réplique officielle casque Lance Stroll saison 2025', 149.99, 'stroll_2025.png', 1, NULL, 5),
(62, 'Casque Gasly 2025', 'Réplique officielle casque Pierre Gasly saison 2025', 159.99, 'gasly_2025.png', 1, NULL, 6),
(63, 'Casque Colapinto 2025', 'Réplique officielle casque Franco Colapinto saison 2025', 149.99, 'colapinto_2025.png', 1, NULL, 6),
(64, 'Casque Albon 2025', 'Réplique officielle casque Alexander Albon saison 2025', 159.99, 'albon_2026.png', 1, NULL, 7),
(65, 'Casque Sainz 2025', 'Réplique officielle casque Carlos Sainz saison 2025', 179.99, 'sainz_2026.png', 1, NULL, 7),
(66, 'Casque Lindblad 2025', 'Réplique officielle casque Arvid Lindblad saison 2025', 139.99, 'lindblad_2026.png', 1, NULL, 8),
(67, 'Casque Lawson 2025', 'Réplique officielle casque Liam Lawson saison 2025', 149.99, 'lawson_2026.png', 1, NULL, 8),
(68, 'Casque Bearman 2025', 'Réplique officielle casque Oliver Bearman saison 2025', 149.99, 'bearman_2025.png', 1, NULL, 9),
(69, 'Casque Ocon 2025', 'Réplique officielle casque Esteban Ocon saison 2025', 149.99, 'ocon_2025.png', 1, NULL, 9),
(70, 'Casque Hulkenberg 2025', 'Réplique officielle casque Nico Hülkenberg saison 2025', 159.99, 'hulkenberg_2025.png', 1, NULL, 10),
(71, 'Casque Bortoleto 2025', 'Réplique officielle casque Gabriel Bortoleto saison 2025', 139.99, 'bortoleto_2025.png', 1, NULL, 10),
(72, 'Veste Red Bull Racing 2025', 'Veste softshell officielle Red Bull Racing 2025', 129.99, 'veste_redbull.jpg', 2, NULL, 1),
(73, 'Veste McLaren 2025', 'Veste softshell officielle McLaren 2025', 129.99, 'veste_mclaren.jpg', 2, NULL, 2),
(74, 'Veste Ferrari 2025', 'Veste softshell officielle Scuderia Ferrari 2025', 139.99, 'veste_ferrari.jpg', 2, NULL, 3),
(75, 'Veste Mercedes 2025', 'Veste softshell officielle Mercedes-AMG 2025', 129.99, 'veste_mercedes.jpg', 2, NULL, 4),
(76, 'Veste Aston Martin 2025', 'Veste softshell officielle Aston Martin 2025', 129.99, 'veste_astonmartin.jpg', 2, NULL, 5),
(77, 'Veste Alpine 2025', 'Veste softshell officielle Alpine F1 Team 2025', 119.99, 'veste_alpine.jpg', 2, NULL, 6),
(78, 'Veste Williams 2025', 'Veste softshell officielle Williams Racing 2025', 119.99, 'veste_williams.jpg', 2, NULL, 7),
(79, 'Veste Racing Bulls 2025', 'Veste softshell officielle Racing Bulls 2025', 119.99, 'veste_racingbulls.jpg', 2, NULL, 8),
(80, 'Veste Haas 2025', 'Veste softshell officielle MoneyGram Haas 2025', 109.99, 'veste_haas.jpg', 2, NULL, 9),
(81, 'Veste Audi 2025', 'Veste softshell officielle Audi F1 Team 2025', 119.99, 'veste_audi.jpg', 2, NULL, 10),
(82, 'T-shirt Red Bull Racing 2025', 'T-shirt officiel Red Bull Racing 2025', 49.99, 'tshirt_redbull.jpg', 5, NULL, 1),
(83, 'T-shirt McLaren 2025', 'T-shirt officiel McLaren 2025', 49.99, 'tshirt_mclaren.jpg', 5, NULL, 2),
(84, 'T-shirt Ferrari 2025', 'T-shirt officiel Scuderia Ferrari 2025', 54.99, 'tshirt_ferrari.jpg', 5, NULL, 3),
(85, 'T-shirt Mercedes 2025', 'T-shirt officiel Mercedes-AMG 2025', 49.99, 'tshirt_mercedes.jpg', 5, NULL, 4),
(86, 'T-shirt Aston Martin 2025', 'T-shirt officiel Aston Martin F1 2025', 49.99, 'tshirt_astonmartin.jpg', 5, NULL, 5),
(87, 'T-shirt Alpine 2025', 'T-shirt officiel Alpine F1 Team 2025', 44.99, 'tshirt_alpine.jpg', 5, NULL, 6),
(88, 'T-shirt Williams 2025', 'T-shirt officiel Williams Racing 2025', 44.99, 'tshirt_williams.jpg', 5, NULL, 7),
(89, 'T-shirt Racing Bulls 2025', 'T-shirt officiel Racing Bulls 2025', 44.99, 'tshirt_racingbulls.jpg', 5, NULL, 8),
(90, 'T-shirt Haas 2025', 'T-shirt officiel MoneyGram Haas 2025', 39.99, 'tshirt_haas.jpg', 5, NULL, 9),
(91, 'T-shirt Audi 2025', 'T-shirt officiel Audi F1 Team 2025', 44.99, 'tshirt_audi.jpg', 5, NULL, 10),
(92, 'Mug Red Bull Racing', 'Mug céramique 350ml Red Bull Racing', 19.99, 'mug_redbull.jpg', 3, NULL, 1),
(93, 'Mug McLaren', 'Mug céramique 350ml McLaren', 19.99, 'mug_mclaren.jpg', 3, NULL, 2),
(94, 'Mug Ferrari', 'Mug céramique 350ml Scuderia Ferrari', 21.99, 'mug_ferrari.jpg', 3, NULL, 3),
(95, 'Mug Mercedes', 'Mug céramique 350ml Mercedes-AMG', 19.99, 'mug_mercedes.jpg', 3, NULL, 4),
(96, 'Mug Aston Martin', 'Mug céramique 350ml Aston Martin F1', 19.99, 'mug_astonmartin.jpg', 3, NULL, 5),
(97, 'Mug Alpine', 'Mug céramique 350ml Alpine F1 Team', 17.99, 'mug_alpine.jpg', 3, NULL, 6),
(98, 'Mug Williams', 'Mug céramique 350ml Williams Racing', 17.99, 'mug_williams.jpg', 3, NULL, 7),
(99, 'Mug Haas', 'Mug céramique 350ml MoneyGram Haas', 17.99, 'mug_haas.jpg', 3, NULL, 9),
(100, 'Modele RB20 1/43', 'Modèle réduit Red Bull RB20 2024 échelle 1/43', 39.99, 'modele_rb20_143.jpg', 4, NULL, 1),
(101, 'Modele RB20 1/18', 'Modèle réduit Red Bull RB20 2024 échelle 1/18', 189.99, 'modele_rb20_118.jpg', 4, NULL, 1),
(102, 'Modele MCL38 1/43', 'Modèle réduit McLaren MCL38 2024 échelle 1/43', 39.99, 'modele_mcl38_143.jpg', 4, NULL, 2),
(103, 'Modele MCL38 1/18', 'Modèle réduit McLaren MCL38 2024 échelle 1/18', 179.99, 'modele_mcl38_118.jpg', 4, NULL, 2),
(104, 'Modele SF-24 1/43', 'Modèle réduit Ferrari SF-24 2024 échelle 1/43', 44.99, 'modele_sf24_143.jpg', 4, NULL, 3),
(105, 'Modele SF-24 1/18', 'Modèle réduit Ferrari SF-24 2024 échelle 1/18', 199.99, 'modele_sf24_118.jpg', 4, NULL, 3),
(106, 'Modele W15 1/43', 'Modèle réduit Mercedes W15 2024 échelle 1/43', 39.99, 'modele_w15_143.jpg', 4, NULL, 4),
(107, 'Modele AMR24 1/43', 'Modèle réduit Aston Martin AMR24 2024 échelle 1/43', 39.99, 'modele_amr24_143.jpg', 4, NULL, 5),
(108, 'Casquette Red Bull Racing 2025', 'Casquette officielle Red Bull Racing 2025', 34.99, 'casquette_redbull.jpg', 6, NULL, 1),
(109, 'Casquette McLaren 2025', 'Casquette officielle McLaren 2025', 34.99, 'casquette_mclaren.jpg', 6, NULL, 2),
(110, 'Casquette Ferrari 2025', 'Casquette officielle Scuderia Ferrari 2025', 37.99, 'casquette_ferrari.jpg', 6, NULL, 3),
(111, 'Casquette Mercedes 2025', 'Casquette officielle Mercedes-AMG 2025', 34.99, 'casquette_mercedes.jpg', 6, NULL, 4),
(112, 'Casquette Aston Martin 2025', 'Casquette officielle Aston Martin F1 2025', 34.99, 'casquette_astonmartin.jpg', 6, NULL, 5),
(113, 'Casquette Alpine 2025', 'Casquette officielle Alpine F1 Team 2025', 29.99, 'casquette_alpine.jpg', 6, NULL, 6),
(114, 'Casquette Williams 2025', 'Casquette officielle Williams Racing 2025', 29.99, 'casquette_williams.jpg', 6, NULL, 7),
(115, 'Casquette Haas 2025', 'Casquette officielle MoneyGram Haas 2025', 29.99, 'casquette_haas.jpg', 6, NULL, 9),
(116, 'Casquette Audi 2025', 'Casquette officielle Audi F1 Team 2025', 29.99, 'casquette_audi.jpg', 6, NULL, 10);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `login` varchar(100) NOT NULL,
  `passe` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `isAdmin` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `login`, `passe`, `email`, `isAdmin`) VALUES
(1, 'grandChef', 'a227047a05306bce6fa7dc6d8f6dea6e9b01c9b0', 'grandchef@sio.net', 1),
(2, 'moyenChef', '57abe04bcdb2324f8d5eeb8c75cf1843cd0ce999', 'moyenChef@sio.net', 0),
(3, 'petitChef', '131c65314283e6861b67188b183fa6dd7363b4c5', 'petitChef@sio.net', 0);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `commande_ibfk_1` FOREIGN KEY (`idClient`) REFERENCES `client` (`id`);

--
-- Contraintes pour la table `lignedecommande`
--
ALTER TABLE `lignedecommande`
  ADD CONSTRAINT `lignedecommande_ibfk_1` FOREIGN KEY (`idCommande`) REFERENCES `commande` (`id`),
  ADD CONSTRAINT `lignedecommande_ibfk_2` FOREIGN KEY (`idProduit`) REFERENCES `produit` (`id`);

--
-- Contraintes pour la table `pilote`
--
ALTER TABLE `pilote`
  ADD CONSTRAINT `fk_pilote_ecurie` FOREIGN KEY (`idEcurie`) REFERENCES `ecurie` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `produit`
--
ALTER TABLE `produit`
  ADD CONSTRAINT `fk_produit_ecurie` FOREIGN KEY (`idEcurie`) REFERENCES `ecurie` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `produit_ibfk_1` FOREIGN KEY (`idCategorie`) REFERENCES `categorie` (`id`),
  ADD CONSTRAINT `produit_ibfk_2` FOREIGN KEY (`idFournisseur`) REFERENCES `fournisseur` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

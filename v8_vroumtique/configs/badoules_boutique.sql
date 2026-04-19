-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 16 avr. 2026 à 14:06
-- Version du serveur : 8.0.31
-- Version de PHP : 8.0.26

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
(1, 'Casque');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `rue` varchar(255) NOT NULL,
  `codePostal` int NOT NULL,
  `ville` varchar(255) NOT NULL,
  `tel` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
(11, 'Cadillac', 'ouaismagueule');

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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id`, `nom`, `description`, `prix`, `image`, `idCategorie`, `idFournisseur`, `idEcurie`) VALUES
(51, 'Verstappen 2026', 'casque de Max Verstappen en 2026', '1000.00', 'verstappen2026.png', 1, NULL, NULL);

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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `login`, `passe`, `email`, `isAdmin`) VALUES
(1, 'grandChef', 'a227047a05306bce6fa7dc6d8f6dea6e9b01c9b0', 'grandchef@sio.net', 1);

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

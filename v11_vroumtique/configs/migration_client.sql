-- ============================================================
-- Migration : comptes clients (pseudo + mot de passe) sur la table `client`
-- À exécuter UNE SEULE FOIS sur une base déjà installée (phpMyAdmin > SQL).
-- Mot de passe de tous les clients de démonstration : Passe1234
-- ============================================================

-- 1) Table en UTF-8 (accents) + colonnes adaptées à une vraie inscription
ALTER TABLE `client` CONVERT TO CHARACTER SET utf8mb4;

ALTER TABLE `client`
  MODIFY `codePostal` CHAR(5) NOT NULL,          -- CHAR et non INT : conserve le 0 de 01000
  MODIFY `email` VARCHAR(100) NOT NULL,          -- 30 caractères étaient trop courts
  ADD COLUMN `pseudo` VARCHAR(15) NULL AFTER `id`,
  ADD COLUMN `passe`  VARCHAR(255) NULL AFTER `pseudo`,   -- hash bcrypt (60 car.)
  ADD UNIQUE KEY `uq_client_pseudo` (`pseudo`),
  ADD UNIQUE KEY `uq_client_email` (`email`);

UPDATE `client` SET `codePostal` = LPAD(`codePostal`, 5, '0');

-- 2) Clients de démonstration (mot de passe : Passe1234)
INSERT INTO `client` (`pseudo`, `passe`, `nom`, `prenom`, `rue`, `codePostal`, `ville`, `tel`, `email`) VALUES
('lucie_m', '$2y$10$J62gdYbtrpQOFxgmQrFQDeJIts8LKTF8SnqPztjSzxqbq1kciutyK', 'Martin', 'Lucie', '12 rue des Lilas', '75011', 'Paris', '0601020304', 'lucie.martin@example.com'),
('theo_d', '$2y$10$v9zD3BLxiW.RuXe4JTULJeiF0UsMRKD4KRwCfUy47UCzFt6pX/B.a', 'Durand', 'Théo', '5 avenue Jean Jaurès', '69003', 'Lyon', '0612345678', 'theo.durand@example.com'),
('sarah_b', '$2y$10$42PZPhFXDQPhAfvLrMXCi.mK1GF47LpIrjHtevoXYcZTl.vP8kF/i', 'Benali', 'Sarah', '27 boulevard Gambetta', '33000', 'Bordeaux', '0698765432', 'sarah.benali@example.com'),
('hugo_l', '$2y$10$8hGnZyEGvKZ.qixDY2KO5OYS9Df.Cf7FMTJk.1nYerDKqj6QnIOny', 'Lefèvre', 'Hugo', '8 impasse du Moulin', '59000', 'Lille', '0655443322', 'hugo.lefevre@example.com'),
('emma_r', '$2y$10$uLHezlHU2KcdkpM8maa.te90iMYuHEX2BbvfBCi.PG1/2/LeqXA1K', 'Roux', 'Emma', '14 rue Saint-Michel', '44000', 'Nantes', '0644556677', 'emma.roux@example.com');

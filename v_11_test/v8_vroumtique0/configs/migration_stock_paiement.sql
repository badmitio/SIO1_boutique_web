-- ============================================================================
--  Migration : stock des produits et suivi des paiements
--  À exécuter UNE SEULE FOIS sur une base déjà installée (phpMyAdmin > SQL),
--  AVANT procedures_fonctions_triggers.sql.
--  (Une deuxième exécution affiche « Duplicate column name » : sans conséquence.)
-- ============================================================================

-- Jeu de caractères : indispensable pour que les accents des messages des triggers
-- soient enregistrés correctement, quel que soit l'outil utilisé pour exécuter ce script.
SET NAMES utf8mb4;

-- 1) Stock disponible de chaque produit (50 par défaut)
ALTER TABLE `produit`
  ADD COLUMN `qteStock` INT NOT NULL DEFAULT 50 AFTER `prix`;

-- 2) Commandes : vraie date (les dates existantes sont au format AAAA-MM-JJ)
--    et indicateur « en attente de règlement »
ALTER TABLE `commande`
  MODIFY `date` DATE NULL,
  ADD COLUMN `attenteDeReglement` TINYINT(1) NOT NULL DEFAULT 0;

-- 3) Commandes de démonstration pour les clients de démonstration
--    (sans effet si ces clients n'existent pas : voir migration_client.sql)
INSERT INTO `commande` (`date`, `idClient`, `attenteDeReglement`)
SELECT '2026-10-03', id, 0 FROM `client` WHERE pseudo = 'lucie_m';
SET @idCmd = (SELECT MAX(C.id) FROM `commande` C INNER JOIN `client` K ON K.id = C.idClient
              WHERE K.pseudo = 'lucie_m' AND C.date = '2026-10-03');
INSERT INTO `lignedecommande` (`idCommande`, `idProduit`, `quantite`)
SELECT @idCmd, 52, 1 FROM DUAL WHERE @idCmd IS NOT NULL;
INSERT INTO `lignedecommande` (`idCommande`, `idProduit`, `quantite`)
SELECT @idCmd, 53, 2 FROM DUAL WHERE @idCmd IS NOT NULL;

INSERT INTO `commande` (`date`, `idClient`, `attenteDeReglement`)
SELECT '2026-11-02', id, 0 FROM `client` WHERE pseudo = 'lucie_m';
SET @idCmd = (SELECT MAX(C.id) FROM `commande` C INNER JOIN `client` K ON K.id = C.idClient
              WHERE K.pseudo = 'lucie_m' AND C.date = '2026-11-02');
INSERT INTO `lignedecommande` (`idCommande`, `idProduit`, `quantite`)
SELECT @idCmd, 56, 1 FROM DUAL WHERE @idCmd IS NOT NULL;

-- Commande de theo_d en attente de règlement : il ne pourra pas en repasser tant qu'elle n'est pas réglée
INSERT INTO `commande` (`date`, `idClient`, `attenteDeReglement`)
SELECT '2026-10-20', id, 1 FROM `client` WHERE pseudo = 'theo_d';
SET @idCmd = (SELECT MAX(C.id) FROM `commande` C INNER JOIN `client` K ON K.id = C.idClient
              WHERE K.pseudo = 'theo_d' AND C.date = '2026-10-20');
INSERT INTO `lignedecommande` (`idCommande`, `idProduit`, `quantite`)
SELECT @idCmd, 54, 1 FROM DUAL WHERE @idCmd IS NOT NULL;

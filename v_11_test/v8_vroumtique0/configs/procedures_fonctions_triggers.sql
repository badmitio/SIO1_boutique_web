-- ============================================================================
--  PROCÉDURES, FONCTIONS STOCKÉES ET TRIGGERS DE LA BOUTIQUE
--
--  Conventions (atelier PS / FS / triggers) :
--    • préfixe "_" devant chaque objet (ils s'affichent après les tables)
--    • suffixe _FS pour une fonction ;  paramètres préfixés "param", variables locales "my"
--    • triggers : _before|after_evenement_TABLE_objectif
--
--  Appels côté PHP :  CALL `_procedure`(...)   |   SELECT `_fonction`(...)
--
--  Ce fichier peut être ré-exécuté sans risque : chaque objet est supprimé puis recréé.
--  À exécuter APRÈS migration_stock_paiement.sql (colonnes qteStock et attenteDeReglement).
--  Dans phpMyAdmin (onglet SQL) : si une erreur de syntaxe apparaît, mettre le champ
--  « Délimiteur » à $$ et retirer les lignes DELIMITER.
-- ============================================================================

-- Jeu de caractères : indispensable pour que les accents des messages des triggers
-- soient enregistrés correctement, quel que soit l'outil utilisé pour exécuter ce script.
SET NAMES utf8mb4;

DELIMITER $$

-- ═════════════════════ FONCTIONS STOCKÉES ═════════════════════

DROP FUNCTION IF EXISTS `_selectNbCommandesByClient_FS`$$
CREATE FUNCTION `_selectNbCommandesByClient_FS`(paramIdClient INT) RETURNS INT
    READS SQL DATA
BEGIN
    DECLARE myNbCommandes INT;

    SET myNbCommandes = (SELECT COUNT(id) FROM commande WHERE idClient = paramIdClient);

    RETURN myNbCommandes;
END$$

DROP FUNCTION IF EXISTS `_calculerTotalCommande_FS`$$
CREATE FUNCTION `_calculerTotalCommande_FS`(paramIdCommande INT) RETURNS DECIMAL(10,2)
    READS SQL DATA
BEGIN
    DECLARE myTotal DECIMAL(10,2);

    SET myTotal = (SELECT IFNULL(SUM(P.prix * L.quantite), 0)
                   FROM lignedecommande L
                   INNER JOIN produit P ON P.id = L.idProduit
                   WHERE L.idCommande = paramIdCommande);

    RETURN myTotal;
END$$

DROP FUNCTION IF EXISTS `_selectNbProduitsByCategorie_FS`$$
CREATE FUNCTION `_selectNbProduitsByCategorie_FS`(paramIdCategorie INT) RETURNS INT
    READS SQL DATA
BEGIN
    RETURN (SELECT COUNT(id) FROM produit WHERE idCategorie = paramIdCategorie);
END$$

DROP FUNCTION IF EXISTS `_selectNbProduitsByEcurie_FS`$$
CREATE FUNCTION `_selectNbProduitsByEcurie_FS`(paramIdEcurie INT) RETURNS INT
    READS SQL DATA
BEGIN
    RETURN (SELECT COUNT(id) FROM produit WHERE idEcurie = paramIdEcurie);
END$$


-- ═════════════════════ PROCÉDURES STOCKÉES ═════════════════════

-- Tous les produits avec catégorie, écurie et fournisseur (requête de consultation)
DROP PROCEDURE IF EXISTS `_selectDetailsProduits`$$
CREATE PROCEDURE `_selectDetailsProduits`()
    READS SQL DATA
BEGIN
    SELECT P.*, C.libelle, E.nom AS nomEcurie, F.nom AS nomFournisseur
    FROM produit P
    LEFT JOIN categorie C ON C.id = P.idCategorie
    LEFT JOIN ecurie E ON E.id = P.idEcurie
    LEFT JOIN fournisseur F ON F.id = P.idFournisseur;
END$$

-- Suppression d'un produit (requête action)
DROP PROCEDURE IF EXISTS `_deleteProduitById`$$
CREATE PROCEDURE `_deleteProduitById`(IN paramIdProduit INT)
BEGIN
    DELETE FROM produit WHERE id = paramIdProduit;
END$$

-- Historique des commandes d'un client (le total vient de la fonction _calculerTotalCommande_FS)
DROP PROCEDURE IF EXISTS `_selectCommandesByClient`$$
CREATE PROCEDURE `_selectCommandesByClient`(IN paramIdClient INT)
    READS SQL DATA
BEGIN
    SELECT C.id, C.date, C.attenteDeReglement,
           IFNULL(SUM(L.quantite), 0) AS nbArticles,
           `_calculerTotalCommande_FS`(C.id) AS total
    FROM commande C
    LEFT JOIN lignedecommande L ON L.idCommande = C.id
    WHERE C.idClient = paramIdClient
    GROUP BY C.id, C.date, C.attenteDeReglement
    ORDER BY C.date DESC, C.id DESC;
END$$

-- Détail d'une commande (utile pour le récapitulatif du panier)
DROP PROCEDURE IF EXISTS `_selectLignesByCommande`$$
CREATE PROCEDURE `_selectLignesByCommande`(IN paramIdCommande INT)
    READS SQL DATA
BEGIN
    SELECT P.id AS idProduit, P.nom, P.prix, L.quantite, P.prix * L.quantite AS sousTotal
    FROM lignedecommande L
    INNER JOIN produit P ON P.id = L.idProduit
    WHERE L.idCommande = paramIdCommande;
END$$

-- Catégories avec leur nombre de produits (menu « Explorer »)
DROP PROCEDURE IF EXISTS `_selectCategoriesAvecNbProduits`$$
CREATE PROCEDURE `_selectCategoriesAvecNbProduits`()
    READS SQL DATA
BEGIN
    SELECT C.*, `_selectNbProduitsByCategorie_FS`(C.id) AS nbProduits
    FROM categorie C;
END$$

-- Écuries avec leur nombre de produits (menu « Écuries »)
DROP PROCEDURE IF EXISTS `_selectEcuriesAvecNbProduits`$$
CREATE PROCEDURE `_selectEcuriesAvecNbProduits`()
    READS SQL DATA
BEGIN
    SELECT E.*, `_selectNbProduitsByEcurie_FS`(E.id) AS nbProduits
    FROM ecurie E;
END$$


-- ═════════════════════ TRIGGERS : COMMANDES ET STOCK ═════════════════════

-- Ajout d'une ligne de commande : contrôle de la quantité et du stock, puis le stock est décrémenté.
-- BEFORE INSERT : on met le stock à jour avant l'insertion, pour que personne d'autre
-- n'achète le produit pendant notre propre achat.
DROP TRIGGER IF EXISTS `_before_insert_LIGNEDECOMMANDE_updateQteStockProduit`$$
CREATE TRIGGER `_before_insert_LIGNEDECOMMANDE_updateQteStockProduit`
BEFORE INSERT ON `lignedecommande` FOR EACH ROW
BEGIN
    DECLARE myStock INT;
    DECLARE myNomProduit VARCHAR(50);
    DECLARE myMessage VARCHAR(120);

    IF NEW.quantite IS NULL OR NEW.quantite <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La quantité commandée doit être supérieure à 0.';
    END IF;

    SELECT qteStock, nom INTO myStock, myNomProduit FROM produit WHERE id = NEW.idProduit;

    IF myStock < NEW.quantite THEN
        SET myMessage = CONCAT('Stock insuffisant pour ', myNomProduit, ' : ', myStock, ' disponible(s).');
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = myMessage;
    END IF;

    UPDATE produit SET qteStock = qteStock - NEW.quantite WHERE id = NEW.idProduit;
END$$

-- Modification d'une ligne de commande : on ajuste le stock selon la différence
DROP TRIGGER IF EXISTS `_before_update_LIGNEDECOMMANDE_updateQteStockProduit`$$
CREATE TRIGGER `_before_update_LIGNEDECOMMANDE_updateQteStockProduit`
BEFORE UPDATE ON `lignedecommande` FOR EACH ROW
BEGIN
    DECLARE myStock INT;
    DECLARE myNomProduit VARCHAR(50);
    DECLARE myMessage VARCHAR(120);
    DECLARE myDifference INT;

    IF NEW.quantite IS NULL OR NEW.quantite <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La quantité commandée doit être supérieure à 0.';
    END IF;

    IF NEW.idProduit = OLD.idProduit THEN
        -- Même produit : seule la différence de quantité touche au stock
        SET myDifference = NEW.quantite - OLD.quantite;
        IF myDifference > 0 THEN
            SELECT qteStock, nom INTO myStock, myNomProduit FROM produit WHERE id = NEW.idProduit;
            IF myStock < myDifference THEN
                SET myMessage = CONCAT('Stock insuffisant pour ', myNomProduit, ' : ', myStock, ' disponible(s).');
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = myMessage;
            END IF;
        END IF;
        UPDATE produit SET qteStock = qteStock - myDifference WHERE id = NEW.idProduit;
    ELSE
        -- Produit changé : on rend l'ancien stock et on prend le nouveau
        SELECT qteStock, nom INTO myStock, myNomProduit FROM produit WHERE id = NEW.idProduit;
        IF myStock < NEW.quantite THEN
            SET myMessage = CONCAT('Stock insuffisant pour ', myNomProduit, ' : ', myStock, ' disponible(s).');
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = myMessage;
        END IF;
        UPDATE produit SET qteStock = qteStock + OLD.quantite WHERE id = OLD.idProduit;
        UPDATE produit SET qteStock = qteStock - NEW.quantite WHERE id = NEW.idProduit;
    END IF;
END$$

-- Suppression d'une ligne de commande : le stock est rendu
DROP TRIGGER IF EXISTS `_before_delete_LIGNEDECOMMANDE_restoreQteStockProduit`$$
CREATE TRIGGER `_before_delete_LIGNEDECOMMANDE_restoreQteStockProduit`
BEFORE DELETE ON `lignedecommande` FOR EACH ROW
BEGIN
    UPDATE produit SET qteStock = qteStock + OLD.quantite WHERE id = OLD.idProduit;
END$$

-- Nouvelle commande : refusée si le client a encore des commandes en attente de règlement
DROP TRIGGER IF EXISTS `_before_insert_COMMANDE_verifPaiement`$$
CREATE TRIGGER `_before_insert_COMMANDE_verifPaiement`
BEFORE INSERT ON `commande` FOR EACH ROW
BEGIN
    DECLARE myCompteur INT;
    DECLARE myMessage VARCHAR(100);

    IF NEW.idClient IS NOT NULL THEN
        SET myCompteur = (SELECT COUNT(*) FROM commande
                          WHERE idClient = NEW.idClient
                          AND attenteDeReglement = 1);

        IF (myCompteur > 0) THEN
            SET myMessage = 'Désolé, il faut d''abord régler toutes les anciennes commandes.';
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = myMessage;
        END IF;
    END IF;
END$$

-- Nouvelle commande sans date : la date du jour est utilisée
DROP TRIGGER IF EXISTS `_before_insert_COMMANDE_dateAuto`$$
CREATE TRIGGER `_before_insert_COMMANDE_dateAuto`
BEFORE INSERT ON `commande` FOR EACH ROW
BEGIN
    IF NEW.date IS NULL THEN
        SET NEW.date = CURDATE();
    END IF;
END$$


-- ═════════════════════ TRIGGERS : SUPPRESSIONS PROTÉGÉES ═════════════════════
-- Message clair à la place de l'erreur de clé étrangère. Le BEFORE DELETE se déclenche
-- avant le contrôle des clés étrangères.

DROP TRIGGER IF EXISTS `_before_delete_PRODUIT_verifCommandes`$$
CREATE TRIGGER `_before_delete_PRODUIT_verifCommandes`
BEFORE DELETE ON `produit` FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM lignedecommande WHERE idProduit = OLD.id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Suppression impossible : ce produit figure dans des commandes.';
    END IF;
END$$

DROP TRIGGER IF EXISTS `_before_delete_ECURIE_verifProduits`$$
CREATE TRIGGER `_before_delete_ECURIE_verifProduits`
BEFORE DELETE ON `ecurie` FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM produit WHERE idEcurie = OLD.id)
       OR EXISTS (SELECT 1 FROM pilote WHERE idEcurie = OLD.id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Suppression impossible : cette écurie possède encore des produits ou des pilotes.';
    END IF;
END$$

DROP TRIGGER IF EXISTS `_before_delete_CATEGORIE_verifProduits`$$
CREATE TRIGGER `_before_delete_CATEGORIE_verifProduits`
BEFORE DELETE ON `categorie` FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM produit WHERE idCategorie = OLD.id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Suppression impossible : cette catégorie contient encore des produits.';
    END IF;
END$$


-- ═════════════════════ TRIGGERS : COHÉRENCE DES DONNÉES ═════════════════════

DROP TRIGGER IF EXISTS `_before_insert_PRODUIT_verifPrixEtStock`$$
CREATE TRIGGER `_before_insert_PRODUIT_verifPrixEtStock`
BEFORE INSERT ON `produit` FOR EACH ROW
BEGIN
    IF NEW.prix IS NOT NULL AND NEW.prix < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Le prix ne peut pas être négatif.';
    END IF;
    IF NEW.qteStock < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Le stock ne peut pas être négatif.';
    END IF;
END$$

DROP TRIGGER IF EXISTS `_before_update_PRODUIT_verifPrixEtStock`$$
CREATE TRIGGER `_before_update_PRODUIT_verifPrixEtStock`
BEFORE UPDATE ON `produit` FOR EACH ROW
BEGIN
    IF NEW.prix IS NOT NULL AND NEW.prix < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Le prix ne peut pas être négatif.';
    END IF;
    IF NEW.qteStock < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Le stock ne peut pas être négatif.';
    END IF;
END$$

-- Adresse mail toujours enregistrée en minuscules et sans espaces autour
DROP TRIGGER IF EXISTS `_before_insert_CLIENT_normaliserEmail`$$
CREATE TRIGGER `_before_insert_CLIENT_normaliserEmail`
BEFORE INSERT ON `client` FOR EACH ROW
BEGIN
    SET NEW.email = LOWER(TRIM(NEW.email));
END$$

DROP TRIGGER IF EXISTS `_before_update_CLIENT_normaliserEmail`$$
CREATE TRIGGER `_before_update_CLIENT_normaliserEmail`
BEFORE UPDATE ON `client` FOR EACH ROW
BEGIN
    SET NEW.email = LOWER(TRIM(NEW.email));
END$$

DELIMITER ;

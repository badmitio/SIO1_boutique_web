-- ====================================================================================
--  Procédures stockées de la table "ecurie"
--  Elles remplacent les requêtes écrites dans GestionBoutique pour les écuries.
--  La table "categorie" garde des requêtes préparées dans le PHP : on peut comparer.
--
--  À exécuter une fois sur chaque base (locale ET en ligne), par exemple dans
--  phpMyAdmin : choisir la base, onglet "Importer", sélectionner ce fichier.
-- ====================================================================================

DELIMITER $$

-- Liste de toutes les écuries (menu de gauche et administration)
DROP PROCEDURE IF EXISTS sp_ecurie_lister $$
CREATE PROCEDURE sp_ecurie_lister()
BEGIN
    SELECT id, nom, logo
    FROM ecurie
    ORDER BY id;
END $$

-- Produits d'une écurie, avec le libellé de leur catégorie
DROP PROCEDURE IF EXISTS sp_ecurie_produits $$
CREATE PROCEDURE sp_ecurie_produits(IN p_nom VARCHAR(100) CHARACTER SET utf8mb4)
BEGIN
    SELECT P.*, C.libelle, E.nom AS nomEcurie
    FROM produit P
    LEFT JOIN categorie C ON C.id = P.idCategorie
    INNER JOIN ecurie E ON E.id = P.idEcurie
    WHERE E.nom = p_nom;
END $$

-- Ajout d'une écurie
DROP PROCEDURE IF EXISTS sp_ecurie_ajouter $$
CREATE PROCEDURE sp_ecurie_ajouter(IN p_nom VARCHAR(100) CHARACTER SET utf8mb4,
                                   IN p_logo VARCHAR(255) CHARACTER SET utf8mb4)
BEGIN
    INSERT INTO ecurie (nom, logo)
    VALUES (p_nom, p_logo);
END $$

-- Modification d'une écurie
DROP PROCEDURE IF EXISTS sp_ecurie_modifier $$
CREATE PROCEDURE sp_ecurie_modifier(IN p_id INT,
                                    IN p_nom VARCHAR(100) CHARACTER SET utf8mb4,
                                    IN p_logo VARCHAR(255) CHARACTER SET utf8mb4)
BEGIN
    UPDATE ecurie
    SET nom = p_nom, logo = p_logo
    WHERE id = p_id;
END $$

-- Suppression d'une écurie (la clé étrangère la refuse si des produits ou des pilotes l'utilisent)
DROP PROCEDURE IF EXISTS sp_ecurie_supprimer $$
CREATE PROCEDURE sp_ecurie_supprimer(IN p_id INT)
BEGIN
    DELETE FROM ecurie
    WHERE id = p_id;
END $$

DELIMITER ;

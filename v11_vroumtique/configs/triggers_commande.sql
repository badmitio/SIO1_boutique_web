-- ====================================================================================
--  Triggers de la table "lignedecommande"
--
--  Rôle : la base elle-même refuse une ligne de commande dont la quantité est absente
--  ou inférieure à 1. Le PHP contrôle déjà les quantités, mais ce contrôle ne protège pas
--  d'une écriture faite autrement (phpMyAdmin, autre programme, oubli dans le code).
--
--  Ils se déclenchent AUTOMATIQUEMENT avant chaque INSERT et chaque UPDATE : aucun appel
--  n'est nécessaire dans le PHP. Pendant la validation d'une commande (transaction), un refus
--  annule toute la commande.
--
--  À exécuter une fois sur chaque base (locale ET en ligne), par exemple dans
--  phpMyAdmin : choisir la base, onglet "Importer", sélectionner ce fichier.
-- ====================================================================================

DELIMITER $$

-- Avant l'ajout d'une ligne de commande
DROP TRIGGER IF EXISTS trg_lignedecommande_avant_ajout $$
CREATE TRIGGER trg_lignedecommande_avant_ajout
BEFORE INSERT ON lignedecommande
FOR EACH ROW
BEGIN
    IF NEW.quantite IS NULL OR NEW.quantite < 1 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Ajout refuse : la quantite doit etre superieure ou egale a 1';
    END IF;
END $$

-- Avant la modification d'une ligne de commande
DROP TRIGGER IF EXISTS trg_lignedecommande_avant_modif $$
CREATE TRIGGER trg_lignedecommande_avant_modif
BEFORE UPDATE ON lignedecommande
FOR EACH ROW
BEGIN
    IF NEW.quantite IS NULL OR NEW.quantite < 1 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Modification refusee : la quantite doit etre superieure ou egale a 1';
    END IF;
END $$

DELIMITER ;

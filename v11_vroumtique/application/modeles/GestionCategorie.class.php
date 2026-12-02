<?php
/**
 * Modèle de la table "categorie" : les requêtes SQL sont écrites dans le PHP
 * (à comparer avec GestionEcurie, qui appelle des procédures stockées).
 * La connexion et l'exécution des requêtes sont héritées de ModelePDO.
 */
class GestionCategorie extends ModelePDO
{
    /**
     * @return array Toutes les catégories : objets {id, libelle}
     */
    public static function getLesCategories()
    {
        return self::select('SELECT * FROM categorie');
    }

    /**
     * Produits d'une catégorie
     * @param string $libelleCategorie Libellé de la catégorie
     * @return array Produits avec le libellé de leur catégorie
     */
    public static function getLesProduitsByCategorie($libelleCategorie)
    {
        // P.* puis C.libelle : avec "SELECT *", la colonne "id" de la catégorie écraserait celle du produit
        return self::select(
            'SELECT P.*, C.libelle
             FROM produit P
             INNER JOIN categorie C ON P.idCategorie = C.id
             WHERE C.libelle = :libCateg',
            array('libCateg' => $libelleCategorie)
        );
    }

    /**
     * @param string $libelleCateg Libellé de la nouvelle catégorie
     */
    public static function ajouterCategorie($libelleCateg)
    {
        self::executer(
            'INSERT INTO categorie (libelle) VALUES (:libelle)',
            array('libelle' => $libelleCateg)
        );
    }

    /**
     * @param string $libelleCateg Nouveau libellé
     * @param int    $idCateg      Catégorie à modifier
     */
    public static function modifierCategorie($libelleCateg, $idCateg)
    {
        self::executer(
            'UPDATE categorie SET libelle = :libelle WHERE id = :idCateg',
            array('libelle' => $libelleCateg, 'idCateg' => (int) $idCateg)
        );
    }

    /**
     * @param int $idCateg Catégorie à supprimer
     * @throws PDOException si des produits utilisent cette catégorie
     */
    public static function supprimerCategorie($idCateg)
    {
        self::executer(
            'DELETE FROM categorie WHERE id = :idCateg',
            array('idCateg' => (int) $idCateg)
        );
    }
}
?>

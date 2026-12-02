<?php
/**
 * Modèle de la table "ecurie" : chaque méthode appelle une procédure stockée
 * (à comparer avec GestionCategorie, qui écrit ses requêtes SQL dans le PHP).
 * Les procédures sont dans configs/procedures_ecurie.sql.
 * La connexion et l'exécution des requêtes sont héritées de ModelePDO.
 */
class GestionEcurie extends ModelePDO
{
    /**
     * @return array Toutes les écuries : objets {id, nom, logo}
     */
    public static function getLesEcuries()
    {
        return self::select('CALL sp_ecurie_lister()');
    }

    /**
     * Produits d'une écurie
     * @param string $nomEcurie Nom de l'écurie
     * @return array Produits avec le libellé de leur catégorie et le nom de l'écurie
     */
    public static function getLesProduitsByEcurie($nomEcurie)
    {
        return self::select('CALL sp_ecurie_produits(:nomEcu)', array('nomEcu' => $nomEcurie));
    }

    /**
     * @param string $nom  Nom de la nouvelle écurie
     * @param string $logo Adresse du logo
     */
    public static function ajouterEcurie($nom, $logo)
    {
        self::executer(
            'CALL sp_ecurie_ajouter(:nom, :logo)',
            array('nom' => $nom, 'logo' => $logo)
        );
    }

    /**
     * @param string $nom      Nouveau nom
     * @param string $logo     Nouvelle adresse du logo
     * @param int    $idEcurie Écurie à modifier
     */
    public static function modifierEcurie($nom, $logo, $idEcurie)
    {
        self::executer(
            'CALL sp_ecurie_modifier(:idEcurie, :nom, :logo)',
            array('idEcurie' => (int) $idEcurie, 'nom' => $nom, 'logo' => $logo)
        );
    }

    /**
     * @param int $idEcurie Écurie à supprimer
     * @throws PDOException si des produits ou des pilotes sont rattachés à cette écurie
     */
    public static function supprimerEcurie($idEcurie)
    {
        self::executer(
            'CALL sp_ecurie_supprimer(:idEcurie)',
            array('idEcurie' => (int) $idEcurie)
        );
    }
}
?>

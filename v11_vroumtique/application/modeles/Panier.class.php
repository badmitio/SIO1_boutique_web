<?php
/**
 * Panier marchand : classe statique qui range dans la session les produits choisis.
 * Le panier est un tableau associatif  [idProduit => quantité]  stocké dans $_SESSION['produits'].
 * (Classe statique, pourrait aussi être gérée avec un singleton.)
 */
class Panier
{
    /** Quantité maximale d'un même produit (évite les saisies absurdes) */
    const QTE_MAX = 99;

    #region INITS DE PANIER

    /**
     * Crée le panier vide s'il n'existe pas encore dans la session
     */
    public static function initialiser()
    {
        if (!isset($_SESSION['produits']) || !is_array($_SESSION['produits'])) {
            $_SESSION['produits'] = array();
        }
    }

    /**
     * Retire tous les produits du panier
     */
    public static function vider()
    {
        $_SESSION['produits'] = array();
    }

    /**
     * Supprime complètement le panier de la session
     */
    public static function detruire()
    {
        unset($_SESSION['produits']);
    }

    #endregion

    #region AJOUTS / MODIFS / SUPPRESSION

    /**
     * Ajoute des exemplaires d'un produit (s'il est déjà dans le panier, la quantité augmente)
     *
     * @param int $idProduit Produit à ajouter
     * @param int $qte       Nombre d'exemplaires
     */
    public static function ajouterProduit($idProduit, $qte)
    {
        self::initialiser();
        if (self::contains($idProduit))
            $_SESSION['produits'][$idProduit] = min(self::QTE_MAX, $_SESSION['produits'][$idProduit] + $qte);
        else
            $_SESSION['produits'][$idProduit] = min(self::QTE_MAX, $qte);
    }

    /**
     * Remplace la quantité d'un produit déjà présent (une quantité <= 0 retire le produit)
     *
     * @param int $idProduit Produit concerné
     * @param int $qte       Nouvelle quantité
     */
    public static function modifierQteProduit($idProduit, $qte)
    {
        if (!self::contains($idProduit))
            return;
        if ($qte <= 0)
            self::retirerProduit($idProduit);
        else
            $_SESSION['produits'][$idProduit] = min(self::QTE_MAX, $qte);
    }

    /**
     * Retire un produit du panier
     *
     * @param int $idProduit Produit à retirer
     */
    public static function retirerProduit($idProduit)
    {
        if (self::contains($idProduit))
            unset($_SESSION['produits'][$idProduit]);
    }

    #endregion

    #region FONCTIONS GET

    /**
     * Contenu du panier
     *
     * @return array Tableau [idProduit => quantité]
     */
    public static function getProduits()
    {
        self::initialiser();
        return $_SESSION['produits'];
    }

    /**
     * Nombre total d'articles (somme des quantités)
     *
     * @return int
     */
    public static function getNbProduits()
    {
        return array_sum(self::getProduits());
    }

    /**
     * Quantité d'un produit dans le panier
     *
     * @param int $idProduit Produit recherché
     * @return int La quantité, 0 si le produit n'est pas dans le panier
     */
    public static function getQteByProduit($idProduit)
    {
        return self::contains($idProduit) ? $_SESSION['produits'][$idProduit] : 0;
    }

    #endregion

    #region FONCTIONS BOOLEENNES

    /**
     * Le panier est-il vide ?
     *
     * @return bool
     */
    public static function isVide()
    {
        return self::getNbProduits() == 0;
    }

    /**
     * Le produit est-il dans le panier ?
     *
     * @param int $idProduit Produit recherché
     * @return bool
     */
    public static function contains($idProduit)
    {
        return array_key_exists($idProduit, self::getProduits());
    }

    #endregion
}
?>

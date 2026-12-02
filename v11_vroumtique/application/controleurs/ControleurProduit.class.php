<?php
/**
 * Produits : accueil, produits d'une catégorie et fiche d'un produit
 */
class ControleurProduit extends ControleurBase
{
    /**
     * Page d'accueil : tous les produits
     */
    public function afficherAccueil()
    {
        VariablesGlobales::$lesProduits = GestionBoutique::getLesProduits();
        require Chemins::VUES . 'v_accueil.inc.php';
    }

    /**
     * Produits d'une catégorie
     */
    public function afficher()
    {
        $libelleCategorie = $this->lireChampGet('categorie');
        VariablesGlobales::$libelleCategorie = $libelleCategorie;
        VariablesGlobales::$lesProduits = GestionCategorie::getLesProduitsByCategorie($libelleCategorie);
        require Chemins::VUES . 'v_produits.inc.php';
    }

    /**
     * Fiche d'un produit : grande image avec zoom, informations et ajout au panier
     */
    public function afficherDetail()
    {
        $produit = GestionBoutique::getDetailsProduit((int) $this->lireChampGet('idProduit'));
        if (!$produit)
            $this->rediriger('index.php');

        VariablesGlobales::$leProduit = $produit;
        require Chemins::VUES . 'v_detail_produit.inc.php';
    }
}
?>

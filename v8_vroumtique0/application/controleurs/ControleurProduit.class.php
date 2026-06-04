<?php
class ControleurProduit {
    public function __construct() {
        // si on séparait les modèles, le constructeur donnerait son chemin
        // require_once Chemins::MODELES.'gestion_boutique.class.php';
    }
    public function afficher () {
        $libelleCategorie = $_REQUEST['categorie'];
        //$nomEcurie = $_REQUEST['ecurie'];
        VariablesGlobales::$libelleCategorie = $libelleCategorie;
        //VariablesGlobales::$nomEcurie = $nomEcurie;
        VariablesGlobales::$lesProduits = GestionBoutique::getLesProduitsByCategorie($libelleCategorie);
        //VariablesGlobales::$lesProduits = GestionBoutique::getLesEcuries($nomEcurie);
        require Chemins::VUES . 'v_produits.inc.php';
    }  
}
?>
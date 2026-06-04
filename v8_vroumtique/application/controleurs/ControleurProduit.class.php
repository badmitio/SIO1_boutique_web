<?php
class ControleurProduit {
    public function __construct() {
        // si on séparait les modèles, le constructeur donnerait son chemin
        // require_once Chemins::MODELES.'gestion_boutique.class.php';
    }
    public function afficher () {
        $libelleCategorie = $_REQUEST['Categorie'];
        //$nomEcurie = $_REQUEST['Ecurie'];
        VariablesGlobales::$libelleCategorie = $libelleCategorie;
        //VariablesGlobales::$nomEcurie = $nomEcurie;
        VariablesGlobales::$lesProduits = GestionBoutique::getLesProduitsByCategorie($libelleCategorie);
        //VariablesGlobales::$lesProduits = GestionBoutique::getLesEcuries($nomEcurie);
        require Chemins::VUES . 'v_produits.inc.php';
    }  
}
?>
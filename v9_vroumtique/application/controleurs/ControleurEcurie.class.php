<?php
class ControleurEcurie {
    public function __construct() {}

    public function afficher() {
        $nomEcurie = $_REQUEST['ecurie'];
        VariablesGlobales::$nomEcurie = $nomEcurie;
        VariablesGlobales::$lesProduits = GestionBoutique::getLesProduitsByEcurie($nomEcurie);
        require Chemins::VUES . 'v_produits_ecurie.inc.php';
    }
}
?>

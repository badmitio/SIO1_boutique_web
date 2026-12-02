<?php
/**
 * Écuries : menu de la barre latérale et produits d'une écurie
 */
class ControleurEcurie extends ControleurBase
{
    /**
     * Affiche le menu des écuries
     */
    public function afficherMenu()
    {
        VariablesGlobales::$lesEcuries = GestionEcurie::getLesEcuries();
        require Chemins::VUES_PERMANENTES . 'v_menu_ecuries.inc.php';
    }

    /**
     * Produits de l'écurie demandée
     */
    public function afficher()
    {
        $nomEcurie = $this->lireChampGet('ecurie');
        VariablesGlobales::$nomEcurie = $nomEcurie;
        VariablesGlobales::$lesProduits = GestionEcurie::getLesProduitsByEcurie($nomEcurie);
        require Chemins::VUES . 'v_produits_ecurie.inc.php';
    }
}
?>

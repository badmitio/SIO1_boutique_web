<?php
/**
 * Menu des catégories (barre latérale)
 */
class ControleurCategories extends ControleurBase
{
    /**
     * Affiche le menu des catégories
     */
    public function afficher()
    {
        VariablesGlobales::$lesCategories = GestionCategorie::getLesCategories();
        require Chemins::VUES_PERMANENTES . 'v_menu_categories.inc.php';
    }
}
?>

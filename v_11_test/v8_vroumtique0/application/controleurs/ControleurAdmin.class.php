<?php
/**
 * Partie admin : uniquement les actions d'AFFICHAGE.
 * Les traitements (connexion, ajout, modification, suppression, déconnexion) sont dans
 * GestionBoutique::traiterAdmin...() - voir l'aiguillage dans index.php.
 */
class ControleurAdmin
{
    public function afficherIndexAdmin()
    {
        if (GestionBoutique::isAdminConnecte())
            require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
        else
            require Chemins::VUES_ADMIN . 'v_connexion.inc.php';
    }

    public function afficherAccesInterdit()
    {
        require Chemins::VUES_ADMIN . 'v_acess_interdit.inc.php';
    }

    public function afficherGestionCategories()
    {
        GestionBoutique::exigerAdminConnecte();
        VariablesGlobales::$lesCategories = GestionBoutique::getLesCategories();
        VariablesGlobales::$erreurAdmin = GestionBoutique::lireErreurAdmin();
        require Chemins::VUES_ADMIN . 'v_gestion_categories.inc.php';
    }

    public function afficherGestionEcuries()
    {
        GestionBoutique::exigerAdminConnecte();
        VariablesGlobales::$lesEcuries = GestionBoutique::getLesEcuries();
        VariablesGlobales::$erreurAdmin = GestionBoutique::lireErreurAdmin();
        require Chemins::VUES_ADMIN . 'v_gestion_ecuries.inc.php';
    }

    public function afficherGestionProduits()
    {
        GestionBoutique::exigerAdminConnecte();
        VariablesGlobales::$lesProduits = GestionBoutique::getLesProduits();
        VariablesGlobales::$erreurAdmin = GestionBoutique::lireErreurAdmin();
        require Chemins::VUES_ADMIN . 'v_gestion_produits.inc.php';
    }
}
?>

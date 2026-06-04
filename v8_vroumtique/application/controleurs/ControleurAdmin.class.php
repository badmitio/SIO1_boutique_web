<?php
class ControleurAdmin
{
    public function __construct()
    {
        // si on séparait les modèles, le constructeur donnerait son chemin
        // require_once Chemins::MODELES.'gestion_categories.class.php';
    }

    public function afficherIndexAdmin()
    {
        if (isset($_SESSION['login_admin']))
            require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
        else
            require Chemins::VUES_ADMIN . 'v_connexion.inc.php';
    }
   
    public function verifierConnexion()
    {
        if (GestionBoutique::isAdminOK($_POST['login'], $_POST['passe'])) {
            $_SESSION['login_admin'] = $_POST['login'];
            if (isset($_POST['connexion_auto']))
                setcookie('login_admin', $_POST['login'], time() + 7*24*3600, '', '', false, true);
            require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
        } else {
            require Chemins::VUES_ADMIN . 'v_acess_interdit.inc.php';
        }
    }

    public function seDeconnecter()
    {
        $_SESSION = array();
        session_destroy();
        setcookie('login_admin',  '');
        header("Location:index.php");
    }
    #region Gestion des catégories

    public function afficherGestionCategories()
    {
       $this->verifierAdmin();
        VariablesGlobales::$lesCategories = GestionBoutique::getLesCategories();
        require Chemins::VUES_ADMIN . 'v_gestion_categories.inc.php';
    }

    public function ajouterCategorie()
    {
        $this->verifierAdmin();
        GestionBoutique::ajouterCategorie($_POST['libelleCateg']);
        header("Location:index.php?controleur=Admin&action=afficherGestionCategories");
    }

    public function modifierCategorie()
    {
        $this->verifierAdmin();
        GestionBoutique::modifierCategorie($_POST['libelleCateg'], $_POST['idCateg']);
        header("Location:index.php?controleur=Admin&action=afficherGestionCategories");
    }

    public function supprimerCategorie()
    {
        $this->verifierAdmin();
        GestionBoutique::supprimerCategorie($_GET['idCateg']);
        header("Location:index.php?controleur=Admin&action=afficherGestionCategories");
    }
    #endregion
   
   #region Gestion des écuries

    public function afficherGestionEcuries()
    {
        $this->verifierAdmin();
        VariablesGlobales::$lesEcuries = GestionBoutique::getLesEcuries();
        require Chemins::VUES_ADMIN . 'v_gestion_ecuries.inc.php';
    }

    public function ajouterEcurie()
    {
        $this->verifierAdmin();
        GestionBoutique::ajouterEcurie($_POST['nomEcurie'], $_POST['logoEcurie']);
        header("Location:index.php?controleur=Admin&action=afficherGestionEcuries");
    }

    public function modifierEcurie()
    {
        $this->verifierAdmin();
        GestionBoutique::modifierEcurie($_POST['nomEcurie'], $_POST['logoEcurie'], $_POST['idEcurie']);
        header("Location:index.php?controleur=Admin&action=afficherGestionEcuries");
    }

    public function supprimerEcurie()
    {
        $this->verifierAdmin();
        GestionBoutique::supprimerEcurie($_GET['idEcurie']);
        header("Location:index.php?controleur=Admin&action=afficherGestionEcuries");
    }

    #endregion

   #region Gestion des produits
    public function ajouterProduit()
    {
        $this->verifierAdmin();
        GestionBoutique::ajouterProduit($_POST['nomProduit'], $_POST['descProduit'], $_POST['prixProduit'], $_POST['imageProduit'], $_POST['idCateg']);
        header("Location:index.php?controleur=Admin&action=afficherGestionProduits");
    }

    public function afficherGestionProduits()
    {
        $this->verifierAdmin();
        VariablesGlobales::$lesProduits = GestionBoutique::getLesProduits();
        require Chemins::VUES_ADMIN . 'v_gestion_produits.inc.php';
    }

    public function modifierProduit()
    {
        $this->verifierAdmin();
        GestionBoutique::modifierProduit($_POST['nomProduit'], $_POST['descProduit'], $_POST['prixProduit'], $_POST['imageProduit'], $_POST['idCateg'], $_POST['idProduit']);
        header("Location:index.php?controleur=Admin&action=afficherGestionProduits");
    }

    public function supprimerProduit()
    {
        $this->verifierAdmin();
        GestionBoutique::supprimerProduit($_GET['idProduit']);
        header("Location:index.php?controleur=Admin&action=afficherGestionProduits");
    }
    #endregion

    function verifierAdmin() {
    if (!isset($_SESSION['login_admin'])) {
        require Chemins::VUES_ADMIN . 'v_connexion.inc.php';
        exit;
    }
}

}

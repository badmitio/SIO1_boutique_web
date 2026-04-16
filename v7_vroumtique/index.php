<?php
session_start(); // Démarrage de la session AVANT tout HTML

ob_start(); // Pour éviter erreur COOKIES

require_once 'configs/chemins.class.php';
require_once Chemins::CONFIGS . 'mysql_config.class.php';
require_once Chemins::MODELES . 'gestion_boutique.class.php';
require_once Chemins::CONFIGS . 'variables_globales.class.php';
require Chemins::VUES_PERMANENTES . 'v_entete.inc.php';
require_once Chemins::VUES_PERMANENTES . 'V_viewer3d.inc.php';
require_once Chemins::VUES_PERMANENTES . 'v_viewed3d_helmet.inc.php';
require_once Chemins::CONTROLEURS . 'ControleurCategories.class.php';
$controleurCategories = new ControleurCategories();
$controleurCategories->afficher();


VariablesGlobales::$lesProduits = GestionBoutique::getLesProduits();
if (!isset($_REQUEST['controleur'])) {
    require_once(Chemins::VUES . "v_accueil.inc.php");
} else {

    $classeControleur = 'Controleur' . $_REQUEST['controleur']; //ex : ControleurProduits
    $fichierControleur = $classeControleur . ".class.php"; //ex : ControleurProduits.class.php
    require_once(Chemins::CONTROLEURS . $fichierControleur);

    $action = $_REQUEST['action']; //exemple : afficher

    $objetControleur = new $classeControleur(); //ex : $objetControleur = new ControleurProduits();
    $objetControleur->$action(); //ex : $objetControleur->afficher();
    //version avec classe statique
    // $classeStatiqueControleur = 'Controleur' . $_REQUEST['controleur'];
    // $classeStatiqueControleur::$action();
}

// Affectation du cas d'utilisation
//$cas = (!isset($_REQUEST['cas']) ? 'afficherAccueil' : $_REQUEST['cas']);

// Si un cookie "login_admin" existe, on restaure la session automatiquement
// if (isset($_COOKIE['login_admin'])) {
//     $_SESSION['login_admin'] = $_COOKIE['login_admin'];
// }

// Aiguillage sur la catégorie si besoin
// if (isset($_REQUEST['categorie'])) {
//     $categorie = $_REQUEST['categorie'];
// }

// // ---------------------------------------------------------------
// // HELPER : vérifie que l'admin est connecté, sinon redirige
// // ---------------------------------------------------------------
// function verifierAdmin() {
//     if (!isset($_SESSION['login_admin'])) {
//         require Chemins::VUES_ADMIN . 'v_connexion.inc.php';
//         exit;
//     }
// }

// switch ($cas) {

//     // ---------------------------------------------------------------
//     // CAS PUBLICS
//     // ---------------------------------------------------------------
//     case 'afficherAccueil': {
//         require Chemins::VUES . 'v_accueil.inc.php';
//         break;
//     }
//     case 'afficherProduits': {
//         require_once Chemins::CONTROLEURS . 'controleur_produit.class.php';
//         $controleurProduits = new ControleurProduit();
//         $controleurProduits->afficher($categorie);
//         break;
//     }

//     // ---------------------------------------------------------------
//     // CAS AUTHENTIFICATION
//     // ---------------------------------------------------------------
//     case 'verifierConnexion': {
//         if (GestionBoutique::isAdminOK($_POST['login'], $_POST['passe'])) {
//             $_SESSION['login_admin'] = $_POST['login'];
//             if (isset($_POST['connexion_auto']))
//                 setcookie('login_admin', $_POST['login'], time() + 7*24*3600, '', '', false, true);
//             require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
//         } else {
//             require Chemins::VUES_ADMIN . 'v_acess_interdit.inc.php';
//         }
//         break;
//     }
//     case 'afficherIndexAdmin': {
//         if (isset($_SESSION['login_admin']))
//             require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
//         else
//             require Chemins::VUES_ADMIN . 'v_connexion.inc.php';
//         break;
//     }
//     case 'seDeconnecter': {
//         $_SESSION = array();
//         session_destroy();
//         setcookie('login_admin', '');
//         header("Location:index.php");
//         break;
//     }

//     // ---------------------------------------------------------------
//     // CAS GESTION DES CATEGORIES (admin uniquement)
//     // ---------------------------------------------------------------
//     case 'afficherGestionCategories': {
//         verifierAdmin();
//         VariablesGlobales::$lesCategories = GestionBoutique::getLesCategories();
//         require Chemins::VUES_ADMIN . 'v_gestion_categories.inc.php';
//         break;
//     }
//     case 'ajouterCategorie': {
//         verifierAdmin();
//         GestionBoutique::ajouterCategorie($_POST['libelleCateg']);
//         header("Location:index.php?cas=afficherGestionCategories");
//         break;
//     }
//     case 'modifierCategorie': {
//         verifierAdmin();
//         GestionBoutique::modifierCategorie($_POST['libelleCateg'], $_POST['idCateg']);
//         header("Location:index.php?cas=afficherGestionCategories");
//         break;
//     }
//     case 'supprimerCategorie': {
//         verifierAdmin();
//         GestionBoutique::supprimerCategorie($_GET['idCateg']);
//         header("Location:index.php?cas=afficherGestionCategories");
//         break;
//     }

//     // ---------------------------------------------------------------
//     // CAS GESTION DES PRODUITS (admin uniquement)
//     // ---------------------------------------------------------------
//     case 'afficherGestionProduits': {
//         verifierAdmin();
//         VariablesGlobales::$lesCategories = GestionBoutique::getLesCategories();
//         VariablesGlobales::$lesProduits    = GestionBoutique::getLesProduits();
//         require Chemins::VUES_ADMIN . 'v_gestion_produits.inc.php';
//         break;
//     }
//     case 'ajouterProduit': {
//         verifierAdmin();
//         GestionBoutique::ajouterProduit(
//             $_POST['nomProduit'],
//             $_POST['descProduit'],
//             $_POST['prixProduit'],
//             $_POST['imageProduit'],
//             $_POST['idCateg']
//         );
//         header("Location:index.php?cas=afficherGestionProduits");
//         break;
//     }
//     case 'modifierProduit': {
//         verifierAdmin();
//         GestionBoutique::modifierProduit(
//             $_POST['nomProduit'],
//             $_POST['descProduit'],
//             $_POST['prixProduit'],
//             $_POST['imageProduit'],
//             $_POST['idCateg'],
//             $_POST['idProduit']
//         );
//         header("Location:index.php?cas=afficherGestionProduits");
//         break;
//     }
//     case 'supprimerProduit': {
//         verifierAdmin();
//         GestionBoutique::supprimerProduit($_GET['idProduit']);
//         header("Location:index.php?cas=afficherGestionProduits");
//         break;
//     }

//     // ---------------------------------------------------------------
//     // PAGE 404
//     // ---------------------------------------------------------------
//     default: {
//         require Chemins::VUES . 'v_erreur404.inc.php';
//         break;
//     }
// }

// Résumé du panier et pied de page
require Chemins::VUES_PERMANENTES . 'v_resume_panier.inc.php';
require Chemins::VUES_PERMANENTES . 'v_pied.inc.php';

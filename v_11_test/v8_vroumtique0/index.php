<?php
session_start();
ob_start();

require_once 'configs/chemins.class.php';
require_once Chemins::CONFIGS . 'mysql_config.class.php';
require_once Chemins::MODELES . 'gestion_boutique.class.php';
require_once Chemins::CONFIGS . 'variables_globales.class.php';

// Si l'admin n'a plus de session mais possède un cookie de connexion automatique valide
GestionBoutique::restaurerSessionAdminParCookie();

// ── Requêtes AJAX : réponse JSON uniquement, sans l'habillage de la page ─────
// Liste blanche : seuls ces traitements peuvent être appelés en AJAX
// ex : index.php?controleur=Client&action=verifierPseudo&ajax=1
$traitementsAjax = array('traiterClientVerifierPseudo');
if (isset($_GET['ajax'], $_GET['controleur'], $_GET['action'])
    && preg_match('/^\w+$/', $_GET['controleur'] . $_GET['action'])) {
    $traitementAjax = 'traiter' . $_GET['controleur'] . ucfirst($_GET['action']);
    if (in_array($traitementAjax, $traitementsAjax, true)) {
        ob_clean(); // on jette toute sortie parasite avant de répondre en JSON
        GestionBoutique::$traitementAjax();
        exit;
    }
}

// ── Entête HTML ─────────────────────────────────
// Ouvre : <body> <header> <div#page-wrapper> <div#sidebar-gauche>
require Chemins::VUES_PERMANENTES . 'v_entete.inc.php';

// ── Viewers 3D fixes gauche/droite ──────────────
require_once Chemins::VUES_PERMANENTES . 'v_viewer3d.inc.php';
require_once Chemins::VUES_PERMANENTES . 'v_viewed3d_helmet.inc.php';

// ── Menu catégories dans #sidebar-gauche ────────
require_once Chemins::CONTROLEURS . 'ControleurCategories.class.php';
$controleurCategories = new ControleurCategories();
$controleurCategories->afficher();

// ── Menu écuries dans #sidebar-gauche ───────────
require_once Chemins::CONTROLEURS . 'ControleurEcurie.class.php';
VariablesGlobales::$lesEcuries = GestionBoutique::getLesEcuriesAvecNbProduits();
require Chemins::VUES_PERMANENTES . 'v_menu_ecuries.inc.php';

// ── Fermeture sidebar + ouverture contenu ───────
echo '</div><!-- fin #sidebar-gauche -->';
echo '<div id="contenu-principal">';

// ── Aiguillage ──────────────────────────────────
VariablesGlobales::$lesProduits = GestionBoutique::getLesProduits();

$controleur = isset($_REQUEST['controleur']) ? $_REQUEST['controleur'] : '';
$action     = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$nomsValides = preg_match('/^\w+$/', $controleur . $action);

if (!$nomsValides) {
    require_once Chemins::VUES . 'v_accueil.inc.php';
} elseif (strpos($action, 'afficher') === 0) {
    // Action d'affichage : méthode du contrôleur (ControleurXxx::afficherYyy)
    $classeControleur = 'Controleur' . $controleur;
    $fichierControleur = Chemins::CONTROLEURS . $classeControleur . '.class.php';
    if (file_exists($fichierControleur)) {
        require_once $fichierControleur;
        $objetControleur = new $classeControleur();
        if (method_exists($objetControleur, $action))
            $objetControleur->$action();
        else
            require_once Chemins::VUES . 'v_accueil.inc.php';
    } else {
        require_once Chemins::VUES . 'v_accueil.inc.php';
    }
} else {
    // Autre action (ajouter, modifier, supprimer, connexion...) : traitement dans GestionBoutique,
    // méthode traiterXxxYyy() qui redirige ensuite vers une action d'affichage
    $traitement = 'traiter' . $controleur . ucfirst($action);
    if (method_exists('GestionBoutique', $traitement))
        GestionBoutique::$traitement();
    else
        require_once Chemins::VUES . 'v_accueil.inc.php'; // action inconnue (ex : panier pas encore créé)
}

// ── Fermeture contenu + page-wrapper ────────────
echo '</div><!-- fin #contenu-principal -->';
echo '</div><!-- fin #page-wrapper -->';

// ── Résumé panier + pied de page ────────────────
require Chemins::VUES_PERMANENTES . 'v_resume_panier.inc.php';
require Chemins::VUES_PERMANENTES . 'v_pied.inc.php';
?>

<?php
session_start();
ob_start();

require_once 'configs/chemins.class.php';
require_once Chemins::CONFIGS . 'mysql_config.class.php';
require_once Chemins::MODELES . 'gestion_boutique.class.php';
require_once Chemins::CONFIGS . 'variables_globales.class.php';

// ── Entête HTML ─────────────────────────────────
// Ouvre : <body> <header> <div#page-wrapper> <div#sidebar-gauche>
require Chemins::VUES_PERMANENTES . 'v_entete.inc.php';

// ── Viewers 3D fixes gauche/droite ──────────────
require_once Chemins::VUES_PERMANENTES . 'V_viewer3d.inc.php';
require_once Chemins::VUES_PERMANENTES . 'v_viewed3d_helmet.inc.php';

// ── Menu catégories dans #sidebar-gauche ────────
require_once Chemins::CONTROLEURS . 'ControleurCategories.class.php';
$controleurCategories = new ControleurCategories();
$controleurCategories->afficher();

// ── Menu écuries dans #sidebar-gauche ───────────
require_once Chemins::CONTROLEURS . 'ControleurEcurie.class.php';
VariablesGlobales::$lesEcuries = GestionBoutique::getLesEcuries();
require Chemins::VUES_PERMANENTES . 'v_menu_ecuries.inc.php';

// ── Fermeture sidebar + ouverture contenu ───────
echo '</div><!-- fin #sidebar-gauche -->';
echo '<div id="contenu-principal">';

// ── Aiguillage ──────────────────────────────────
VariablesGlobales::$lesProduits = GestionBoutique::getLesProduits();

if (!isset($_REQUEST['controleur'])) {
    require_once Chemins::VUES . 'v_accueil.inc.php';
} else {
    $classeControleur  = 'Controleur' . $_REQUEST['controleur'];
    $fichierControleur = $classeControleur . '.class.php';
    require_once Chemins::CONTROLEURS . $fichierControleur;

    $action          = $_REQUEST['action'];
    $objetControleur = new $classeControleur();
    $objetControleur->$action();
}

// ── Fermeture contenu + page-wrapper ────────────
echo '</div><!-- fin #contenu-principal -->';
echo '</div><!-- fin #page-wrapper -->';

// ── Résumé panier + pied de page ────────────────
require Chemins::VUES_PERMANENTES . 'v_resume_panier.inc.php';
require Chemins::VUES_PERMANENTES . 'v_pied.inc.php';
?>

<?php
session_start();
ob_start();

require_once 'configs/chemins.class.php';
require_once Chemins::CONFIGS . 'mysql_config.class.php';
require_once Chemins::CONFIGS . 'variables_globales.class.php';
require_once Chemins::MODELES . 'Panier.class.php';
require_once Chemins::MODELES . 'ModelePDO.class.php'; // classe mère : à charger avant ses filles
require_once Chemins::MODELES . 'gestion_boutique.class.php';
require_once Chemins::MODELES . 'GestionCategorie.class.php';
require_once Chemins::MODELES . 'GestionEcurie.class.php';
require_once Chemins::CONTROLEURS . 'ControleurBase.class.php';

/**
 * Crée le contrôleur demandé (ex : "Panier" => ControleurPanier).
 * $nom ne contient que des lettres, chiffres ou _ (vérifié avant) : pas de chemin arbitraire.
 *
 * @param string $nom Nom du contrôleur, sans le préfixe "Controleur"
 * @return ControleurBase|null Le contrôleur, ou null s'il n'existe pas
 */
function creerControleur($nom)
{
    $classe  = 'Controleur' . $nom;
    $fichier = Chemins::CONTROLEURS . $classe . '.class.php';
    if (!file_exists($fichier))
        return null;
    require_once $fichier;
    $reflexion = new ReflectionClass($classe);
    return $reflexion->isInstantiable() ? new $classe() : null;
}

/**
 * Seules les méthodes publiques non statiques d'un contrôleur sont appelables depuis une URL
 *
 * @param ControleurBase|null $controleur Contrôleur créé par creerControleur()
 * @param string              $action     Nom de la méthode demandée
 * @return bool
 */
function isActionAutorisee($controleur, $action)
{
    if ($controleur === null || strpos($action, '__') === 0 || !method_exists($controleur, $action))
        return false;
    $methode = new ReflectionMethod($controleur, $action);
    return $methode->isPublic() && !$methode->isStatic();
}

// Le panier (dans la session) existe dès le début de la visite
Panier::initialiser();

// Si l'admin n'a plus de session mais possède un cookie de connexion automatique valide
GestionBoutique::restaurerSessionAdminParCookie();

// ── Lecture de l'URL : index.php?controleur=Xxx&action=yyy ──
$controleur  = isset($_REQUEST['controleur']) && is_string($_REQUEST['controleur']) ? $_REQUEST['controleur'] : '';
$action      = isset($_REQUEST['action']) && is_string($_REQUEST['action']) ? $_REQUEST['action'] : '';
$nomsValides = preg_match('/^\w+$/', $controleur) && preg_match('/^\w+$/', $action);

$objetControleur = $nomsValides ? creerControleur($controleur) : null;
if (!isActionAutorisee($objetControleur, $action)) {
    // adresse vide ou inconnue : page d'accueil
    $objetControleur = creerControleur('Produit');
    $action = 'afficherAccueil';
}

// ── Requêtes AJAX : réponse JSON uniquement, sans l'habillage de la page ─────
// Liste blanche, ex : index.php?controleur=Client&action=verifierPseudo&ajax=1
$actionsAjax = array('ControleurClient::verifierPseudo');
if (isset($_GET['ajax']) && in_array(get_class($objetControleur) . '::' . $action, $actionsAjax, true)) {
    ob_clean(); // on jette toute sortie parasite avant de répondre en JSON
    $objetControleur->$action();
    exit;
}

// ── Panier : nombre d'articles (menu) et message à afficher une seule fois ──
ControleurBase::preparerResumePanier();

// ── Entête HTML ─────────────────────────────────
// Ouvre : <body> <header> <div#page-wrapper> <div#sidebar-gauche>
require Chemins::VUES_PERMANENTES . 'v_entete.inc.php';

// ── Viewers 3D fixes gauche/droite ──────────────
require_once Chemins::VUES_PERMANENTES . 'v_viewer3d.inc.php';
require_once Chemins::VUES_PERMANENTES . 'v_viewed3d_helmet.inc.php';

// ── Menus catégories et écuries dans #sidebar-gauche ──
creerControleur('Categories')->afficher();
creerControleur('Ecurie')->afficherMenu();

// ── Fermeture sidebar + ouverture contenu ───────
echo '</div><!-- fin #sidebar-gauche -->';
echo '<div id="contenu-principal">';

// Message du panier ("Produit ajouté...") : affiché en haut du contenu, une seule fois
require Chemins::VUES_PERMANENTES . 'v_message_panier.inc.php';

// ── Aiguillage : le contrôleur fait le reste (affichage, ou action puis redirection) ──
$objetControleur->$action();

// ── Fermeture contenu + page-wrapper ────────────
echo '</div><!-- fin #contenu-principal -->';
echo '</div><!-- fin #page-wrapper -->';

// ── Résumé panier + pied de page ────────────────
require Chemins::VUES_PERMANENTES . 'v_resume_panier.inc.php';
require Chemins::VUES_PERMANENTES . 'v_pied.inc.php';
?>

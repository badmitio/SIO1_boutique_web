<?php
/**
 * FICHIER TEMPORAIRE : à envoyer sur le serveur, à ouvrir une fois, puis à SUPPRIMER.
 * 1. teste la connexion avec les réglages de configs/mysql_config.class.php ;
 * 2. cherche les fichiers manquants (sur le serveur, les majuscules comptent) ;
 * 3. charge la page d'accueil et affiche l'erreur qui l'arrête.
 * Il ne modifie rien dans la base. Le mot de passe et la trace des erreurs ne sont pas affichés.
 */
ob_start(); // rien ne part avant la fin : la page d'accueil doit pouvoir ouvrir sa session
ini_set('display_errors', '0');
error_reporting(E_ALL);
chdir(__DIR__);

$rapport = array();
$alertes = array();
$essaiPage = false;

function noter($ligne) {
    global $rapport;
    $rapport[] = $ligne;
}

/** Première ligne d'un message d'erreur, sans chemin complet du serveur ni identifiants */
function nettoyer($message) {
    $message = strtok((string) $message, "\r\n");
    $message = str_replace(__DIR__ . DIRECTORY_SEPARATOR, '', $message);
    if (class_exists('MysqlConfig', false)) {
        foreach (array(MysqlConfig::MOT_DE_PASSE, MysqlConfig::UTILISATEUR) as $secret) {
            if ($secret !== '') {
                $message = str_replace("'" . $secret . "'", "'***'", $message);
            }
        }
    }
    return $message;
}

// Appelé à la toute fin, même si le site fait exit() ou s'arrête sur une erreur fatale
register_shutdown_function(function () {
    global $rapport, $alertes, $essaiPage;
    $page = '';
    while (ob_get_level() > 0) {
        $page = ob_get_clean() . $page;
    }
    $erreur = error_get_last();
    $fatale = $erreur && in_array($erreur['type'], array(E_ERROR, E_PARSE, E_COMPILE_ERROR, E_USER_ERROR), true);

    if ($essaiPage) {
        if (strpos($page, 'momentanément indisponible') !== false) {
            noter('Résultat : le site affiche « boutique indisponible » (échec de connexion dans ModelePDO).');
        } elseif (!$fatale && strpos($page, '</footer>') !== false) {
            noter('Résultat : la page d\'accueil se charge en entier (' . strlen($page) . ' octets).');
        } else {
            noter('Résultat : la page d\'accueil est INCOMPLÈTE (' . strlen($page) . ' octets).');
        }
        foreach (array_unique($alertes) as $alerte) {
            noter('Alerte : ' . $alerte);
        }
    }
    if ($fatale) {
        noter('ERREUR FATALE : ' . nettoyer($erreur['message']) . ' (' . nettoyer($erreur['file']) . ', ligne ' . $erreur['line'] . ')');
    }

    if (!headers_sent()) {
        http_response_code(200);
        header_remove('Location');
        header('Content-Type: text/plain; charset=utf-8');
    }
    echo implode("\n", $rapport) . "\n";
});

noter('Diagnostic version 2');
noter('PHP ' . PHP_VERSION . ' - pilote pdo_mysql : ' . (extension_loaded('pdo_mysql') ? 'présent' : 'ABSENT'));

require __DIR__ . '/configs/mysql_config.class.php';
noter('Serveur écrit dans mysql_config : [' . MysqlConfig::SERVEUR . ']');
noter('Base écrite dans mysql_config : [' . MysqlConfig::BASE . ']');
noter('mysql_config modifié le : ' . date('d/m/Y H:i', filemtime(__DIR__ . '/configs/mysql_config.class.php')));

// ── 1. Connexion ────────────────────────────────────────────────
noter('');
noter('--- 1. Connexion');
$connexionOk = false;
foreach (array_unique(array(MysqlConfig::SERVEUR, '127.0.0.1')) as $serveur) {
    try {
        new PDO(
            'mysql:host=' . $serveur . ';dbname=' . MysqlConfig::BASE,
            MysqlConfig::UTILISATEUR,
            MysqlConfig::MOT_DE_PASSE,
            array(PDO::ATTR_TIMEOUT => 5, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
        );
        noter('[' . $serveur . '] : CONNEXION RÉUSSIE');
        $connexionOk = $connexionOk || $serveur === MysqlConfig::SERVEUR;
    } catch (PDOException $e) {
        noter('[' . $serveur . '] : ÉCHEC - ' . nettoyer($e->getMessage()));
    }
}

// ── 2. Fichiers ─────────────────────────────────────────────────
noter('');
noter('--- 2. Fichiers');
$attendus = array(
    'index.php' => '',
    'configs/' => 'chemins.class variables_globales.class',
    'application/modeles/' => 'ModelePDO.class gestion_boutique.class GestionCategorie.class GestionEcurie.class Panier.class',
    'application/controleurs/' => 'ControleurBase.class ControleurAdmin.class ControleurCategories.class ControleurClient.class '
        . 'ControleurContact.class ControleurEcurie.class ControleurPanier.class ControleurProduit.class',
    'application/vues/' => 'v_accueil.inc v_contact.inc v_detail_produit.inc v_erreur404.inc v_produits.inc v_produits_ecurie.inc',
    'application/vues/permanentes/' => 'v_entete.inc v_pied.inc v_menu_categories.inc v_menu_ecuries.inc v_message_panier.inc '
        . 'v_resume_panier.inc v_viewer3d.inc v_viewed3d_helmet.inc',
    'application/vues/partie_admin/' => 'v_acces_interdit.inc v_connexion.inc v_detail_commande.inc v_gestion_categories.inc '
        . 'v_gestion_commandes.inc v_gestion_ecuries.inc v_gestion_produits.inc v_index_admin.inc v_message_admin.inc',
    'application/vues/partie_client/' => 'v_compte.inc v_connexion_client.inc v_inscription.inc v_mes_commandes.inc',
    'application/vues/partie_panier/' => 'v_panier.inc v_confirmation_commande.inc',
);
$manquants = array();
foreach ($attendus as $dossier => $noms) {
    $fichiers = $noms === '' ? array($dossier) : array_map(function ($nom) use ($dossier) {
        return $dossier . $nom . '.php';
    }, explode(' ', $noms));
    foreach ($fichiers as $fichier) {
        if (!is_file(__DIR__ . '/' . $fichier)) {
            $manquants[] = $fichier;
        }
    }
}
foreach (array('styles/' => 'style styleform composants responsive', 'js/' => 'admin client zoom contact') as $dossier => $noms) {
    foreach (explode(' ', $noms) as $nom) {
        $fichier = 'public/' . $dossier . $nom . ($dossier === 'js/' ? '.js' : '.css');
        if (!is_file(__DIR__ . '/' . $fichier)) {
            $manquants[] = $fichier;
        }
    }
}
noter($manquants ? 'MANQUANTS (ou majuscules différentes) :' : 'Aucun fichier attendu ne manque.');
foreach ($manquants as $fichier) {
    noter('  - ' . $fichier);
}

// ── 3. Page d'accueil ───────────────────────────────────────────
noter('');
noter('--- 3. Page d\'accueil');
if (!$connexionOk) {
    noter('La connexion avec le serveur écrit dans mysql_config échoue : le site ne peut pas se charger.');
    exit;
}
set_error_handler(function ($niveau, $message, $fichier, $ligne) {
    global $alertes;
    $alertes[] = nettoyer($message) . ' (' . nettoyer($fichier) . ', ligne ' . $ligne . ')';
    return true;
});
$essaiPage = true;
$_GET = $_POST = $_REQUEST = array();
try {
    include __DIR__ . '/index.php';
} catch (Throwable $e) {
    noter('ERREUR : ' . get_class($e) . ' - ' . nettoyer($e->getMessage())
        . ' (' . nettoyer($e->getFile()) . ', ligne ' . $e->getLine() . ')');
}

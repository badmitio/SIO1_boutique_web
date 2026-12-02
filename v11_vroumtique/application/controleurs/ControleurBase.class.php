<?php
/**
 * Classe mère des contrôleurs : tout ce qui concerne la requête HTTP
 * (lecture des champs, redirection, messages affichés une fois, gardes d'accès).
 *
 * Sécurité : l'aiguillage (index.php) n'appelle depuis une URL que les méthodes publiques
 * NON statiques. Les outils ci-dessous sont "protected" ou "static" : ils ne sont pas appelables.
 */
abstract class ControleurBase
{
    #region Lecture de la requête et redirection

    /**
     * Lit un champ du formulaire (POST)
     *
     * @param string $nom      Nom du champ
     * @param bool   $nettoyer false pour garder les espaces (un mot de passe peut en contenir)
     * @return string La valeur, ou une chaîne vide
     */
    protected function lireChampPost($nom, $nettoyer = true)
    {
        if (!isset($_POST[$nom]) || !is_string($_POST[$nom]))
            return '';
        return $nettoyer ? trim($_POST[$nom]) : $_POST[$nom];
    }

    /**
     * Lit un paramètre de l'URL (GET)
     *
     * @param string $nom Nom du paramètre
     * @return string La valeur sans les espaces autour, ou une chaîne vide
     */
    protected function lireChampGet($nom)
    {
        return (isset($_GET[$nom]) && is_string($_GET[$nom])) ? trim($_GET[$nom]) : '';
    }

    /**
     * La page a-t-elle été appelée par l'envoi d'un formulaire ?
     *
     * @return bool
     */
    protected function isEnvoiPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Redirige le navigateur et arrête le script
     *
     * @param string $url Adresse de destination
     */
    protected function rediriger($url)
    {
        header('Location: ' . $url);
        exit;
    }

    #endregion

    #region Gardes d'accès

    /**
     * Sans session admin, on renvoie vers l'écran de connexion
     */
    protected function exigerAdminConnecte()
    {
        if (!GestionBoutique::isAdminConnecte())
            $this->rediriger('index.php?controleur=Admin&action=afficherIndexAdmin');
    }

    /**
     * Renvoie vers la connexion si aucun client n'est connecté
     */
    protected function exigerClientConnecte()
    {
        if (!GestionBoutique::isClientConnecte()) {
            $this->definirMessage('client', 'Connectez-vous pour accéder à votre compte.');
            $this->rediriger('index.php?controleur=Client&action=afficherConnexion');
        }
    }

    #endregion

    #region Messages "flash" (affichés une seule fois, après une redirection)

    /**
     * @param string $zone    'client', 'panier' ou 'admin'
     * @param string $message Texte à afficher à la prochaine page
     */
    protected function definirMessage($zone, $message)
    {
        $_SESSION['flash_' . $zone] = $message;
    }

    /**
     * Lit un message "flash" puis l'efface
     *
     * @param string $zone 'client', 'panier', 'admin' ou 'admin_erreur'
     * @return string Le message, ou une chaîne vide
     */
    protected static function lireMessage($zone)
    {
        $message = isset($_SESSION['flash_' . $zone]) ? $_SESSION['flash_' . $zone] : '';
        unset($_SESSION['flash_' . $zone]);
        return $message;
    }

    /**
     * Mémorise erreurs et valeurs saisies pour les réafficher après la redirection.
     * Les mots de passe ne sont jamais conservés.
     *
     * @param array $erreurs Tableau [champ => message]
     * @param array $valeurs Valeurs saisies
     */
    protected function enregistrerFormulaireFlash($erreurs, $valeurs)
    {
        unset($valeurs['pass1'], $valeurs['pass2']);
        $_SESSION['formulaire_flash'] = array('erreurs' => $erreurs, 'valeurs' => $valeurs);
    }

    /**
     * Erreurs et valeurs mémorisées par l'action précédente (une seule fois)
     *
     * @return array array('erreurs' => ..., 'valeurs' => ...)
     */
    protected function lireFormulaireFlash()
    {
        $formulaire = isset($_SESSION['formulaire_flash'])
            ? $_SESSION['formulaire_flash']
            : array('erreurs' => array(), 'valeurs' => array());
        unset($_SESSION['formulaire_flash']);
        return $formulaire;
    }

    #endregion

    /**
     * Prépare ce que l'habillage de toutes les pages affiche à propos du panier
     * (compteur du menu et message "Produit ajouté...").
     */
    public static function preparerResumePanier()
    {
        VariablesGlobales::$nbArticlesPanier = Panier::getNbProduits();
        VariablesGlobales::$messagePanier    = self::lireMessage('panier');
    }
}
?>

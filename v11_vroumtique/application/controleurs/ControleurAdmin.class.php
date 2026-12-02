<?php
/**
 * Partie admin : affichages (afficher...) et actions (connexion, ajout, modification, suppression).
 * Une action fait son travail avec le modèle puis redirige vers un affichage.
 * Toutes les méthodes réservées commencent par exigerAdminConnecte().
 */
class ControleurAdmin extends ControleurBase
{
    #region Connexion

    /**
     * Menu d'administration, ou formulaire de connexion si personne n'est connecté
     */
    public function afficherIndexAdmin()
    {
        if (GestionBoutique::isAdminConnecte())
            require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
        else
            require Chemins::VUES_ADMIN . 'v_connexion.inc.php';
    }

    /**
     * Page affichée après un échec de connexion
     */
    public function afficherAccesInterdit()
    {
        require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
    }

    /**
     * Connecte l'administrateur (session, et cookie si "connexion automatique" est cochée)
     */
    public function verifierConnexion()
    {
        $login = $this->lireChampPost('login');
        if (GestionBoutique::isAdminOK($login, $this->lireChampPost('passe', false))) {
            session_regenerate_id(true);
            $_SESSION['login_admin'] = $login;
            if (isset($_POST['connexion_auto']))
                GestionBoutique::poserCookieAdmin($login);
            $this->rediriger('index.php?controleur=Admin&action=afficherIndexAdmin');
        }
        $this->rediriger('index.php?controleur=Admin&action=afficherAccesInterdit');
    }

    /**
     * Ferme la session et supprime le cookie de connexion automatique
     */
    public function seDeconnecter()
    {
        $_SESSION = array();
        session_destroy();
        GestionBoutique::supprimerCookieAdmin();
        $this->rediriger('index.php');
    }

    #endregion

    #region Catégories

    /**
     * Liste et formulaires des catégories
     */
    public function afficherGestionCategories()
    {
        $this->exigerAdminConnecte();
        $this->preparerMessages();
        VariablesGlobales::$lesCategories = GestionCategorie::getLesCategories();
        require Chemins::VUES_ADMIN . 'v_gestion_categories.inc.php';
    }

    /**
     * Ajoute la catégorie saisie
     */
    public function ajouterCategorie()
    {
        $this->exigerAdminConnecte();
        GestionCategorie::ajouterCategorie($this->lireChampPost('libelleCateg'));
        $this->rediriger('index.php?controleur=Admin&action=afficherGestionCategories');
    }

    /**
     * Renomme une catégorie
     */
    public function modifierCategorie()
    {
        $this->exigerAdminConnecte();
        GestionCategorie::modifierCategorie($this->lireChampPost('libelleCateg'), $this->lireChampPost('idCateg'));
        $this->rediriger('index.php?controleur=Admin&action=afficherGestionCategories');
    }

    /**
     * Supprime une catégorie, sauf si des produits l'utilisent
     */
    public function supprimerCategorie()
    {
        $this->exigerAdminConnecte();
        try {
            GestionCategorie::supprimerCategorie($this->lireChampGet('idCateg'));
        } catch (PDOException $e) {
            $this->refuserSuppression($e, 'Impossible de supprimer cette catégorie : des produits l\'utilisent.');
        }
        $this->rediriger('index.php?controleur=Admin&action=afficherGestionCategories');
    }

    #endregion

    #region Écuries

    /**
     * Liste et formulaires des écuries
     */
    public function afficherGestionEcuries()
    {
        $this->exigerAdminConnecte();
        $this->preparerMessages();
        VariablesGlobales::$lesEcuries = GestionEcurie::getLesEcuries();
        require Chemins::VUES_ADMIN . 'v_gestion_ecuries.inc.php';
    }

    /**
     * Ajoute l'écurie saisie
     */
    public function ajouterEcurie()
    {
        $this->exigerAdminConnecte();
        GestionEcurie::ajouterEcurie($this->lireChampPost('nomEcurie'), $this->lireChampPost('logoEcurie'));
        $this->rediriger('index.php?controleur=Admin&action=afficherGestionEcuries');
    }

    /**
     * Modifie le nom et le logo d'une écurie
     */
    public function modifierEcurie()
    {
        $this->exigerAdminConnecte();
        GestionEcurie::modifierEcurie(
            $this->lireChampPost('nomEcurie'), $this->lireChampPost('logoEcurie'), $this->lireChampPost('idEcurie')
        );
        $this->rediriger('index.php?controleur=Admin&action=afficherGestionEcuries');
    }

    /**
     * Supprime une écurie, sauf si des produits ou des pilotes y sont rattachés
     */
    public function supprimerEcurie()
    {
        $this->exigerAdminConnecte();
        try {
            GestionEcurie::supprimerEcurie($this->lireChampGet('idEcurie'));
        } catch (PDOException $e) {
            $this->refuserSuppression($e, 'Impossible de supprimer cette écurie : des produits ou des pilotes y sont rattachés.');
        }
        $this->rediriger('index.php?controleur=Admin&action=afficherGestionEcuries');
    }

    #endregion

    #region Produits

    /**
     * Liste et formulaires des produits
     */
    public function afficherGestionProduits()
    {
        $this->exigerAdminConnecte();
        $this->preparerMessages();
        VariablesGlobales::$lesProduits   = GestionBoutique::getLesProduits();
        VariablesGlobales::$lesCategories = GestionCategorie::getLesCategories();
        require Chemins::VUES_ADMIN . 'v_gestion_produits.inc.php';
    }

    /**
     * Ajoute le produit saisi
     */
    public function ajouterProduit()
    {
        $this->exigerAdminConnecte();
        GestionBoutique::ajouterProduit(
            $this->lireChampPost('nomProduit'), $this->lireChampPost('descProduit'), $this->lireChampPost('prixProduit'),
            $this->lireChampPost('imageProduit'), $this->lireChampPost('idCateg')
        );
        $this->rediriger('index.php?controleur=Admin&action=afficherGestionProduits');
    }

    /**
     * Enregistre les modifications d'un produit
     */
    public function modifierProduit()
    {
        $this->exigerAdminConnecte();
        GestionBoutique::modifierProduit(
            $this->lireChampPost('nomProduit'), $this->lireChampPost('descProduit'), $this->lireChampPost('prixProduit'),
            $this->lireChampPost('imageProduit'), $this->lireChampPost('idCateg'), $this->lireChampPost('idProduit')
        );
        $this->rediriger('index.php?controleur=Admin&action=afficherGestionProduits');
    }

    /**
     * Supprime un produit, sauf s'il figure dans une commande
     */
    public function supprimerProduit()
    {
        $this->exigerAdminConnecte();
        try {
            GestionBoutique::supprimerProduit($this->lireChampGet('idProduit'));
        } catch (PDOException $e) {
            $this->refuserSuppression($e, 'Impossible de supprimer ce produit : il figure dans une commande.');
        }
        $this->rediriger('index.php?controleur=Admin&action=afficherGestionProduits');
    }

    #endregion

    #region Commandes

    /**
     * Liste de toutes les commandes
     */
    public function afficherGestionCommandes()
    {
        $this->exigerAdminConnecte();
        $this->preparerMessages();
        VariablesGlobales::$lesCommandes = GestionBoutique::getLesCommandes();
        require Chemins::VUES_ADMIN . 'v_gestion_commandes.inc.php';
    }

    /**
     * Détail d'une commande : client, lignes modifiables, total
     */
    public function afficherDetailCommande()
    {
        $this->exigerAdminConnecte();
        $commande = $this->lireCommandeDemandee((int) $this->lireChampGet('idCommande'));

        $this->preparerMessages();
        VariablesGlobales::$laCommande   = $commande;
        VariablesGlobales::$leClient     = GestionBoutique::getClientById((int) $commande->idClient);
        VariablesGlobales::$lignesPanier = GestionBoutique::getLignesCommande($commande->id);
        VariablesGlobales::$totalPanier  = GestionBoutique::getTotalPanier(VariablesGlobales::$lignesPanier);
        require Chemins::VUES_ADMIN . 'v_detail_commande.inc.php';
    }

    /**
     * Change la quantité d'un produit dans une commande
     */
    public function modifierLigneCommande()
    {
        $this->exigerAdminConnecte();
        if (!$this->isEnvoiPost())
            $this->rediriger('index.php?controleur=Admin&action=afficherGestionCommandes');

        $commande  = $this->lireCommandeDemandee((int) $this->lireChampPost('idCommande'));
        $idProduit = (int) $this->lireChampPost('idProduit');
        $qte       = filter_var($this->lireChampPost('qte'), FILTER_VALIDATE_INT,
            array('options' => array('min_range' => 1, 'max_range' => Panier::QTE_MAX)));

        if ($qte === false) {
            $this->definirMessage('admin_erreur', 'Quantité non valide : un nombre entier de 1 à ' . Panier::QTE_MAX . '.');
        } else {
            GestionBoutique::modifierQteLigneCommande($commande->id, $idProduit, $qte);
            $this->definirMessage('admin', 'Quantité mise à jour.');
        }
        $this->rediriger('index.php?controleur=Admin&action=afficherDetailCommande&idCommande=' . $commande->id);
    }

    /**
     * Retire un produit d'une commande. Une commande sans produit n'a pas de sens :
     * retirer la dernière ligne supprime la commande.
     */
    public function supprimerLigneCommande()
    {
        $this->exigerAdminConnecte();
        $commande = $this->lireCommandeDemandee((int) $this->lireChampGet('idCommande'));
        GestionBoutique::supprimerLigneCommande($commande->id, (int) $this->lireChampGet('idProduit'));

        if (count(GestionBoutique::getLignesCommande($commande->id)) == 0) {
            GestionBoutique::supprimerCommande($commande->id);
            $this->definirMessage('admin', 'Dernier produit retiré : la commande n° ' . $commande->id . ' a été supprimée.');
            $this->rediriger('index.php?controleur=Admin&action=afficherGestionCommandes');
        }
        $this->definirMessage('admin', 'Produit retiré de la commande.');
        $this->rediriger('index.php?controleur=Admin&action=afficherDetailCommande&idCommande=' . $commande->id);
    }

    /**
     * Supprime une commande entière
     */
    public function supprimerCommande()
    {
        $this->exigerAdminConnecte();
        $commande = $this->lireCommandeDemandee((int) $this->lireChampGet('idCommande'));
        GestionBoutique::supprimerCommande($commande->id);
        $this->definirMessage('admin', 'La commande n° ' . $commande->id . ' a été supprimée.');
        $this->rediriger('index.php?controleur=Admin&action=afficherGestionCommandes');
    }

    #endregion

    #region Outils internes (non appelables depuis une URL)

    /**
     * La commande demandée ; si elle n'existe pas, on revient à la liste
     *
     * @param int $idCommande Commande demandée
     * @return object
     */
    private function lireCommandeDemandee($idCommande)
    {
        $commande = GestionBoutique::getCommandeById($idCommande);
        if (!$commande) {
            $this->definirMessage('admin_erreur', "Cette commande n'existe pas.");
            $this->rediriger('index.php?controleur=Admin&action=afficherGestionCommandes');
        }
        return $commande;
    }

    /**
     * Une clé étrangère empêche la suppression (erreur 1451) : on l'explique à l'administrateur
     *
     * @param PDOException $exception Exception attrapée
     * @param string       $message   Explication à afficher
     * @throws PDOException pour toute autre erreur
     */
    private function refuserSuppression($exception, $message)
    {
        if (!isset($exception->errorInfo[1]) || $exception->errorInfo[1] != 1451)
            throw $exception;
        $this->definirMessage('admin_erreur', $message);
    }

    /**
     * Prépare les messages à afficher une seule fois sur les pages de gestion
     */
    private function preparerMessages()
    {
        VariablesGlobales::$messageAdmin = self::lireMessage('admin');
        VariablesGlobales::$erreurAdmin  = self::lireMessage('admin_erreur');
    }

    #endregion
}
?>

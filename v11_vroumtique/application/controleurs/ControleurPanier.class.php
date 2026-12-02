<?php
/**
 * Panier et commande : affichages (panier, confirmation) et actions
 * (ajouter, modifierQte, retirer, vider, commander).
 * Une action fait son travail puis redirige vers un affichage (schéma Post/Redirect/Get).
 */
class ControleurPanier extends ControleurBase
{
    #region Affichages

    /**
     * Page du panier : lignes, quantités modifiables, total, boutons
     */
    public function afficherPanier()
    {
        VariablesGlobales::$lignesPanier = GestionBoutique::getLignesPanier();
        VariablesGlobales::$totalPanier  = GestionBoutique::getTotalPanier(VariablesGlobales::$lignesPanier);
        require Chemins::VUES_PANIER . 'v_panier.inc.php';
    }

    /**
     * Récapitulatif d'une commande validée (réservé au client qui l'a passée)
     */
    public function afficherConfirmation()
    {
        $this->exigerClientConnecte();

        $idCommande = (int) $this->lireChampGet('idCommande');
        $commande   = GestionBoutique::getCommandeClient($idCommande, (int) $_SESSION['id_client']);
        if (!$commande)
            $this->rediriger('index.php?controleur=Client&action=afficherCommandes');

        VariablesGlobales::$laCommande   = $commande;
        VariablesGlobales::$leClient     = GestionBoutique::getClientById($_SESSION['id_client']);
        VariablesGlobales::$lignesPanier = GestionBoutique::getLignesCommande($idCommande);
        VariablesGlobales::$totalPanier  = GestionBoutique::getTotalPanier(VariablesGlobales::$lignesPanier);
        require Chemins::VUES_PANIER . 'v_confirmation_commande.inc.php';
    }

    #endregion

    #region Actions

    /**
     * Ajout depuis la fiche produit, seul endroit qui propose "Ajouter au panier"
     * (les listes de produits mènent à la fiche). L'ajout ne se fait que par formulaire (POST).
     */
    public function ajouter()
    {
        if (!$this->isEnvoiPost())
            $this->rediriger('index.php?controleur=Panier&action=afficherPanier');

        $idProduit = (int) $this->lireChampPost('idProduit');
        $qte       = filter_var($this->lireChampPost('qte'), FILTER_VALIDATE_INT);
        $produit   = $idProduit > 0 ? GestionBoutique::getProduitById($idProduit) : false;

        if (!$produit) {
            $this->definirMessage('panier', "Ce produit n'existe pas.");
        } elseif ($qte === false || $qte < 1) {
            $this->definirMessage('panier', 'Quantité non valide : saisissez un nombre entier.');
        } else {
            Panier::ajouterProduit($idProduit, $qte);
            $this->definirMessage('panier', '« ' . $produit->nom . ' » a été ajouté au panier'
                . ($qte > 1 ? ' (x' . min($qte, Panier::QTE_MAX) . ')' : '') . '.');
        }
        $this->rediriger($this->urlRetour());
    }

    /**
     * Change la quantité d'un produit du panier (0 le retire)
     */
    public function modifierQte()
    {
        if ($this->isEnvoiPost()) {
            $idProduit = (int) $this->lireChampPost('idProduit');
            $qte       = filter_var($this->lireChampPost('qte'), FILTER_VALIDATE_INT);

            if ($qte === false || $qte < 0) {
                $this->definirMessage('panier', 'Quantité non valide : saisissez un nombre entier.');
            } elseif (Panier::contains($idProduit)) {
                Panier::modifierQteProduit($idProduit, $qte);
                $this->definirMessage('panier', $qte == 0 ? 'Produit retiré du panier.' : 'Quantité mise à jour.');
            }
        }
        $this->rediriger('index.php?controleur=Panier&action=afficherPanier');
    }

    /**
     * Retire un produit du panier
     */
    public function retirer()
    {
        $idProduit = (int) $this->lireChampGet('idProduit');
        if (Panier::contains($idProduit)) {
            Panier::retirerProduit($idProduit);
            $this->definirMessage('panier', 'Produit retiré du panier.');
        }
        $this->rediriger('index.php?controleur=Panier&action=afficherPanier');
    }

    /**
     * Vide le panier
     */
    public function vider()
    {
        Panier::vider();
        $this->definirMessage('panier', 'Votre panier a été vidé.');
        $this->rediriger('index.php?controleur=Panier&action=afficherPanier');
    }

    /**
     * Valide la commande : il faut un panier non vide et un client connecté.
     * Sans client connecté, on l'envoie se connecter puis on le ramène au panier.
     */
    public function commander()
    {
        if (!$this->isEnvoiPost())
            $this->rediriger('index.php?controleur=Panier&action=afficherPanier');

        $lignes = GestionBoutique::getLignesPanier();
        if (empty($lignes)) {
            $this->definirMessage('panier', 'Votre panier est vide.');
            $this->rediriger('index.php?controleur=Panier&action=afficherPanier');
        }

        if (!GestionBoutique::isClientConnecte()) {
            $_SESSION['retour_panier'] = true;
            $this->definirMessage('client', 'Connectez-vous (ou créez un compte) pour valider votre commande.');
            $this->rediriger('index.php?controleur=Client&action=afficherConnexion');
        }

        $idCommande = GestionBoutique::enregistrerCommande((int) $_SESSION['id_client'], $lignes);
        Panier::vider();
        $this->rediriger('index.php?controleur=Panier&action=afficherConfirmation&idCommande=' . $idCommande);
    }

    #endregion

    /**
     * Page d'où vient l'internaute, pour y revenir après un ajout au panier.
     * Seule une page du même site, sans retour à la ligne, est acceptée (anti redirection ouverte).
     *
     * @return string
     */
    private function urlRetour()
    {
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
        $parties = parse_url($referer);
        if ($parties && isset($parties['host'], $_SERVER['HTTP_HOST'])) {
            $hote = $parties['host'] . (isset($parties['port']) ? ':' . $parties['port'] : '');
            if ($hote === $_SERVER['HTTP_HOST'])
                return preg_replace('/[\r\n]/', '', $referer);
        }
        return 'index.php';
    }
}
?>

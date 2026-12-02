<?php
/**
 * Espace client : affichages (inscription, connexion, mon compte) et actions
 * (création de compte, connexion, modification, déconnexion, AJAX du pseudo).
 *
 * Après une action, les erreurs et valeurs saisies sont mémorisées en session
 * (enregistrerFormulaireFlash) puis relues par l'affichage qui suit la redirection.
 */
class ControleurClient extends ControleurBase
{
    #region Affichages

    /**
     * Formulaire de création de compte
     */
    public function afficherInscription()
    {
        if (GestionBoutique::isClientConnecte())
            $this->rediriger('index.php?controleur=Client&action=afficherCompte');

        $formulaire = $this->lireFormulaireFlash();
        VariablesGlobales::$erreursClient = $formulaire['erreurs'];
        VariablesGlobales::$valeursClient = $formulaire['valeurs'];
        require Chemins::VUES_CLIENT . 'v_inscription.inc.php';
    }

    /**
     * Formulaire de connexion
     */
    public function afficherConnexion()
    {
        if (GestionBoutique::isClientConnecte())
            $this->rediriger('index.php?controleur=Client&action=afficherCompte');

        $formulaire = $this->lireFormulaireFlash();
        VariablesGlobales::$erreursClient = $formulaire['erreurs'];
        VariablesGlobales::$valeursClient = $formulaire['valeurs'];
        VariablesGlobales::$messageClient = self::lireMessage('client');
        require Chemins::VUES_CLIENT . 'v_connexion_client.inc.php';
    }

    /**
     * Coordonnées du client connecté, dans un formulaire de modification
     */
    public function afficherCompte()
    {
        $this->exigerClientConnecte();

        $client = GestionBoutique::getClientById($_SESSION['id_client']);
        if (!$client) { // compte supprimé entre-temps
            GestionBoutique::fermerSessionClient();
            $this->rediriger('index.php?controleur=Client&action=afficherConnexion');
        }

        // Après une modification refusée, on réaffiche ce que le client a saisi (avec les erreurs)
        $formulaire = $this->lireFormulaireFlash();
        VariablesGlobales::$leClient = $client;
        VariablesGlobales::$erreursClient = $formulaire['erreurs'];
        VariablesGlobales::$valeursClient = empty($formulaire['valeurs'])
            ? $this->valeursFormulaireClient($client)
            : $formulaire['valeurs'];
        VariablesGlobales::$messageClient = self::lireMessage('client');
        require Chemins::VUES_CLIENT . 'v_compte.inc.php';
    }

    /**
     * Historique des commandes du client connecté
     */
    public function afficherCommandes()
    {
        $this->exigerClientConnecte();

        VariablesGlobales::$lesCommandes = GestionBoutique::getCommandesClient((int) $_SESSION['id_client']);
        require Chemins::VUES_CLIENT . 'v_mes_commandes.inc.php';
    }

    #endregion

    #region Actions

    /**
     * Valide l'inscription, crée le compte puis connecte le client
     */
    public function creerCompte()
    {
        if (!$this->isEnvoiPost())
            $this->rediriger('index.php?controleur=Client&action=afficherInscription');

        $champs  = $this->lireChampsClient();
        $erreurs = GestionBoutique::validerChampsClient($champs, true, 0);

        if (empty($erreurs)) {
            try {
                $idClient = GestionBoutique::ajouterClient(
                    $champs['pseudo'], $champs['pass1'], $champs['nom'], $champs['prenom'],
                    $champs['rue'], $champs['cp'], $champs['ville'], $champs['tel'], $champs['mail']
                );
                GestionBoutique::ouvrirSessionClient($idClient, $champs['pseudo']);
                $this->definirMessage('client', 'Bienvenue ' . $champs['prenom'] . ' ! Votre compte a bien été créé.');
                $this->rediriger($this->urlApresConnexion());
            } catch (PDOException $e) {
                if (!GestionBoutique::isErreurDoublon($e))
                    throw $e;
                $erreurs['general'] = 'Ce pseudo ou cette adresse mail est déjà utilisé.';
            }
        }

        $this->enregistrerFormulaireFlash($erreurs, $champs);
        $this->rediriger('index.php?controleur=Client&action=afficherInscription');
    }

    /**
     * Connecte le client
     */
    public function connecter()
    {
        if (!$this->isEnvoiPost())
            $this->rediriger('index.php?controleur=Client&action=afficherConnexion');

        $pseudo = $this->lireChampPost('pseudo');
        $client = GestionBoutique::isClientOK($pseudo, $this->lireChampPost('passe', false));

        if ($client) {
            GestionBoutique::ouvrirSessionClient($client->id, $client->pseudo);
            $this->rediriger($this->urlApresConnexion());
        }

        // Message volontairement vague : on ne dit pas si c'est le pseudo ou le mot de passe qui est faux
        $this->enregistrerFormulaireFlash(
            array('general' => 'Pseudo ou mot de passe incorrect.'),
            array('pseudo' => $pseudo)
        );
        $this->rediriger('index.php?controleur=Client&action=afficherConnexion');
    }

    /**
     * Déconnecte le client
     */
    public function seDeconnecter()
    {
        GestionBoutique::fermerSessionClient();
        $this->definirMessage('client', 'Vous avez bien été déconnecté.');
        $this->rediriger('index.php?controleur=Client&action=afficherConnexion');
    }

    /**
     * Enregistre les nouvelles coordonnées du client
     */
    public function modifierCompte()
    {
        $this->exigerClientConnecte();
        if (!$this->isEnvoiPost())
            $this->rediriger('index.php?controleur=Client&action=afficherCompte');

        $idClient = (int) $_SESSION['id_client'];
        $champs   = $this->lireChampsClient();
        $erreurs  = GestionBoutique::validerChampsClient($champs, false, $idClient);

        if (empty($erreurs)) {
            try {
                GestionBoutique::modifierClient(
                    $idClient, $champs['nom'], $champs['prenom'], $champs['rue'],
                    $champs['cp'], $champs['ville'], $champs['tel'], $champs['mail']
                );
                $this->definirMessage('client', 'Vos informations ont été mises à jour.');
                $this->rediriger('index.php?controleur=Client&action=afficherCompte');
            } catch (PDOException $e) {
                if (!GestionBoutique::isErreurDoublon($e))
                    throw $e;
                $erreurs['mail'] = 'Cette adresse mail est déjà utilisée !';
            }
        }

        $this->enregistrerFormulaireFlash($erreurs, $champs);
        $this->rediriger('index.php?controleur=Client&action=afficherCompte');
    }

    /**
     * Appelée en AJAX (public/js/client.js) : le pseudo est-il déjà utilisé ?  Réponse : {"existe": true|false}
     */
    public function verifierPseudo()
    {
        $pseudo = $this->lireChampPost('pseudo');
        $existe = GestionBoutique::isPseudoValide($pseudo) && GestionBoutique::pseudoExiste($pseudo);

        header('Content-Type: application/json');
        echo json_encode(array('existe' => (bool) $existe));
    }

    #endregion

    #region Outils internes (non appelables depuis une URL)

    /**
     * Récupère et normalise tous les champs du formulaire client
     *
     * @return array Tableau [champ => valeur]
     */
    private function lireChampsClient()
    {
        $champs = array();
        foreach (array('pseudo', 'mail', 'nom', 'prenom', 'rue', 'cp', 'ville', 'tel') as $nom)
            $champs[$nom] = $this->lireChampPost($nom);
        foreach (array('pass1', 'pass2') as $nom)
            $champs[$nom] = $this->lireChampPost($nom, false);

        $champs['mail'] = strtolower($champs['mail']);
        $champs['tel']  = preg_replace('/\D/', '', $champs['tel']); // "06 12.34-56 78" => "0612345678"
        $champs['conditions'] = isset($_POST['conditions']);
        return $champs;
    }

    /**
     * Transforme un client de la base en valeurs pour le formulaire
     *
     * @param object $client Client lu en base
     * @return array Tableau [champ => valeur]
     */
    private function valeursFormulaireClient($client)
    {
        return array(
            'mail' => $client->email, 'nom' => $client->nom, 'prenom' => $client->prenom,
            'rue' => $client->rue, 'cp' => $client->codePostal, 'ville' => $client->ville, 'tel' => $client->tel
        );
    }

    /**
     * Où aller après une connexion : le panier si une commande était en cours, sinon "Mon compte"
     *
     * @return string
     */
    private function urlApresConnexion()
    {
        if (!empty($_SESSION['retour_panier'])) {
            unset($_SESSION['retour_panier']);
            self::lireMessage('client'); // on évite qu'un message "client" reste en attente
            $this->definirMessage('panier', 'Vous êtes connecté : vous pouvez valider votre commande.');
            return 'index.php?controleur=Panier&action=afficherPanier';
        }
        return 'index.php?controleur=Client&action=afficherCompte';
    }

    #endregion
}
?>

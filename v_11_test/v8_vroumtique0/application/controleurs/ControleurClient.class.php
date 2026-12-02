<?php
/**
 * Espace client : uniquement les actions d'AFFICHAGE.
 * Les traitements (création de compte, connexion, modification, déconnexion, AJAX du pseudo)
 * sont dans GestionBoutique::traiterClient...() - voir l'aiguillage dans index.php.
 *
 * Après un traitement, les erreurs et valeurs saisies sont mémorisées en session
 * (GestionBoutique::enregistrerFormulaireFlash) puis relues ici pour réafficher le formulaire.
 */
class ControleurClient
{
    public function afficherInscription()
    {
        if (GestionBoutique::isClientConnecte())
            GestionBoutique::rediriger('index.php?controleur=Client&action=afficherCompte');

        $formulaire = GestionBoutique::lireFormulaireFlash();
        VariablesGlobales::$erreursClient = $formulaire['erreurs'];
        VariablesGlobales::$valeursClient = $formulaire['valeurs'];
        require Chemins::VUES_CLIENT . 'v_inscription.inc.php';
    }

    public function afficherConnexion()
    {
        if (GestionBoutique::isClientConnecte())
            GestionBoutique::rediriger('index.php?controleur=Client&action=afficherCompte');

        $formulaire = GestionBoutique::lireFormulaireFlash();
        VariablesGlobales::$erreursClient = $formulaire['erreurs'];
        VariablesGlobales::$valeursClient = $formulaire['valeurs'];
        VariablesGlobales::$messageClient = GestionBoutique::lireMessageFlash();
        require Chemins::VUES_CLIENT . 'v_connexion_client.inc.php';
    }

    public function afficherCompte()
    {
        GestionBoutique::exigerClientConnecte();

        $client = GestionBoutique::getClientById($_SESSION['id_client']);
        if (!$client) { // compte supprimé entre-temps
            GestionBoutique::fermerSessionClient();
            GestionBoutique::rediriger('index.php?controleur=Client&action=afficherConnexion');
        }

        // Après une modification refusée, on réaffiche ce que le client a saisi (avec les erreurs)
        $formulaire = GestionBoutique::lireFormulaireFlash();
        VariablesGlobales::$leClient = $client;
        VariablesGlobales::$erreursClient = $formulaire['erreurs'];
        VariablesGlobales::$valeursClient = empty($formulaire['valeurs'])
            ? GestionBoutique::valeursFormulaireClient($client)
            : $formulaire['valeurs'];
        VariablesGlobales::$messageClient = GestionBoutique::lireMessageFlash();

        // Commandes du client : fonction stockée (nombre) et procédure stockée (historique)
        VariablesGlobales::$nbCommandes = GestionBoutique::getNbCommandesByClient_FS($client->id);
        VariablesGlobales::$lesCommandes = GestionBoutique::getCommandesByClient($client->id);
        require Chemins::VUES_CLIENT . 'v_compte.inc.php';
    }
}
?>

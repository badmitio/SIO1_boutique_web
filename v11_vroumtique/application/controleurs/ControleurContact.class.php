<?php
/**
 * Page "Nous contacter"
 */
class ControleurContact extends ControleurBase
{
    /**
     * Formulaire de contact. Rien n'est envoyé par le serveur : public/js/contact.js contrôle
     * la saisie puis ouvre le logiciel de messagerie du visiteur.
     */
    public function afficherContact()
    {
        require Chemins::VUES . 'v_contact.inc.php';
    }
}
?>

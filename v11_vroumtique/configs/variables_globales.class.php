<?php
class VariablesGlobales
{
    // Clé secrète servant à signer le cookie de connexion automatique (à changer sur votre serveur)
    const CLE_SECRETE_COOKIE = 'd67d8f45dac54a00ab017408b644236d1f01ad28ad6da4bf';

    // Adresse affichée sur la page "Nous contacter". VALEUR D'EXEMPLE : à remplacer par la vraie adresse
    const EMAIL_CONTACT = 'contact@vroumtique.example';

    public static $lesCategories;
    public static $libelleCategorie;
    public static $lesProduits;
    public static $nomEcurie;
    public static $lesEcuries;

    // Espace client (inscription, connexion, mon compte)
    public static $leClient;
    public static $erreursClient = array();   // [champ => message d'erreur]
    public static $valeursClient = array();   // valeurs à réafficher dans le formulaire
    public static $messageClient = '';        // message de confirmation (une seule fois)
    public static $lesCommandes = array();    // historique des commandes du client

    // Panier et commande
    public static $nbArticlesPanier = 0;      // nombre d'articles (affiché dans le menu)
    public static $messagePanier = '';        // message affiché une seule fois ("Produit ajouté...")
    public static $lignesPanier = array();    // lignes {produit, qte, sousTotal}
    public static $totalPanier = 0;
    public static $laCommande;                // commande affichée (confirmation ou détail admin)

    // Fiche produit
    public static $leProduit;

    // Administration : messages affichés une seule fois
    public static $messageAdmin = '';
    public static $erreurAdmin = '';
}
?>

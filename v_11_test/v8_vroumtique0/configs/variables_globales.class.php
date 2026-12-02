<?php
class VariablesGlobales
{
 // Clé secrète servant à signer le cookie de connexion automatique (à changer sur votre serveur)
 const CLE_SECRETE_COOKIE = 'd67d8f45dac54a00ab017408b644236d1f01ad28ad6da4bf';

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
 public static $lesCommandes = array();    // historique des commandes du client connecté
 public static $nbCommandes = 0;           // nombre de commandes du client connecté

 // Partie admin : message d'erreur renvoyé par la base (trigger) après un traitement refusé
 public static $erreurAdmin = '';
}
?>

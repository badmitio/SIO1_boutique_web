<?php
// require_once '../../configs/mysql_config.class.php';

#region Champs static
class GestionBoutique
{
    /**
     * Objet de la classe PDO
     * @var PDO
     */
    private static $pdoCnxBase = null;
    /**
     * Objet de la classe PDOStatement
     * @var PDOStatement
     */
    private static $pdoStResults = null;

    private static $requete = ""; //texte de la requête

    private static $resultat = null;//résultat de la requête
 #endregion

#region Méthodes static
    /**
     * Permet de se connecter à la base de données
     */
    public static function seConnecter()
    {
        if (!isset(self::$pdoCnxBase)) { //S'il n'y a pas encore eu de connexion
            try {
                self::$pdoCnxBase = new PDO('mysql:host=' . MysqlConfig::SERVEUR . ';dbname=' . MysqlConfig::BASE, MysqlConfig::UTILISATEUR, MysqlConfig::MOT_DE_PASSE);
                self::$pdoCnxBase->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdoCnxBase->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
                self::$pdoCnxBase->query("SET CHARACTER SET utf8");
            } catch (Exception $e) {
                // l’objet pdoCnxBase a généré automatiquement un objet de type Exception
                echo 'Erreur : ' . $e->getMessage() . '<br />'; // méthode de la classe Exception
                echo 'Code : ' . $e->getCode(); // méthode de la classe Exception
            }
        }
    }

    public static function getLesEcuries()
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM ecurie";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    public static function getLesCategories()
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM categorie";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    /**
     * Tous les produits avec catégorie, écurie et fournisseur
     * (procédure stockée _selectDetailsProduits)
     */
    public static function getLesProduits()
    {
        return self::executerRequeteSelect("CALL `_selectDetailsProduits`()");
    }

    public static function getLesTuplesByTable($table)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM :table";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('table', $table);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    public static function getLesProduitsByCategorie($libelleCategorie)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM produit P,categorie C where P.idCategorie = C.id
 AND libelle = :libCateg";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('libCateg', $libelleCategorie);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    public static function getLesProduitsByEcurie($nomEcurie)
    {
        self::seConnecter();
        self::$requete = "SELECT P.*, C.libelle, E.nom AS nomEcurie FROM produit P LEFT JOIN categorie C ON C.id = P.idCategorie INNER JOIN ecurie E ON E.id = P.idEcurie WHERE E.nom = :nomEcu";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('nomEcu', $nomEcurie);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    public static function getProduitById($idProduit)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM produit where id = :idProduit";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('idProduit', $idProduit);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    public static function getNbProduits()
    {
        self::seConnecter();
        self::$requete = "SELECT Count(*) AS nbProduits FROM produit";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return self::$resultat->nbProduits;
    }

    public static function getNbCategories()
    {
        self::seConnecter();
        self::$requete = "SELECT Count(*) AS nbCategories FROM categorie";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return self::$resultat->nbCategories;
    }

    /**
     * Ajoute une ligne dans la table Catégorie
     * @param type $libelleCateg Libellé de la Catégorie
     */
    public static function ajouterEcurie($nom, $logo)
    {
        self::seConnecter();
        self::$requete = "INSERT INTO ecurie(nom, logo) VALUES(:nom, :logo)";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('nom', $nom);
        self::$pdoStResults->bindValue('logo', $logo);
        self::$pdoStResults->execute();
    }

    public static function modifierEcurie($nom, $logo, $idEcurie)
    {
        self::seConnecter();
        self::$requete = "UPDATE ecurie SET nom = :nom, logo = :logo WHERE id = :idEcurie";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('nom', $nom);
        self::$pdoStResults->bindValue('logo', $logo);
        self::$pdoStResults->bindValue('idEcurie', $idEcurie);
        self::$pdoStResults->execute();
    }

    public static function supprimerEcurie($idEcurie)
    {
        self::seConnecter();
        self::$requete = "DELETE FROM ecurie WHERE id = :idEcurie";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('idEcurie', $idEcurie);
        self::$pdoStResults->execute();
    }

    public static function ajouterCategorie($libelleCateg)
    {
        self::seConnecter();
        self::$requete = "insert into categorie(libelle) values(:libelle)";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('libelle', $libelleCateg);
        self::$pdoStResults->execute();
    }

    /**
     * Modifie le libellé d'une catégorie
     * @param type $libelleCateg Nouveau libellé
     * @param type $idCateg      ID de la catégorie à modifier
     */
    public static function modifierCategorie($libelleCateg, $idCateg)
    {
        self::seConnecter();
        self::$requete = "UPDATE categorie SET libelle = :libelle WHERE id = :idCateg";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('libelle', $libelleCateg);
        self::$pdoStResults->bindValue('idCateg', $idCateg);
        self::$pdoStResults->execute();
    }

    /**
     * Supprime une catégorie
     * @param type $idCateg ID de la catégorie à supprimer
     */
    public static function supprimerCategorie($idCateg)
    {
        self::seConnecter();
        self::$requete = "DELETE FROM categorie WHERE id = :idCateg";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('idCateg', $idCateg);
        self::$pdoStResults->execute();
    }

    /**
     * Ajoute une ligne dans la table Produit
     * @param type $nomProduit Nom du Produit
     */
    /**
     * Ajoute un produit complet dans la table Produit
     */
    public static function ajouterProduit($nomProduit, $descProduit, $prixProduit, $imageProduit, $idCateg)
    {
        self::seConnecter();
        self::$requete = "INSERT INTO produit(nom, description, prix, image, idCategorie) VALUES(:nom, :description, :prix, :image, :idCateg)";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('nom', $nomProduit);
        self::$pdoStResults->bindValue('description', $descProduit);
        self::$pdoStResults->bindValue('prix', $prixProduit);
        self::$pdoStResults->bindValue('image', $imageProduit);
        self::$pdoStResults->bindValue('idCateg', $idCateg);
        self::$pdoStResults->execute();
    }

    /**
     * Modifie tous les champs d'un produit
     */
    public static function modifierProduit($nomProduit, $descProduit, $prixProduit, $imageProduit, $idCateg, $idProduit)
    {
        self::seConnecter();
        self::$requete = "UPDATE produit SET nom = :nom, description = :description, prix = :prix, image = :image, idCategorie = :idCateg WHERE id = :idProduit";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('nom', $nomProduit);
        self::$pdoStResults->bindValue('description', $descProduit);
        self::$pdoStResults->bindValue('prix', $prixProduit);
        self::$pdoStResults->bindValue('image', $imageProduit);
        self::$pdoStResults->bindValue('idCateg', $idCateg);
        self::$pdoStResults->bindValue('idProduit', $idProduit);
        self::$pdoStResults->execute();
    }

    /**
     * Supprime un produit par son ID (procédure stockée _deleteProduitById).
     * Le trigger _before_delete_PRODUIT_verifCommandes refuse si le produit a déjà été commandé.
     */
    public static function supprimerProduit($idProduit)
    {
        self::executerRequeteAction("CALL `_deleteProduitById`(:idProduit)", array('idProduit' => (int) $idProduit));
    }

    //  Vérifie si l'utilisateur est un administrateur présent dans la base
    //  @param type $login Login de l'utilisateur
    //  @param type $passe Passe de l'utilisateur
    //  @return type Booléen
    public static function isAdminOK($login,$passe) {
    self::seConnecter();
    self::$requete = "SELECT * FROM utilisateur where login=:login and passe=:passe";
    self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
    self::$pdoStResults->bindValue('login', $login);
    self::$pdoStResults->bindValue('passe', sha1($passe));
    self::$pdoStResults->execute();
    self::$resultat = self::$pdoStResults->fetch();
    self::$pdoStResults->closeCursor();
    if ((self::$resultat!=null) and (self::$resultat->isAdmin))
    return true;
    else
    return false;
    }

    #region Gestion des clients (comptes de la boutique)

    /**
     * Retourne le client (objet) correspondant à l'identifiant, ou false s'il n'existe pas
     */
    public static function getClientById($idClient)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare('SELECT * FROM client WHERE id = :id');
        $requete->bindValue(':id', $idClient, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Le pseudo est-il déjà pris ? (utilisé aussi par la vérification AJAX)
     */
    public static function pseudoExiste($pseudo)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare('SELECT COUNT(*) FROM client WHERE pseudo = :pseudo');
        $requete->bindValue(':pseudo', $pseudo, PDO::PARAM_STR);
        $requete->execute();
        return $requete->fetchColumn() > 0;
    }

    /**
     * L'adresse mail est-elle déjà prise par un AUTRE client ? ($idClientExclu = client en cours de modification)
     */
    public static function emailExiste($email, $idClientExclu = 0)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare('SELECT COUNT(*) FROM client WHERE email = :email AND id <> :id');
        $requete->bindValue(':email', $email, PDO::PARAM_STR);
        $requete->bindValue(':id', $idClientExclu, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetchColumn() > 0;
    }

    /**
     * Crée un compte client. Le mot de passe est stocké haché (bcrypt), jamais en clair.
     * Retourne l'identifiant du nouveau client.
     */
    public static function ajouterClient($pseudo, $passe, $nom, $prenom, $rue, $codePostal, $ville, $tel, $email)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare(
            'INSERT INTO client (pseudo, passe, nom, prenom, rue, codePostal, ville, tel, email)
             VALUES (:pseudo, :passe, :nom, :prenom, :rue, :cp, :ville, :tel, :email)'
        );
        $requete->bindValue(':pseudo', $pseudo, PDO::PARAM_STR);
        $requete->bindValue(':passe', password_hash($passe, PASSWORD_DEFAULT), PDO::PARAM_STR);
        $requete->bindValue(':nom', $nom, PDO::PARAM_STR);
        $requete->bindValue(':prenom', $prenom, PDO::PARAM_STR);
        $requete->bindValue(':rue', $rue, PDO::PARAM_STR);
        $requete->bindValue(':cp', $codePostal, PDO::PARAM_STR);
        $requete->bindValue(':ville', $ville, PDO::PARAM_STR);
        $requete->bindValue(':tel', $tel, PDO::PARAM_STR);
        $requete->bindValue(':email', $email, PDO::PARAM_STR);
        $requete->execute();
        return (int) self::$pdoCnxBase->lastInsertId();
    }

    /**
     * Modifie les coordonnées d'un client (le pseudo et le mot de passe ne changent pas ici)
     */
    public static function modifierClient($idClient, $nom, $prenom, $rue, $codePostal, $ville, $tel, $email)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare(
            'UPDATE client
             SET nom = :nom, prenom = :prenom, rue = :rue, codePostal = :cp,
                 ville = :ville, tel = :tel, email = :email
             WHERE id = :id'
        );
        $requete->bindValue(':nom', $nom, PDO::PARAM_STR);
        $requete->bindValue(':prenom', $prenom, PDO::PARAM_STR);
        $requete->bindValue(':rue', $rue, PDO::PARAM_STR);
        $requete->bindValue(':cp', $codePostal, PDO::PARAM_STR);
        $requete->bindValue(':ville', $ville, PDO::PARAM_STR);
        $requete->bindValue(':tel', $tel, PDO::PARAM_STR);
        $requete->bindValue(':email', $email, PDO::PARAM_STR);
        $requete->bindValue(':id', $idClient, PDO::PARAM_INT);
        $requete->execute();
    }

    /**
     * Vérifie pseudo + mot de passe. Retourne le client (objet) si c'est bon, sinon false.
     */
    public static function isClientOK($pseudo, $passe)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare('SELECT * FROM client WHERE pseudo = :pseudo');
        $requete->bindValue(':pseudo', $pseudo, PDO::PARAM_STR);
        $requete->execute();
        $client = $requete->fetch(PDO::FETCH_OBJ);

        // Les anciens clients (sans pseudo/mot de passe) ne peuvent pas se connecter
        if ($client && $client->passe !== null && password_verify($passe, $client->passe))
            return $client;
        return false;
    }

    #endregion

    #region Logique des comptes clients (lecture, validation, session)

    // Règles de validation (identiques à celles de public/js/client.js)
    const REGEX_PSEUDO = '/^\w{3,15}$/';
    const REGEX_PASSE  = '/^(?=.*[A-Za-z])(?=.*\d).{8,64}$/';
    const REGEX_NOM    = '/^\p{L}[\p{L}\' -]{1,29}$/u';
    const REGEX_PRENOM = '/^\p{L}[\p{L}\' -]{1,49}$/u';
    const REGEX_VILLE  = '/^\p{L}[\p{L}0-9\' .-]{1,99}$/u';
    const REGEX_CP     = '/^\d{5}$/';
    const REGEX_TEL    = '/^0[1-9]\d{8}$/';

    /**
     * Lit un champ du formulaire (POST) : toujours une chaîne, "trimée" sauf si $nettoyer = false
     * (un mot de passe peut contenir des espaces)
     */
    public static function lireChampPost($nom, $nettoyer = true)
    {
        if (!isset($_POST[$nom]) || !is_string($_POST[$nom]))
            return '';
        return $nettoyer ? trim($_POST[$nom]) : $_POST[$nom];
    }

    /**
     * Récupère et normalise tous les champs du formulaire client
     */
    public static function lireChampsClient()
    {
        $champs = array();
        foreach (array('pseudo', 'mail', 'nom', 'prenom', 'rue', 'cp', 'ville', 'tel') as $nom)
            $champs[$nom] = self::lireChampPost($nom);
        foreach (array('pass1', 'pass2') as $nom)
            $champs[$nom] = self::lireChampPost($nom, false);

        $champs['mail'] = strtolower($champs['mail']);
        $champs['tel']  = preg_replace('/\D/', '', $champs['tel']); // "06 12.34-56 78" => "0612345678"
        $champs['conditions'] = isset($_POST['conditions']);
        return $champs;
    }

    public static function isPseudoValide($pseudo)
    {
        return preg_match(self::REGEX_PSEUDO, $pseudo) === 1;
    }

    /**
     * Valide les champs d'un client. Retourne un tableau [champ => message] (vide si tout est valide).
     * $inscription : true = on contrôle aussi pseudo / mot de passe / conditions
     * $idClient    : client en cours de modification (pour ne pas se "doublonner" soi-même)
     */
    public static function validerChampsClient($c, $inscription, $idClient)
    {
        $e = array();

        if ($inscription) {
            if (!self::isPseudoValide($c['pseudo']))
                $e['pseudo'] = 'Pseudo non valide : 3 à 15 caractères (lettres, chiffres ou _) !';
            elseif (self::pseudoExiste($c['pseudo']))
                $e['pseudo'] = 'Ce pseudo est déjà utilisé !';

            if (!preg_match(self::REGEX_PASSE, $c['pass1']))
                $e['pass1'] = 'Mot de passe non valide : 8 caractères minimum, avec une lettre et un chiffre !';
            if ($c['pass2'] !== $c['pass1'])
                $e['pass2'] = 'Les deux mots de passe sont différents !';
            if (!$c['conditions'])
                $e['conditions'] = 'Acceptation obligatoire !';
        }

        if (strlen($c['mail']) > 100 || !filter_var($c['mail'], FILTER_VALIDATE_EMAIL))
            $e['mail'] = 'Adresse mail non valide !';
        elseif (self::emailExiste($c['mail'], $idClient))
            $e['mail'] = 'Cette adresse mail est déjà utilisée !';

        if (!preg_match(self::REGEX_NOM, $c['nom']))
            $e['nom'] = 'Nom non valide : 2 à 30 lettres !';
        if (!preg_match(self::REGEX_PRENOM, $c['prenom']))
            $e['prenom'] = 'Prénom non valide : 2 à 50 lettres !';
        // /u : un caractère accentué compte pour 1 (évite de dépendre de l'extension mbstring)
        if (!preg_match('/^.{5,255}$/us', $c['rue']))
            $e['rue'] = 'Adresse non valide : 5 caractères minimum !';
        if (!preg_match(self::REGEX_CP, $c['cp']))
            $e['cp'] = 'Code postal non valide : 5 chiffres !';
        if (!preg_match(self::REGEX_VILLE, $c['ville']))
            $e['ville'] = 'Ville non valide !';
        if (!preg_match(self::REGEX_TEL, $c['tel']))
            $e['tel'] = 'Téléphone non valide : 10 chiffres commençant par 0 !';

        return $e;
    }

    /**
     * Transforme un client (objet de la base) en tableau de valeurs pour le formulaire
     */
    public static function valeursFormulaireClient($client)
    {
        return array(
            'mail' => $client->email, 'nom' => $client->nom, 'prenom' => $client->prenom,
            'rue' => $client->rue, 'cp' => $client->codePostal, 'ville' => $client->ville, 'tel' => $client->tel
        );
    }

    /**
     * L'exception vient-elle d'un doublon (code MySQL 1062) ? Cela arrive si quelqu'un prend
     * le pseudo ou le mail entre la vérification et l'insertion.
     */
    public static function isErreurDoublon($exception)
    {
        return isset($exception->errorInfo[1]) && $exception->errorInfo[1] == 1062;
    }

    public static function isClientConnecte()
    {
        return isset($_SESSION['id_client']);
    }

    /**
     * Garde d'accès (équivalent de verifierAdmin) : renvoie vers la connexion si personne n'est connecté
     */
    public static function exigerClientConnecte()
    {
        if (!self::isClientConnecte()) {
            self::definirMessageFlash('Connectez-vous pour accéder à votre compte.');
            self::rediriger('index.php?controleur=Client&action=afficherConnexion');
        }
    }

    /**
     * Ouvre la session du client. session_regenerate_id() change l'identifiant de session
     * à la connexion : protège contre le vol de session par "fixation".
     */
    public static function ouvrirSessionClient($idClient, $pseudo)
    {
        session_regenerate_id(true);
        $_SESSION['id_client'] = (int) $idClient;
        $_SESSION['pseudo_client'] = $pseudo;
    }

    /**
     * Ferme uniquement la session client : une éventuelle session admin reste intacte
     */
    public static function fermerSessionClient()
    {
        unset($_SESSION['id_client'], $_SESSION['pseudo_client']);
    }

    /**
     * Message affiché une seule fois (enregistré par une action, lu par la suivante)
     */
    public static function definirMessageFlash($message)
    {
        $_SESSION['flash_client'] = $message;
    }

    public static function lireMessageFlash()
    {
        $message = isset($_SESSION['flash_client']) ? $_SESSION['flash_client'] : '';
        unset($_SESSION['flash_client']);
        return $message;
    }

    public static function rediriger($url)
    {
        header('Location: ' . $url);
        exit;
    }

    #endregion

    #region Session et cookie de connexion automatique de l'admin

    const COOKIE_NOM   = 'login_admin';
    const COOKIE_DUREE = 604800; // 7 jours

    public static function isAdminConnecte()
    {
        return isset($_SESSION['login_admin']);
    }

    /**
     * Signature infalsifiable (HMAC) : sans la clé secrète, impossible de fabriquer un cookie valide
     */
    private static function signerCookieAdmin($login, $expiration)
    {
        return hash_hmac('sha256', $login . '|' . $expiration, VariablesGlobales::CLE_SECRETE_COOKIE);
    }

    private static function cheminCookie()
    {
        return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
    }

    public static function poserCookieAdmin($login)
    {
        $expiration = time() + self::COOKIE_DUREE;
        $valeur = $login . '|' . $expiration . '|' . self::signerCookieAdmin($login, $expiration);
        // httponly = true : le cookie n'est pas lisible par du JavaScript
        setcookie(self::COOKIE_NOM, $valeur, $expiration, self::cheminCookie(), '', false, true);
    }

    public static function supprimerCookieAdmin()
    {
        setcookie(self::COOKIE_NOM, '', time() - 3600, self::cheminCookie());
        unset($_COOKIE[self::COOKIE_NOM]);
    }

    /**
     * Si l'admin n'a pas de session mais possède un cookie valide, on rouvre sa session
     */
    public static function restaurerSessionAdminParCookie()
    {
        if (self::isAdminConnecte() || !isset($_COOKIE[self::COOKIE_NOM]))
            return;
        $parties = explode('|', $_COOKIE[self::COOKIE_NOM]);
        if (count($parties) !== 3)
            return;
        list($login, $expiration, $signature) = $parties;
        if ($expiration > time() && hash_equals(self::signerCookieAdmin($login, $expiration), $signature))
            $_SESSION['login_admin'] = $login;
    }

    #endregion

    #region Factorisation et appels des procédures / fonctions stockées

    // Requêtes de consultation (SELECT ou CALL d'une procédure qui renvoie des lignes)
    public static function executerRequeteSelect($texteRequete, $parametres = array())
    {
        self::seConnecter();
        self::$requete = $texteRequete;
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        foreach ($parametres as $nom => $valeur)
            self::$pdoStResults->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    // Requêtes qui renvoient une seule valeur (fonction stockée, COUNT, SUM...)
    public static function executerRequeteScalaire($texteRequete, $parametres = array())
    {
        self::seConnecter();
        self::$requete = $texteRequete;
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        foreach ($parametres as $nom => $valeur)
            self::$pdoStResults->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
        self::$pdoStResults->execute();
        $valeur = self::$pdoStResults->fetchColumn();
        self::$pdoStResults->closeCursor();
        return $valeur;
    }

    // Requêtes d'action (INSERT, UPDATE, DELETE, CALL d'une procédure d'action)
    public static function executerRequeteAction($texteRequete, $parametres = array())
    {
        self::seConnecter();
        self::$requete = $texteRequete;
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        foreach ($parametres as $nom => $valeur)
            self::$pdoStResults->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
        self::$pdoStResults->execute();
        self::$pdoStResults->closeCursor();
    }

    // ── Fonctions stockées : appel par SELECT ──

    public static function getNbCommandesByClient_FS($idClient)
    {
        return (int) self::executerRequeteScalaire("SELECT `_selectNbCommandesByClient_FS`(:idClient)", array('idClient' => (int) $idClient));
    }

    public static function getTotalCommande_FS($idCommande)
    {
        return (float) self::executerRequeteScalaire("SELECT `_calculerTotalCommande_FS`(:idCommande)", array('idCommande' => (int) $idCommande));
    }

    // ── Procédures stockées : appel par CALL ──

    public static function getCommandesByClient($idClient)
    {
        return self::executerRequeteSelect("CALL `_selectCommandesByClient`(:idClient)", array('idClient' => (int) $idClient));
    }

    public static function getLignesByCommande($idCommande)
    {
        return self::executerRequeteSelect("CALL `_selectLignesByCommande`(:idCommande)", array('idCommande' => (int) $idCommande));
    }

    public static function getLesCategoriesAvecNbProduits()
    {
        return self::executerRequeteSelect("CALL `_selectCategoriesAvecNbProduits`()");
    }

    public static function getLesEcuriesAvecNbProduits()
    {
        return self::executerRequeteSelect("CALL `_selectEcuriesAvecNbProduits`()");
    }

    // ── Erreurs levées par la base (triggers) ──

    /**
     * Transforme une exception de la base en message affichable.
     * - SQLSTATE 45000 : message écrit dans un trigger (SIGNAL ... SET MESSAGE_TEXT), affiché tel quel
     * - 1451 / 1452 : contrainte de clé étrangère (si les triggers ne sont pas installés)
     * Toute autre exception est relancée.
     */
    public static function messageErreurBase($exception)
    {
        if (isset($exception->errorInfo[0]) && $exception->errorInfo[0] === '45000')
            return $exception->errorInfo[2];
        if (isset($exception->errorInfo[1]) && in_array($exception->errorInfo[1], array(1451, 1452)))
            return "Opération impossible : cet élément est lié à d'autres données.";
        throw $exception;
    }

    public static function definirErreurAdmin($message)
    {
        $_SESSION['erreur_admin'] = $message;
    }

    public static function lireErreurAdmin()
    {
        $message = isset($_SESSION['erreur_admin']) ? $_SESSION['erreur_admin'] : '';
        unset($_SESSION['erreur_admin']);
        return $message;
    }

    #endregion

    #region Traitements des actions (ajout, modification, suppression, connexion...)
    //
    // Convention : l'URL index.php?controleur=Xxx&action=yyy appelle, si "yyy" ne commence pas par
    // "afficher", la méthode  GestionBoutique::traiterXxxYyy()  (voir l'aiguillage dans index.php).
    // Une méthode "traiter..." fait son travail puis redirige vers une action "afficher...".
    // Seules les méthodes dont le nom commence par "traiter" sont appelables depuis une URL.

    public static function lireChampGet($nom)
    {
        return (isset($_GET[$nom]) && is_string($_GET[$nom])) ? trim($_GET[$nom]) : '';
    }

    /**
     * Garde d'accès admin : sans session admin, on renvoie vers l'écran de connexion
     */
    public static function exigerAdminConnecte()
    {
        if (!self::isAdminConnecte())
            self::rediriger('index.php?controleur=Admin&action=afficherIndexAdmin');
    }

    /**
     * Mémorise erreurs et valeurs saisies pour les réafficher après la redirection.
     * Les mots de passe ne sont jamais conservés.
     */
    public static function enregistrerFormulaireFlash($erreurs, $valeurs)
    {
        unset($valeurs['pass1'], $valeurs['pass2']);
        $_SESSION['formulaire_flash'] = array('erreurs' => $erreurs, 'valeurs' => $valeurs);
    }

    /**
     * Retourne array('erreurs' => ..., 'valeurs' => ...) mémorisés par l'action précédente (une seule fois)
     */
    public static function lireFormulaireFlash()
    {
        $formulaire = isset($_SESSION['formulaire_flash'])
            ? $_SESSION['formulaire_flash']
            : array('erreurs' => array(), 'valeurs' => array());
        unset($_SESSION['formulaire_flash']);
        return $formulaire;
    }

    #region Admin : connexion
    public static function traiterAdminVerifierConnexion()
    {
        $login = self::lireChampPost('login');
        if (self::isAdminOK($login, self::lireChampPost('passe', false))) {
            session_regenerate_id(true);
            $_SESSION['login_admin'] = $login;
            if (isset($_POST['connexion_auto']))
                self::poserCookieAdmin($login);
            self::rediriger('index.php?controleur=Admin&action=afficherIndexAdmin');
        }
        self::rediriger('index.php?controleur=Admin&action=afficherAccesInterdit');
    }

    public static function traiterAdminSeDeconnecter()
    {
        $_SESSION = array();
        session_destroy();
        self::supprimerCookieAdmin();
        self::rediriger('index.php');
    }
    #endregion

    #region Admin : catégories
    public static function traiterAdminAjouterCategorie()
    {
        self::exigerAdminConnecte();
        self::ajouterCategorie(self::lireChampPost('libelleCateg'));
        self::rediriger('index.php?controleur=Admin&action=afficherGestionCategories');
    }

    public static function traiterAdminModifierCategorie()
    {
        self::exigerAdminConnecte();
        self::modifierCategorie(self::lireChampPost('libelleCateg'), self::lireChampPost('idCateg'));
        self::rediriger('index.php?controleur=Admin&action=afficherGestionCategories');
    }

    public static function traiterAdminSupprimerCategorie()
    {
        self::exigerAdminConnecte();
        try {
            self::supprimerCategorie(self::lireChampGet('idCateg'));
        } catch (PDOException $e) {
            self::definirErreurAdmin(self::messageErreurBase($e));
        }
        self::rediriger('index.php?controleur=Admin&action=afficherGestionCategories');
    }
    #endregion

    #region Admin : écuries
    public static function traiterAdminAjouterEcurie()
    {
        self::exigerAdminConnecte();
        self::ajouterEcurie(self::lireChampPost('nomEcurie'), self::lireChampPost('logoEcurie'));
        self::rediriger('index.php?controleur=Admin&action=afficherGestionEcuries');
    }

    public static function traiterAdminModifierEcurie()
    {
        self::exigerAdminConnecte();
        self::modifierEcurie(self::lireChampPost('nomEcurie'), self::lireChampPost('logoEcurie'), self::lireChampPost('idEcurie'));
        self::rediriger('index.php?controleur=Admin&action=afficherGestionEcuries');
    }

    public static function traiterAdminSupprimerEcurie()
    {
        self::exigerAdminConnecte();
        try {
            self::supprimerEcurie(self::lireChampGet('idEcurie'));
        } catch (PDOException $e) {
            self::definirErreurAdmin(self::messageErreurBase($e));
        }
        self::rediriger('index.php?controleur=Admin&action=afficherGestionEcuries');
    }
    #endregion

    #region Admin : produits
    public static function traiterAdminAjouterProduit()
    {
        self::exigerAdminConnecte();
        try {
            self::ajouterProduit(
                self::lireChampPost('nomProduit'), self::lireChampPost('descProduit'), self::lireChampPost('prixProduit'),
                self::lireChampPost('imageProduit'), self::lireChampPost('idCateg')
            );
        } catch (PDOException $e) {
            self::definirErreurAdmin(self::messageErreurBase($e));
        }
        self::rediriger('index.php?controleur=Admin&action=afficherGestionProduits');
    }

    public static function traiterAdminModifierProduit()
    {
        self::exigerAdminConnecte();
        try {
            self::modifierProduit(
                self::lireChampPost('nomProduit'), self::lireChampPost('descProduit'), self::lireChampPost('prixProduit'),
                self::lireChampPost('imageProduit'), self::lireChampPost('idCateg'), self::lireChampPost('idProduit')
            );
        } catch (PDOException $e) {
            self::definirErreurAdmin(self::messageErreurBase($e));
        }
        self::rediriger('index.php?controleur=Admin&action=afficherGestionProduits');
    }

    public static function traiterAdminSupprimerProduit()
    {
        self::exigerAdminConnecte();
        try {
            self::supprimerProduit(self::lireChampGet('idProduit'));
        } catch (PDOException $e) {
            self::definirErreurAdmin(self::messageErreurBase($e));
        }
        self::rediriger('index.php?controleur=Admin&action=afficherGestionProduits');
    }
    #endregion

    #region Client : inscription, connexion, mon compte
    public static function traiterClientCreerCompte()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST')
            self::rediriger('index.php?controleur=Client&action=afficherInscription');

        $champs  = self::lireChampsClient();
        $erreurs = self::validerChampsClient($champs, true, 0);

        if (empty($erreurs)) {
            try {
                $idClient = self::ajouterClient(
                    $champs['pseudo'], $champs['pass1'], $champs['nom'], $champs['prenom'],
                    $champs['rue'], $champs['cp'], $champs['ville'], $champs['tel'], $champs['mail']
                );
                self::ouvrirSessionClient($idClient, $champs['pseudo']);
                self::definirMessageFlash('Bienvenue ' . $champs['prenom'] . ' ! Votre compte a bien été créé.');
                self::rediriger('index.php?controleur=Client&action=afficherCompte');
            } catch (PDOException $e) {
                if (!self::isErreurDoublon($e))
                    throw $e;
                $erreurs['general'] = 'Ce pseudo ou cette adresse mail est déjà utilisé.';
            }
        }

        self::enregistrerFormulaireFlash($erreurs, $champs);
        self::rediriger('index.php?controleur=Client&action=afficherInscription');
    }

    public static function traiterClientConnecter()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST')
            self::rediriger('index.php?controleur=Client&action=afficherConnexion');

        $pseudo = self::lireChampPost('pseudo');
        $client = self::isClientOK($pseudo, self::lireChampPost('passe', false));

        if ($client) {
            self::ouvrirSessionClient($client->id, $client->pseudo);
            self::rediriger('index.php?controleur=Client&action=afficherCompte');
        }

        // Message volontairement vague : on ne dit pas si c'est le pseudo ou le mot de passe qui est faux
        self::enregistrerFormulaireFlash(
            array('general' => 'Pseudo ou mot de passe incorrect.'),
            array('pseudo' => $pseudo)
        );
        self::rediriger('index.php?controleur=Client&action=afficherConnexion');
    }

    public static function traiterClientSeDeconnecter()
    {
        self::fermerSessionClient();
        self::definirMessageFlash('Vous avez bien été déconnecté.');
        self::rediriger('index.php?controleur=Client&action=afficherConnexion');
    }

    public static function traiterClientModifierCompte()
    {
        self::exigerClientConnecte();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST')
            self::rediriger('index.php?controleur=Client&action=afficherCompte');

        $idClient = (int) $_SESSION['id_client'];
        $champs   = self::lireChampsClient();
        $erreurs  = self::validerChampsClient($champs, false, $idClient);

        if (empty($erreurs)) {
            try {
                self::modifierClient(
                    $idClient, $champs['nom'], $champs['prenom'], $champs['rue'],
                    $champs['cp'], $champs['ville'], $champs['tel'], $champs['mail']
                );
                self::definirMessageFlash('Vos informations ont été mises à jour.');
                self::rediriger('index.php?controleur=Client&action=afficherCompte');
            } catch (PDOException $e) {
                if (!self::isErreurDoublon($e))
                    throw $e;
                $erreurs['mail'] = 'Cette adresse mail est déjà utilisée !';
            }
        }

        self::enregistrerFormulaireFlash($erreurs, $champs);
        self::rediriger('index.php?controleur=Client&action=afficherCompte');
    }

    /**
     * Appelée en AJAX (public/js/client.js) : le pseudo est-il déjà utilisé ?  Réponse : {"existe": true|false}
     */
    public static function traiterClientVerifierPseudo()
    {
        $pseudo = self::lireChampPost('pseudo');
        $existe = self::isPseudoValide($pseudo) && self::pseudoExiste($pseudo);

        header('Content-Type: application/json');
        echo json_encode(array('existe' => (bool) $existe));
    }
    #endregion

    #endregion
}
#endregion
?>

<?php
#region Test de la classe GestionBoutique

// Test des services (méthodes) de la classe GestionBoutique

// var_dump (GestionBoutique::isAdminOK('grandChef', 'passeGrandChef'));
// var_dump (GestionBoutique::isAdminOK('petitChef', 'passePetitChef'));

// //------------------------------------------------------------------------------------------
// //EXERCICE 2
// //------------------------------------------------------------------------------------------
// $lesCategories = GestionBoutique::getLesCategories();
// var_dump($lesCategories);   
// $nbCategories = GestionBoutique::getNbCategories();
// echo "Il y a " . $nbCategories . " produits dans la boutique.<br/>";
// echo "--------------------------------<br/>";
// for($i=0; $i<$nbCategories; $i++){
//     echo $lesCategories[$i]->libelle . " (catégorie " . $lesCategories[$i]->id . ")<br/>";
// } 
// //------------------------------------------------------------------------------------------

// //------------------------------------------------------------------------------------------
// //EXERCICE 1
// //------------------------------------------------------------------------------------------
// $leProduit = GestionBoutique::getProduitById(1);
// // var_dump($leProduit);
// echo "Produit retourné : <br/>";
// echo "----------------------------------<br/>";
// echo "id : " . $leProduit->id . "<br/>";
// echo "nom :  " . $leProduit->nom . "<br/>";
// echo "description : " . $leProduit->description . "<br/>";
// echo "prix : " . $leProduit->prix . "<br/>";
// echo "Fichier de l'image : " . $leProduit->image . "<br/>";
// //------------------------------------------------------------------------------------------

// GestionBoutique::suppriméProduit('Trompette', 26);
// var_dump(GestionBoutique::getProduitById(26));

// GestionBoutique::modifierProduit('Trompette', 26)
// var_dump(GestionBoutique::getProduitById(26));

// GestionBoutique::ajouterProduit('Guitare', 3);

// GestionBoutique::ajouterProduit('Trompette', 3);

// GestionBoutique::ajouterCategorie('funk');
// var_dump(GestionBoutique::getLesCategories());

// $nbProduit = GestionBoutique::getNbProduit();
// var_dump($nbProduit);

// $leProduit = GestionBoutique::getProduitById(1);
// var_dump($leProduit);

// $lesProduits = GestionBoutique::getLesProduitsByCategorie("blues");
// var_dump($lesProduits);

// $lesProduits = GestionBoutique::getLesProduits();
// var_dump($lesProduits);

// $lesCategories = GestionBoutique::getLesCategories();
// var_dump($lesCategories);

// Test de connexion
GestionBoutique::seConnecter();
#endregion
?>
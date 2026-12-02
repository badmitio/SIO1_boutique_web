<?php
/**
 * MODÈLE de la boutique : produits, clients, commandes, règles métier et état de session.
 * La connexion à la base est héritée de ModelePDO. Les catégories et les écuries ont leurs
 * propres classes (GestionCategorie, GestionEcurie).
 * Aucune lecture de formulaire, redirection ou affichage ici : c'est le rôle des contrôleurs.
 */
class GestionBoutique extends ModelePDO
{
    #region Produits

    /**
     * Tous les produits, avec le libellé de leur catégorie
     *
     * @return array Un objet par produit
     */
    public static function getLesProduits()
    {
        return self::select(
            'SELECT P.*, C.libelle
             FROM produit P
             LEFT JOIN categorie C ON C.id = P.idCategorie'
        );
    }

    /**
     * Un produit d'après son identifiant
     *
     * @param int $idProduit Identifiant du produit
     * @return object|false Le produit, ou false s'il n'existe pas
     */
    public static function getProduitById($idProduit)
    {
        $lignes = self::select(
            'SELECT * FROM produit WHERE id = :idProduit',
            array('idProduit' => $idProduit)
        );
        return $lignes ? $lignes[0] : false;
    }

    /**
     * Ajoute un produit
     *
     * @param string     $nomProduit   Nom
     * @param string     $descProduit  Description
     * @param string     $prixProduit  Prix (ex : "19.99")
     * @param string     $imageProduit Nom du fichier image
     * @param int|string $idCateg      Identifiant de la catégorie
     */
    public static function ajouterProduit($nomProduit, $descProduit, $prixProduit, $imageProduit, $idCateg)
    {
        self::executer(
            'INSERT INTO produit (nom, description, prix, image, idCategorie)
             VALUES (:nom, :description, :prix, :image, :idCateg)',
            array(
                'nom' => $nomProduit, 'description' => $descProduit, 'prix' => $prixProduit,
                'image' => $imageProduit, 'idCateg' => $idCateg
            )
        );
    }

    /**
     * Modifie tous les champs d'un produit
     *
     * @param string     $nomProduit   Nom
     * @param string     $descProduit  Description
     * @param string     $prixProduit  Prix (ex : "19.99")
     * @param string     $imageProduit Nom du fichier image
     * @param int|string $idCateg      Identifiant de la catégorie
     * @param int|string $idProduit    Produit à modifier
     */
    public static function modifierProduit($nomProduit, $descProduit, $prixProduit, $imageProduit, $idCateg, $idProduit)
    {
        self::executer(
            'UPDATE produit
             SET nom = :nom, description = :description, prix = :prix, image = :image, idCategorie = :idCateg
             WHERE id = :idProduit',
            array(
                'nom' => $nomProduit, 'description' => $descProduit, 'prix' => $prixProduit,
                'image' => $imageProduit, 'idCateg' => $idCateg, 'idProduit' => $idProduit
            )
        );
    }

    /**
     * Supprime un produit
     *
     * @param int|string $idProduit Produit à supprimer
     * @throws PDOException si le produit figure dans une commande
     */
    public static function supprimerProduit($idProduit)
    {
        self::executer(
            'DELETE FROM produit WHERE id = :idProduit',
            array('idProduit' => $idProduit)
        );
    }

    #endregion

    #region Administrateurs

    /**
     * Le couple login / mot de passe est-il celui d'un administrateur ?
     *
     * @param string $login Identifiant saisi
     * @param string $passe Mot de passe saisi (en clair)
     * @return bool true si l'utilisateur existe et qu'il est administrateur
     */
    public static function isAdminOK($login, $passe)
    {
        $lignes = self::select(
            'SELECT isAdmin FROM utilisateur WHERE login = :login AND passe = :passe',
            array('login' => $login, 'passe' => sha1($passe))
        );
        return !empty($lignes) && (bool) $lignes[0]->isAdmin;
    }

    #endregion

    #region Gestion des clients (comptes de la boutique)

    /**
     * Un client d'après son identifiant
     *
     * @param int $idClient Identifiant du client
     * @return object|false Le client, ou false s'il n'existe pas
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
     *
     * @param string $pseudo Pseudo recherché
     * @return bool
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
     * L'adresse mail est-elle déjà prise par un AUTRE client ?
     *
     * @param string $email         Adresse recherchée
     * @param int    $idClientExclu Client en cours de modification (0 = aucun)
     * @return bool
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
     *
     * @param string $pseudo     Pseudo choisi
     * @param string $passe      Mot de passe en clair (haché avant l'enregistrement)
     * @param string $nom        Nom
     * @param string $prenom     Prénom
     * @param string $rue        Numéro et rue
     * @param string $codePostal Code postal
     * @param string $ville      Ville
     * @param string $tel        Téléphone (10 chiffres)
     * @param string $email      Adresse mail
     * @return int Identifiant du nouveau client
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
     *
     * @param int    $idClient   Client à modifier
     * @param string $nom        Nom
     * @param string $prenom     Prénom
     * @param string $rue        Numéro et rue
     * @param string $codePostal Code postal
     * @param string $ville      Ville
     * @param string $tel        Téléphone (10 chiffres)
     * @param string $email      Adresse mail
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
     * Vérifie le pseudo et le mot de passe d'un client
     *
     * @param string $pseudo Pseudo saisi
     * @param string $passe  Mot de passe saisi (en clair)
     * @return object|false Le client si c'est bon, sinon false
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

    #region Comptes clients : règles de validation et session

    // Règles de validation (identiques à celles de public/js/client.js)
    const REGEX_PSEUDO = '/^\w{3,15}$/';
    const REGEX_PASSE  = '/^(?=.*[A-Za-z])(?=.*\d).{8,64}$/';
    const REGEX_NOM    = '/^\p{L}[\p{L}\' -]{1,29}$/u';
    const REGEX_PRENOM = '/^\p{L}[\p{L}\' -]{1,49}$/u';
    const REGEX_VILLE  = '/^\p{L}[\p{L}0-9\' .-]{1,99}$/u';
    const REGEX_CP     = '/^\d{5}$/';
    const REGEX_TEL    = '/^0[1-9]\d{8}$/';

    /**
     * Le pseudo respecte-t-il le format attendu ?
     *
     * @param string $pseudo Pseudo à contrôler
     * @return bool
     */
    public static function isPseudoValide($pseudo)
    {
        return preg_match(self::REGEX_PSEUDO, $pseudo) === 1;
    }

    /**
     * Valide les champs d'un client
     *
     * @param array $c           Champs du formulaire
     * @param bool  $inscription true : on contrôle aussi pseudo, mot de passe et conditions
     * @param int   $idClient    Client en cours de modification (pour ne pas se "doublonner" soi-même)
     * @return array Tableau [champ => message d'erreur], vide si tout est valide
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
     * L'exception vient-elle d'un doublon (code MySQL 1062) ? Cela arrive si quelqu'un prend
     * le pseudo ou le mail entre la vérification et l'insertion.
     *
     * @param PDOException $exception Exception attrapée
     * @return bool
     */
    public static function isErreurDoublon($exception)
    {
        return isset($exception->errorInfo[1]) && $exception->errorInfo[1] == 1062;
    }

    /**
     * Un client est-il connecté ?
     *
     * @return bool
     */
    public static function isClientConnecte()
    {
        return isset($_SESSION['id_client']);
    }

    /**
     * Ouvre la session du client. session_regenerate_id() change l'identifiant de session
     * à la connexion : protège contre le vol de session par "fixation".
     *
     * @param int    $idClient Identifiant du client
     * @param string $pseudo   Pseudo du client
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

    #endregion

    #region Panier et commandes (données)

    /**
     * Les produits dont l'identifiant est dans la liste, avec le libellé de leur catégorie
     *
     * @param array $ids Identifiants de produits
     * @return array Un objet par produit trouvé
     */
    public static function getProduitsByIds($ids)
    {
        if (empty($ids))
            return array();
        self::seConnecter();
        // un "?" par identifiant : (?,?,?)
        $marques = implode(',', array_fill(0, count($ids), '?'));
        $requete = self::$pdoCnxBase->prepare(
            'SELECT P.*, C.libelle FROM produit P LEFT JOIN categorie C ON C.id = P.idCategorie WHERE P.id IN (' . $marques . ')'
        );
        $requete->execute(array_values($ids));
        return $requete->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Transforme le panier en lignes affichables. Un produit qui n'existe plus en base
     * est retiré du panier.
     *
     * @return array Objets {produit, qte, sousTotal}
     */
    public static function getLignesPanier()
    {
        $panier   = Panier::getProduits();
        $produits = array();
        foreach (self::getProduitsByIds(array_keys($panier)) as $unProduit)
            $produits[$unProduit->id] = $unProduit;

        $lignes = array();
        foreach ($panier as $idProduit => $qte) {
            if (!isset($produits[$idProduit])) {
                Panier::retirerProduit($idProduit);
                continue;
            }
            $ligne = new stdClass();
            $ligne->produit   = $produits[$idProduit];
            $ligne->qte       = (int) $qte;
            $ligne->sousTotal = $ligne->qte * $produits[$idProduit]->prix;
            $lignes[] = $ligne;
        }
        return $lignes;
    }

    /**
     * Somme des sous-totaux
     *
     * @param array $lignes Lignes du panier ou d'une commande
     * @return float
     */
    public static function getTotalPanier($lignes)
    {
        $total = 0;
        foreach ($lignes as $uneLigne)
            $total += $uneLigne->sousTotal;
        return $total;
    }

    /**
     * Enregistre une commande (table commande + une ligne par produit dans lignedecommande).
     * Tout ou rien : si une insertion échoue, la transaction est annulée.
     *
     * @param int   $idClient Client qui commande
     * @param array $lignes   Lignes du panier
     * @return int Identifiant de la nouvelle commande
     * @throws Exception si l'enregistrement échoue
     */
    public static function enregistrerCommande($idClient, $lignes)
    {
        self::seConnecter();
        $pdo = self::$pdoCnxBase;
        try {
            $pdo->beginTransaction();

            $requete = $pdo->prepare('INSERT INTO commande (`date`, idClient) VALUES (:date, :idClient)');
            $requete->bindValue(':date', date('Y-m-d'), PDO::PARAM_STR);
            $requete->bindValue(':idClient', $idClient, PDO::PARAM_INT);
            $requete->execute();
            $idCommande = (int) $pdo->lastInsertId();

            $requete = $pdo->prepare('INSERT INTO lignedecommande (idCommande, idProduit, quantite) VALUES (:idCommande, :idProduit, :qte)');
            foreach ($lignes as $uneLigne) {
                $requete->bindValue(':idCommande', $idCommande, PDO::PARAM_INT);
                $requete->bindValue(':idProduit', $uneLigne->produit->id, PDO::PARAM_INT);
                $requete->bindValue(':qte', $uneLigne->qte, PDO::PARAM_INT);
                $requete->execute();
            }

            $pdo->commit();
            return $idCommande;
        } catch (Exception $e) {
            if ($pdo->inTransaction())
                $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Une commande, à condition qu'elle appartienne à ce client
     *
     * @param int $idCommande Commande recherchée
     * @param int $idClient   Client connecté
     * @return object|false La commande, ou false
     */
    public static function getCommandeClient($idCommande, $idClient)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare('SELECT * FROM commande WHERE id = :id AND idClient = :idClient');
        $requete->bindValue(':id', $idCommande, PDO::PARAM_INT);
        $requete->bindValue(':idClient', $idClient, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Lignes d'une commande, sous la même forme que celles du panier
     *
     * @param int $idCommande Commande recherchée
     * @return array Objets {produit, qte, sousTotal}
     */
    public static function getLignesCommande($idCommande)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare(
            'SELECT P.*, C.libelle, L.quantite
             FROM lignedecommande L
             INNER JOIN produit P ON P.id = L.idProduit
             LEFT JOIN categorie C ON C.id = P.idCategorie
             WHERE L.idCommande = :idCommande'
        );
        $requete->bindValue(':idCommande', $idCommande, PDO::PARAM_INT);
        $requete->execute();

        $lignes = array();
        foreach ($requete->fetchAll(PDO::FETCH_OBJ) as $unProduit) {
            $ligne = new stdClass();
            $ligne->produit   = $unProduit;
            $ligne->qte       = (int) $unProduit->quantite;
            $ligne->sousTotal = $ligne->qte * $unProduit->prix;
            $lignes[] = $ligne;
        }
        return $lignes;
    }

    /**
     * Historique des commandes d'un client, la plus récente d'abord
     *
     * @param int $idClient Identifiant du client
     * @return array Objets {id, date, nbArticles, total}
     */
    public static function getCommandesClient($idClient)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare(
            'SELECT C.id, C.`date`, SUM(L.quantite) AS nbArticles, SUM(L.quantite * P.prix) AS total
             FROM commande C
             INNER JOIN lignedecommande L ON L.idCommande = C.id
             INNER JOIN produit P ON P.id = L.idProduit
             WHERE C.idClient = :idClient
             GROUP BY C.id, C.`date`
             ORDER BY C.id DESC'
        );
        $requete->bindValue(':idClient', $idClient, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetchAll(PDO::FETCH_OBJ);
    }

    #endregion

    #region Commandes : gestion par l'administrateur

    /**
     * Toutes les commandes avec le client, le nombre d'articles et le total, la plus récente d'abord.
     * LEFT JOIN : une commande sans ligne apparaît quand même.
     *
     * @return array Un objet par commande
     */
    public static function getLesCommandes()
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare(
            'SELECT C.id, C.`date`, C.idClient, CL.nom, CL.prenom, CL.pseudo,
                    COALESCE(SUM(L.quantite), 0) AS nbArticles,
                    COALESCE(SUM(L.quantite * P.prix), 0) AS total
             FROM commande C
             LEFT JOIN client CL ON CL.id = C.idClient
             LEFT JOIN lignedecommande L ON L.idCommande = C.id
             LEFT JOIN produit P ON P.id = L.idProduit
             GROUP BY C.id, C.`date`, C.idClient, CL.nom, CL.prenom, CL.pseudo
             ORDER BY C.id DESC'
        );
        $requete->execute();
        return $requete->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Une commande, quel que soit le client (administration)
     *
     * @param int $idCommande Commande recherchée
     * @return object|false La commande, ou false
     */
    public static function getCommandeById($idCommande)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare('SELECT * FROM commande WHERE id = :id');
        $requete->bindValue(':id', $idCommande, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Change la quantité d'un produit dans une commande
     *
     * @param int $idCommande Commande concernée
     * @param int $idProduit  Produit concerné
     * @param int $qte        Nouvelle quantité
     */
    public static function modifierQteLigneCommande($idCommande, $idProduit, $qte)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare(
            'UPDATE lignedecommande SET quantite = :qte WHERE idCommande = :idCommande AND idProduit = :idProduit'
        );
        $requete->bindValue(':qte', $qte, PDO::PARAM_INT);
        $requete->bindValue(':idCommande', $idCommande, PDO::PARAM_INT);
        $requete->bindValue(':idProduit', $idProduit, PDO::PARAM_INT);
        $requete->execute();
    }

    /**
     * Retire un produit d'une commande
     *
     * @param int $idCommande Commande concernée
     * @param int $idProduit  Produit à retirer
     */
    public static function supprimerLigneCommande($idCommande, $idProduit)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare(
            'DELETE FROM lignedecommande WHERE idCommande = :idCommande AND idProduit = :idProduit'
        );
        $requete->bindValue(':idCommande', $idCommande, PDO::PARAM_INT);
        $requete->bindValue(':idProduit', $idProduit, PDO::PARAM_INT);
        $requete->execute();
    }

    /**
     * Supprime une commande et ses lignes (les lignes d'abord à cause de la clé étrangère).
     * Tout ou rien grâce à la transaction.
     *
     * @param int $idCommande Commande à supprimer
     * @throws Exception si la suppression échoue
     */
    public static function supprimerCommande($idCommande)
    {
        self::seConnecter();
        $pdo = self::$pdoCnxBase;
        try {
            $pdo->beginTransaction();
            foreach (array('DELETE FROM lignedecommande WHERE idCommande = :id',
                           'DELETE FROM commande WHERE id = :id') as $sql) {
                $requete = $pdo->prepare($sql);
                $requete->bindValue(':id', $idCommande, PDO::PARAM_INT);
                $requete->execute();
            }
            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction())
                $pdo->rollBack();
            throw $e;
        }
    }

    #endregion

    #region Fiche produit

    /**
     * Un produit avec le libellé de sa catégorie et le nom de son écurie
     *
     * @param int $idProduit Produit recherché
     * @return object|false Le produit, ou false
     */
    public static function getDetailsProduit($idProduit)
    {
        self::seConnecter();
        $requete = self::$pdoCnxBase->prepare(
            'SELECT P.*, C.libelle, E.nom AS nomEcurie
             FROM produit P
             LEFT JOIN categorie C ON C.id = P.idCategorie
             LEFT JOIN ecurie E ON E.id = P.idEcurie
             WHERE P.id = :id'
        );
        $requete->bindValue(':id', $idProduit, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetch(PDO::FETCH_OBJ);
    }

    #endregion

    #region Session et cookie de connexion automatique de l'admin

    const COOKIE_NOM   = 'login_admin';
    const COOKIE_DUREE = 604800; // 7 jours

    /**
     * Un administrateur est-il connecté ?
     *
     * @return bool
     */
    public static function isAdminConnecte()
    {
        return isset($_SESSION['login_admin']);
    }

    /**
     * Signature infalsifiable (HMAC) : sans la clé secrète, impossible de fabriquer un cookie valide
     *
     * @param string $login      Identifiant de l'administrateur
     * @param int    $expiration Date d'expiration (horodatage)
     * @return string La signature
     */
    private static function signerCookieAdmin($login, $expiration)
    {
        return hash_hmac('sha256', $login . '|' . $expiration, VariablesGlobales::CLE_SECRETE_COOKIE);
    }

    /**
     * Dossier du site, auquel le cookie est limité
     *
     * @return string
     */
    private static function cheminCookie()
    {
        return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
    }

    /**
     * Dépose le cookie de connexion automatique
     *
     * @param string $login Identifiant de l'administrateur
     */
    public static function poserCookieAdmin($login)
    {
        $expiration = time() + self::COOKIE_DUREE;
        $valeur = $login . '|' . $expiration . '|' . self::signerCookieAdmin($login, $expiration);
        // httponly = true : le cookie n'est pas lisible par du JavaScript
        setcookie(self::COOKIE_NOM, $valeur, $expiration, self::cheminCookie(), '', false, true);
    }

    /**
     * Supprime le cookie de connexion automatique
     */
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
}
?>

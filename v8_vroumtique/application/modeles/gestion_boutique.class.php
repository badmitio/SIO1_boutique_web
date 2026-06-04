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
                self::$pdoCnxBase = new PDO(
                    'mysql:host=' . (getenv('MYSQLHOST') ?: MysqlConfig::SERVEUR)
                    . ';port='    . (getenv('MYSQLPORT') ?: '3306')
                    . ';dbname='  . (getenv('MYSQLDATABASE') ?: MysqlConfig::BASE),
                    getenv('MYSQLUSER') ?: MysqlConfig::UTILISATEUR,
                    getenv('MYSQLPASSWORD') ?: MysqlConfig::MOT_DE_PASSE
                );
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

    public static function getLesProduits()
    {
        self::seConnecter();
        self::$requete = "SELECT P.*, C.libelle FROM produit P LEFT JOIN categorie C ON C.id = P.idCategorie LEFT JOIN ecurie E ON E.id = P.idEcurie";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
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
        self::$requete = "SELECT * FROM produit P, categorie C where P.idCategorie = C.id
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
        self::$requete = "SELECT * FROM produit WHERE id = :idProduit";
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
        self::$requete = "insert INTO categorie(libelle) values(:libelle)";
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
     * Supprime un produit par son ID
     */
    public static function supprimerProduit($idProduit)
    {
        self::seConnecter();
        self::$requete = "DELETE FROM produit WHERE id = :idProduit";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('idProduit', $idProduit);
        self::$pdoStResults->execute();
    }

    
    //  Vérifie si l'utilisateur est un administrateur présent dans la base
    //  @param type $login Login de l'utilisateur
    //  @param type $passe Passe de l'utilisateur
    //  @return type Booléen
    public static function isAdminOK($login,$passe) {
    self::seConnecter();
    self::$requete = "SELECT * FROM utilisateur WHERE login=:login and passe=:passe";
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
<?php
/**
 * Classe mère de tous les modèles : connexion unique à la base et exécution des requêtes.
 *
 * Les classes filles (GestionBoutique, GestionCategorie, GestionEcurie) héritent de la connexion
 * et n'ont plus qu'à fournir leur requête SQL (ou l'appel d'une procédure stockée) et ses paramètres.
 * La classe est "abstract" : on ne l'utilise jamais directement.
 */
abstract class ModelePDO
{
    #region Connexion

    /**
     * Connexion à la base, partagée par toutes les classes filles
     * @var PDO|null
     */
    protected static $pdoCnxBase = null;

    /**
     * Ouvre la connexion à la base si ce n'est pas déjà fait
     */
    public static function seConnecter()
    {
        if (!isset(self::$pdoCnxBase)) { //S'il n'y a pas encore eu de connexion
            try {
                self::$pdoCnxBase = new PDO(
                    'mysql:host=' . MysqlConfig::SERVEUR . ';dbname=' . MysqlConfig::BASE,
                    MysqlConfig::UTILISATEUR,
                    MysqlConfig::MOT_DE_PASSE
                );
                self::$pdoCnxBase->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdoCnxBase->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
                self::$pdoCnxBase->query("SET CHARACTER SET utf8");
            } catch (PDOException $e) {
                // Le détail (serveur, utilisateur...) va dans le journal du serveur, jamais à l'écran
                error_log('Connexion à la base impossible : ' . $e->getMessage());
                http_response_code(503);
                // TEMPORAIRE (dépannage de la mise en ligne) : code d'erreur et adresse essayée, à retirer ensuite
                exit('La boutique est momentanément indisponible. Merci de réessayer plus tard.'
                    . ' [code ' . (int) $e->getCode() . ' - serveur ' . htmlspecialchars(MysqlConfig::SERVEUR) . ']');
            }
        }
    }

    #endregion

    #region Exécution des requêtes

    /**
     * Lance une requête de lecture (SELECT ou CALL) et retourne toutes les lignes
     * @param string $requete    Requête SQL avec des marqueurs nommés (:nom)
     * @param array  $parametres Valeurs des marqueurs : ['nom' => valeur]
     * @return array Un objet par ligne
     */
    protected static function select($requete, array $parametres = array())
    {
        $resultats = self::preparerEtExecuter($requete, $parametres);
        $lignes = $resultats->fetchAll();
        $resultats->closeCursor(); // indispensable après un CALL
        return $lignes;
    }

    /**
     * Lance une requête d'écriture (INSERT, UPDATE, DELETE ou CALL)
     * @param string $requete    Requête SQL avec des marqueurs nommés (:nom)
     * @param array  $parametres Valeurs des marqueurs : ['nom' => valeur]
     * @throws PDOException si la base refuse la requête (clé étrangère, doublon...)
     */
    protected static function executer($requete, array $parametres = array())
    {
        self::preparerEtExecuter($requete, $parametres)->closeCursor();
    }

    /**
     * Requête préparée : les valeurs sont envoyées à part, ce qui empêche les injections SQL
     *
     * @param string $requete    Requête SQL avec des marqueurs nommés
     * @param array  $parametres Valeurs des marqueurs
     * @return PDOStatement La requête exécutée
     */
    private static function preparerEtExecuter($requete, array $parametres)
    {
        self::seConnecter();
        $instruction = self::$pdoCnxBase->prepare($requete);
        foreach ($parametres as $nom => $valeur)
            $instruction->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
        $instruction->execute();
        return $instruction;
    }

    #endregion
}
?>

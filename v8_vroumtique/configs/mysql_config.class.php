<?php
class MysqlConfig {
<<<<<<< Updated upstream
    const SERVEUR      = 'localhost';
    const BASE         = 'badoules_boutique';
    const UTILISATEUR  = 'root';
    const MOT_DE_PASSE = '';

    public static function serveur()    { return getenv('MYSQLHOST')     ?: self::SERVEUR; }
    public static function base()       { return getenv('MYSQLDATABASE') ?: self::BASE; }
    public static function utilisateur(){ return getenv('MYSQLUSER')     ?: self::UTILISATEUR; }
    public static function motDePasse() { return getenv('MYSQLPASSWORD') ?: self::MOT_DE_PASSE; }
=======
    const SERVEUR      = "localhost";
    const BASE         = 'badoules_boutique';
    const UTILISATEUR  = 'root';
    const MOT_DE_PASSE = '';  
>>>>>>> Stashed changes
}
?>

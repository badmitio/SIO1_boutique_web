<!DOCTYPE html>
<html lang="fr">
    <head>        
        <title>Vroumtique — Le meilleur de la F1, livré chez toi</title>
        <meta http-equiv="Content-Language" content="fr">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <link href="<?php echo Chemins::STYLES . 'style.css'; ?>" rel="stylesheet" type="text/css">
        <link href="<?php echo Chemins::STYLES . 'styleform.css'; ?>" rel="stylesheet" type="text/css">
        <link rel="shortcut icon" type="image/jpeg" href="<?php echo Chemins::IMAGES . 'ziknco_titre.jpg'; ?>" />
        <!-- Three.js r128 (chargé une seule fois pour les 2 viewers 3D) -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
        <script src="<?php echo Chemins::JS . 'admin.js'; ?>" defer></script>
        <script src="<?php echo Chemins::JS . 'client.js'; ?>" defer></script>
        <!--[if lt IE 9]>
        <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
        <![endif]-->
    </head>
    <body>
        <header>
            <a href="index.php">
                <img src="<?php echo Chemins::IMAGES . 'F1.png'; ?>" alt="Vroumtique" title="Revenir à l'accueil"/>
            </a>
            <h1>la Vroumtique</h1>
            <nav id="menu_haut">
                <ul>
                    <li><a href="index.php">🏠 Accueil</a></li>
                    <li><a href="#">🛒 Mon panier</a></li>
                    <li><a href="#">📡 Nous contacter</a></li>
                    <?php if (isset($_SESSION['id_client'])) : ?>
                        <li><a href="index.php?controleur=Client&action=afficherCompte" title="Mon compte">👤 <?php echo htmlspecialchars($_SESSION['pseudo_client']); ?></a></li>
                        <li><a href="index.php?controleur=Client&action=seDeconnecter">🚪 Quitter</a></li>
                    <?php else : ?>
                        <li><a href="index.php?controleur=Client&action=afficherConnexion">🔑 Connexion</a></li>
                        <li><a href="index.php?controleur=Client&action=afficherInscription">📝 Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>

        <div id="page-wrapper">
            <div id="sidebar-gauche">

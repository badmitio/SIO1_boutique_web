<section>
    <div class="titre">
        Administration du site (Accès réservé)<br/>
        - Bonjour <?php echo htmlspecialchars($_SESSION['login_admin']); ?> -
    </div>

    <a href="index.php?controleur=Admin&action=afficherGestionCategories">📁 Gestion des catégories</a><br/>
    <a href="index.php?controleur=Admin&action=afficherGestionEcuries">🏎 Gestion des écuries</a><br/>
    <a href="index.php?controleur=Admin&action=afficherGestionProduits">🛒 Gestion des produits</a><br/>
    <a href="index.php?controleur=Admin&action=afficherGestionCommandes">📦 Gestion des commandes</a><br/>
    <p>
        <a href="index.php?controleur=Admin&action=seDeconnecter">🚪 Déconnexion (<?php echo htmlspecialchars($_SESSION['login_admin']); ?>)</a>
    </p>
</section>

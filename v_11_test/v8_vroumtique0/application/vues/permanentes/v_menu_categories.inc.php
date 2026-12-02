<nav id="menu_gauche">
    <h1>🔍 Explorer</h1>
    <ul>
        <?php foreach (VariablesGlobales::$lesCategories as $uneCategorie) : ?>
            <li>
                <a href="index.php?controleur=Produit&action=afficher&categorie=<?php echo urlencode($uneCategorie->libelle); ?>">
                    <?php echo htmlspecialchars($uneCategorie->libelle); ?>
                    <span class="nb-produits">(<?php echo $uneCategorie->nbProduits; ?>)</span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>

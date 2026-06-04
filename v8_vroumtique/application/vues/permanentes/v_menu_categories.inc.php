<nav id="menu_gauche">
    <h1>🔍 Explorer</h1>
    <ul>
        <?php foreach (VariablesGlobales::$lesCategories as $uneCategorie) : ?>
            <li>
                <a href="index.php?controleur=produit&action=afficher&Categorie=<?php echo urlencode($uneCategorie->libelle); ?>">
                    <?php echo htmlspecialchars($uneCategorie->libelle); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>

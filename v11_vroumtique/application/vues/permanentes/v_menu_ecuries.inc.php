<nav id="menu_ecuries">
    <h1>🏎 Écuries</h1>
    <ul>
        <?php foreach (VariablesGlobales::$lesEcuries as $uneEcurie) : ?>
            <li>
                <a href="index.php?controleur=Ecurie&action=afficher&ecurie=<?php echo urlencode($uneEcurie->nom); ?>">
                    <?php echo htmlspecialchars($uneEcurie->nom); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>

<nav id="menu_ecuries">
    <h1>🏎 Écuries</h1>
    <ul>
        <?php foreach (VariablesGlobales::$lesEcuries as $uneEcurie) : ?>
            <li>
                <a href="index.php?controleur=Ecurie&action=afficher&ecurie=<?php echo urlencode($uneEcurie->nom); ?>">
                    <?php echo htmlspecialchars($uneEcurie->nom); ?>
                    <span class="nb-produits">(<?php echo $uneEcurie->nbProduits; ?>)</span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>

<style>
#menu_ecuries {
    width: 210px;
    flex-shrink: 0;
    max-height: 70vh;
    overflow-y: auto;
    overflow-x: hidden;
    border: 1px solid rgba(225, 6, 0, 0.3);
    border-top: 3px solid var(--f1-red);
    background-color: var(--f1-carbon);
    border-radius: 0 0 16px 16px;
    position: sticky;
    top: 20px;
    margin-left: 10px;
}

#menu_ecuries h1 {
    text-align: center;
    color: var(--f1-white);
    background-color: var(--f1-red);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 900;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    padding: 10px 0;
    margin: 0;
}

#menu_ecuries ul {
    list-style: none;
    padding: 10px 8px;
    margin: 0;
}

#menu_ecuries ul li a {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 7px 10px;
    color: var(--f1-silver);
    text-decoration: none;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.88rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 10px;
    margin-bottom: 3px;
    transition: background 0.15s, color 0.15s;
}

#menu_ecuries ul li a:hover {
    background: rgba(225, 6, 0, 0.18);
    color: var(--f1-white);
}

#menu_ecuries ul li a.active {
    background: rgba(225, 6, 0, 0.25);
    color: var(--f1-white);
}

.ecurie-logo {
    width: 24px;
    height: 24px;
    object-fit: contain;
    flex-shrink: 0;
    filter: brightness(0) invert(1);
    opacity: 0.7;
    transition: opacity 0.15s;
}

#menu_ecuries ul li a:hover .ecurie-logo {
    opacity: 1;
}
</style>

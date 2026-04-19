<section id="produits-ecurie">

    <div class="section-titre">
        <span class="section-picto">🏎</span>
        <?php echo htmlspecialchars(VariablesGlobales::$nomEcurie); ?>
    </div>

    <?php if (count(VariablesGlobales::$lesProduits) == 0) : ?>
        <p class="aucun-produit">Aucun produit disponible pour cette écurie.</p>
    <?php else : ?>
        <div id="grille-produits">
            <?php foreach (VariablesGlobales::$lesProduits as $unProduit) : ?>
                <article class="carte-produit">
                    <?php
                        $dossier = !empty($unProduit->libelle)
                            ? str_replace(' ', '%20', strtolower($unProduit->libelle)) . '/'
                            : '';
                    ?>
                    <img src="<?php echo Chemins::IMAGES_PRODUITS . $dossier . str_replace(' ', '%20', $unProduit->image); ?>"
                         alt="<?php echo htmlspecialchars($unProduit->nom); ?>" />
                    <div class="carte-infos">
                        <h3><?php echo htmlspecialchars($unProduit->nom); ?></h3>
                        <p class="carte-desc"><?php echo htmlspecialchars($unProduit->description); ?></p>
                        <span class="carte-prix"><?php echo number_format($unProduit->prix, 2, ',', ' '); ?> €</span>
                        <a class="carte-btn"
                           href="index.php?controleur=Panier&action=ajouter&idProduit=<?php echo $unProduit->id; ?>">
                            🛒 Ajouter au panier
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

<style>
.section-titre {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 900;
    font-size: 1.8rem;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: var(--f1-white);
    border-bottom: 3px solid var(--f1-red);
    padding-bottom: 12px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-picto { font-size: 1.4rem; }

.aucun-produit {
    color: var(--f1-silver);
    font-style: italic;
    text-align: center;
    padding: 40px 0;
}

/* Réutilise les styles de cartes définis dans v_accueil.inc.php */
#grille-produits {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
    gap: 16px;
}

.carte-produit {
    background: #252535;
    border: 1px solid rgba(225, 6, 0, 0.2);
    border-top: 3px solid #E10600;
    border-radius: 0 0 16px 16px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: border-color 0.2s, transform 0.2s;
    margin: 0;
    padding: 0;
}

.carte-produit:hover {
    border-color: rgba(225, 6, 0, 0.7);
    transform: translateY(-4px);
}

.carte-produit img {
    width: 100%;
    height: 130px;
    object-fit: cover;
    display: block;
    padding: 0;
}

.carte-infos {
    padding: 12px 14px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex: 1;
}

.carte-infos h3 {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #F5F5F5;
    margin: 0;
}

.carte-desc {
    font-size: 0.78rem;
    color: #C0C0C0;
    margin: 0;
    line-height: 1.4;
    flex: 1;
}

.carte-prix {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 900;
    font-size: 1.15rem;
    color: #FF8000;
    letter-spacing: 1px;
}

.carte-btn {
    display: block;
    margin-top: 8px;
    padding: 7px 12px;
    background: #E10600;
    color: #F5F5F5 !important;
    text-decoration: none;
    text-align: center;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 999px;
    transition: background 0.2s;
}

.carte-btn:hover {
    background: #C00500;
    color: #F5F5F5 !important;
}
</style>

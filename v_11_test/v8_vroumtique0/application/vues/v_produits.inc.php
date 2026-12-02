<section id="produits">

    <div class="section-titre">
        <span class="section-picto">🔍</span>
        <?php echo htmlspecialchars(VariablesGlobales::$libelleCategorie); ?>
    </div>

    <?php if (count(VariablesGlobales::$lesProduits) == 0) : ?>
        <p class="aucun-produit">Aucun produit dans cette catégorie.</p>
    <?php else : ?>
        <div class="liste-produits">
            <?php foreach (VariablesGlobales::$lesProduits as $unProduit) : ?>
                <article class="card-produit-h">
                    <div class="card-h-infos">
                        <h2><?php echo htmlspecialchars($unProduit->nom); ?></h2>
                        <p class="card-h-desc"><?php echo htmlspecialchars($unProduit->description); ?></p>
                        <span class="card-h-prix"><?php echo number_format($unProduit->prix, 2, ',', ' '); ?> €</span>
                        <span class="stock <?php echo $unProduit->qteStock > 0 ? 'stock-ok' : 'stock-rupture'; ?>"><?php echo $unProduit->qteStock > 0 ? '✔ En stock (' . $unProduit->qteStock . ')' : '✖ Rupture de stock'; ?></span>
                        <a class="carte-btn"
                           href="index.php?controleur=Panier&action=ajouter&idProduit=<?php echo $unProduit->id; ?>">
                            🛒 Ajouter au panier
                        </a>
                    </div>
                    <div class="card-h-img">
                        <img src="<?php echo Chemins::IMAGES_PRODUITS
                            . str_replace(' ', '%20', strtolower(VariablesGlobales::$libelleCategorie))
                            . '/' . str_replace(' ', '%20', $unProduit->image); ?>"
                             alt="<?php echo htmlspecialchars($unProduit->nom); ?>" />
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

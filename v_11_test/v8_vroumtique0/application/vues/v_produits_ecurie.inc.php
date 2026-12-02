<section id="produits-ecurie">

    <div class="section-titre">
        <span class="section-picto">🏎</span>
        <?php echo htmlspecialchars(VariablesGlobales::$nomEcurie); ?>
    </div>

    <?php if (count(VariablesGlobales::$lesProduits) == 0) : ?>
        <p class="aucun-produit">Aucun produit disponible pour cette écurie.</p>
    <?php else : ?>
        <div class="liste-produits">
            <?php foreach (VariablesGlobales::$lesProduits as $unProduit) : ?>
                <article class="card-produit-h">
                    <div class="card-h-infos">
                        <?php if (!empty($unProduit->libelle)) : ?>
                            <span class="card-h-badge"><?php echo htmlspecialchars($unProduit->libelle); ?></span>
                        <?php endif; ?>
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
                        <?php
                            $dossier = !empty($unProduit->libelle)
                                ? str_replace(' ', '%20', strtolower($unProduit->libelle)) . '/'
                                : '';
                        ?>
                        <img src="<?php echo Chemins::IMAGES_PRODUITS . $dossier . str_replace(' ', '%20', $unProduit->image); ?>"
                             alt="<?php echo htmlspecialchars($unProduit->nom); ?>" />
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

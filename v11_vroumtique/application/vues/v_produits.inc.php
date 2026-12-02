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
                <?php $urlFiche = 'index.php?controleur=Produit&action=afficherDetail&idProduit=' . (int) $unProduit->id; ?>
                <article class="card-produit-h">
                    <div class="card-h-infos">
                        <h2><a class="lien-fiche" href="<?php echo $urlFiche; ?>"><?php echo htmlspecialchars($unProduit->nom); ?></a></h2>
                        <p class="card-h-desc"><?php echo htmlspecialchars($unProduit->description); ?></p>
                        <span class="card-h-prix"><?php echo number_format($unProduit->prix, 2, ',', ' '); ?> €</span>
                        <a class="carte-btn" href="<?php echo $urlFiche; ?>">🔍 Voir le produit</a>
                    </div>
                    <div class="card-h-img">
                        <a class="lien-fiche" href="<?php echo $urlFiche; ?>" title="Voir le produit">
                            <img src="<?php echo Chemins::IMAGES_PRODUITS
                                . str_replace(' ', '%20', strtolower(VariablesGlobales::$libelleCategorie))
                                . '/' . str_replace(' ', '%20', $unProduit->image); ?>"
                                 alt="<?php echo htmlspecialchars($unProduit->nom); ?>" />
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

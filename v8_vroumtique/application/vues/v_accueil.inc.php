<section id="accueil">

    <h1 id="accueil-accroche">
        Découvre une sélection pensée pour les vrais passionnés de F1 — le meilleur de la course, livré chez toi.
    </h1>

    <div id="grille-produits">
        <?php foreach (VariablesGlobales::$lesProduits as $unProduit) : ?>
            <article class="carte-produit">
                <img src="<?php echo Chemins::IMAGES_PRODUITS . str_replace(' ', '%20', strtolower($unProduit->libelle)) . '/' . str_replace(' ', '%20', $unProduit->image); ?>"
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
            </article>
</section>

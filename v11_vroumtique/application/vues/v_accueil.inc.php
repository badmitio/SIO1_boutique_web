<section id="accueil">

    <h1 id="accueil-accroche">
        Découvre une sélection pensée pour les vrais passionnés de F1 — le meilleur de la course, livré chez toi.
    </h1>

    <div id="grille-produits">
        <?php foreach (VariablesGlobales::$lesProduits as $unProduit) : ?>
            <article class="carte-produit">
                <?php
                    // Le dossier d'images est en minuscule (ex : "casque") : sous Linux la casse compte
                    $dossier = !empty($unProduit->libelle)
                        ? str_replace(' ', '%20', strtolower($unProduit->libelle)) . '/'
                        : '';
                ?>
                <?php $urlFiche = 'index.php?controleur=Produit&action=afficherDetail&idProduit=' . (int) $unProduit->id; ?>
                <a class="lien-fiche" href="<?php echo $urlFiche; ?>" title="Voir le produit">
                    <img src="<?php echo Chemins::IMAGES_PRODUITS . $dossier . str_replace(' ', '%20', $unProduit->image); ?>"
                         alt="<?php echo htmlspecialchars($unProduit->nom); ?>" />
                </a>
                <div class="carte-infos">
                    <h3><a class="lien-fiche" href="<?php echo $urlFiche; ?>"><?php echo htmlspecialchars($unProduit->nom); ?></a></h3>
                    <p class="carte-desc"><?php echo htmlspecialchars($unProduit->description); ?></p>
                    <span class="carte-prix"><?php echo number_format($unProduit->prix, 2, ',', ' '); ?> €</span>
                    <a class="carte-btn" href="<?php echo $urlFiche; ?>">🔍 Voir le produit</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

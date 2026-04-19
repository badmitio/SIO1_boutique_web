<section id="produits">
    <h1>Produits - <?php echo VariablesGlobales::$libelleCategorie; ?></h1>

    <?php
   
    if (count(VariablesGlobales::$lesProduits) == 0) {
        echo "<p>Aucun produit dans cette catégorie.</p>";
    } else {
        foreach (VariablesGlobales::$lesProduits as $unProduit) {
    ?>
            <article class="produit">
                <h2><?php echo $unProduit->nom; ?></h2>

                <p>
                    <img src="public/images/produits/<?php echo strtolower(VariablesGlobales::$libelleCategorie); ?>/<?php echo $unProduit->image; ?>"
                    alt="<?php echo $unProduit->nom; ?>">
                </p>

                <p><?php echo $unProduit->description; ?></p>
                <p>Prix : <?php echo $unProduit->prix; ?> €</p>
            </article>
            <hr>
    <?php
        }
    }
    ?>
</section>
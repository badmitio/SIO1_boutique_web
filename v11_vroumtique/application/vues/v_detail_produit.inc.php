<?php
$produit = VariablesGlobales::$leProduit;

// Le dossier d'images porte le nom de la catégorie en minuscules (ex : "casque")
$cheminImage = '';
if (!empty($produit->image)) {
    $dossier = !empty($produit->libelle) ? str_replace(' ', '%20', strtolower($produit->libelle)) . '/' : '';
    $cheminImage = Chemins::IMAGES_PRODUITS . $dossier . str_replace(' ', '%20', $produit->image);
}
?>
<section class="fiche-produit">

    <p class="fiche-retour"><a class="lien-simple" href="index.php">&larr; Retour à la boutique</a></p>

    <div class="fiche">
        <div class="fiche-visuel">
            <!-- Zone de zoom : une loupe suit la souris, l'agrandissement s'affiche à droite (public/js/zoom.js) -->
            <div class="zoom-zone" id="zoomZone">
                <?php if ($cheminImage !== '') : ?>
                    <img id="zoomImage" src="<?php echo htmlspecialchars($cheminImage); ?>"
                         alt="<?php echo htmlspecialchars($produit->nom); ?>" />
                <?php endif; ?>
                <p class="zoom-absente">Image non disponible</p>
                <div class="zoom-loupe" id="zoomLoupe" aria-hidden="true"></div>
            </div>
            <div class="zoom-resultat" id="zoomResultat" aria-hidden="true"></div>
            <p class="zoom-aide">
                <span class="aide-souris">Survolez l'image pour zoomer, cliquez pour l'agrandir.</span>
                <span class="aide-tactile">Touchez l'image pour l'agrandir, puis touchez-la encore pour zoomer.</span>
            </p>
        </div>

        <div class="fiche-infos">
            <h2><?php echo htmlspecialchars($produit->nom); ?></h2>

            <p class="fiche-etiquettes">
                <?php if (!empty($produit->libelle)) : ?>
                    <span class="card-h-badge"><?php echo htmlspecialchars($produit->libelle); ?></span>
                <?php endif; ?>
                <?php if (!empty($produit->nomEcurie)) : ?>
                    <span class="card-h-badge"><?php echo htmlspecialchars($produit->nomEcurie); ?></span>
                <?php endif; ?>
            </p>

            <p class="fiche-prix"><?php echo number_format($produit->prix, 2, ',', ' '); ?> €</p>
            <p class="fiche-description"><?php echo htmlspecialchars($produit->description ?? ''); ?></p>

            <form class="fiche-achat" method="post" action="index.php?controleur=Panier&action=ajouter">
                <input type="hidden" name="idProduit" value="<?php echo (int) $produit->id; ?>" />
                <label for="qte">Quantité :</label>
                <input type="number" name="qte" id="qte" value="1" min="1" max="99" step="1" />
                <button type="submit" class="carte-btn panier-btn">🛒 Ajouter au panier</button>
            </form>
        </div>
    </div>
</section>

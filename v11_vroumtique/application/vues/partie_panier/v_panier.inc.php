<?php
$lignes = VariablesGlobales::$lignesPanier;
?>
<section class="panier">
    <div class="titre">Mon panier</div>

    <?php if (count($lignes) == 0) : ?>
        <p class="aucun-produit">Votre panier est vide.</p>
        <a class="carte-btn panier-btn" href="index.php">&larr; Découvrir les produits</a>
    <?php else : ?>
        <div class="table-scroll">
        <table class="table-panier">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Retirer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($lignes as $uneLigne) : ?>
                <?php $unProduit = $uneLigne->produit; ?>
                <tr>
                    <td class="panier-produit">
                        <?php if (!empty($unProduit->libelle) && !empty($unProduit->image)) : ?>
                            <img src="<?php echo Chemins::IMAGES_PRODUITS
                                . str_replace(' ', '%20', strtolower($unProduit->libelle))
                                . '/' . str_replace(' ', '%20', $unProduit->image); ?>"
                                 alt="" onerror="this.style.display='none'" />
                        <?php endif; ?>
                        <span><?php echo htmlspecialchars($unProduit->nom); ?></span>
                    </td>
                    <td><?php echo number_format($unProduit->prix, 2, ',', ' '); ?> €</td>
                    <td>
                        <form class="form-qte" method="post" action="index.php?controleur=Panier&action=modifierQte">
                            <input type="hidden" name="idProduit" value="<?php echo $unProduit->id; ?>" />
                            <input type="number" name="qte" value="<?php echo $uneLigne->qte; ?>"
                                   min="0" max="99" step="1"
                                   aria-label="Quantité de <?php echo htmlspecialchars($unProduit->nom); ?>" />
                            <input type="submit" value="OK" title="Mettre à jour la quantité" />
                        </form>
                    </td>
                    <td class="panier-sous-total"><?php echo number_format($uneLigne->sousTotal, 2, ',', ' '); ?> €</td>
                    <td>
                        <a href="index.php?controleur=Panier&action=retirer&idProduit=<?php echo $unProduit->id; ?>"
                           data-confirm="<?php echo htmlspecialchars('Retirer « ' . $unProduit->nom . ' » du panier ?', ENT_QUOTES); ?>"
                           title="Retirer du panier">&#10006;</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="panier-total-label">Total</td>
                    <td colspan="2" class="panier-total"><?php echo number_format(VariablesGlobales::$totalPanier, 2, ',', ' '); ?> €</td>
                </tr>
            </tfoot>
        </table>
        </div>

        <div class="panier-actions">
            <a class="panier-lien" href="index.php">&larr; Continuer mes achats</a>
            <a class="panier-lien"
               href="index.php?controleur=Panier&action=vider"
               data-confirm="Vider tout le panier ?">🗑 Vider le panier</a>

            <form class="form-commande" method="post" action="index.php?controleur=Panier&action=commander">
                <button type="submit" class="carte-btn panier-btn">✔ Valider ma commande</button>
            </form>
        </div>

        <?php if (!isset($_SESSION['id_client'])) : ?>
            <p class="panier-info">Pour valider votre commande, vous devrez vous
                <a href="index.php?controleur=Client&action=afficherConnexion">connecter</a> ou
                <a href="index.php?controleur=Client&action=afficherInscription">créer un compte</a>.
                Votre panier est conservé.</p>
        <?php endif; ?>
    <?php endif; ?>
</section>

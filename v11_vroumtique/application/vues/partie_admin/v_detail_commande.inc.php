<?php
$commande = VariablesGlobales::$laCommande;
$client   = VariablesGlobales::$leClient;
$lignes   = VariablesGlobales::$lignesPanier;
?>
<section>
    <div class="titre">
        Commande n° <?php echo (int) $commande->id; ?><br/>
        <small>- du <?php echo htmlspecialchars($commande->date ?? ''); ?> -</small>
    </div>

    <p><a href="index.php?controleur=Admin&action=afficherGestionCommandes">&larr; Retour aux commandes</a></p>

    <?php require Chemins::VUES_ADMIN . 'v_message_admin.inc.php'; ?>

    <fieldset>
        <legend>Client</legend>
        <?php if (!$client) : ?>
            <p class="panier-info">Client introuvable.</p>
        <?php else : ?>
            <p class="panier-info">
                <strong><?php echo htmlspecialchars($client->prenom . ' ' . $client->nom); ?></strong>
                <?php if (!empty($client->pseudo)) : ?>(<?php echo htmlspecialchars($client->pseudo); ?>)<?php endif; ?><br/>
                <?php echo htmlspecialchars($client->rue . ', ' . $client->codePostal . ' ' . $client->ville); ?><br/>
                <?php echo htmlspecialchars($client->email . ' — ' . $client->tel); ?>
            </p>
        <?php endif; ?>
    </fieldset>

    <fieldset>
        <legend>Produits commandés</legend>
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
                    <td class="panier-produit"><span><?php echo htmlspecialchars($unProduit->nom); ?></span></td>
                    <td><?php echo number_format($unProduit->prix, 2, ',', ' '); ?> €</td>
                    <td>
                        <form class="form-qte" method="post" action="index.php?controleur=Admin&action=modifierLigneCommande">
                            <input type="hidden" name="idCommande" value="<?php echo (int) $commande->id; ?>" />
                            <input type="hidden" name="idProduit" value="<?php echo (int) $unProduit->id; ?>" />
                            <input type="number" name="qte" value="<?php echo (int) $uneLigne->qte; ?>" min="1" max="99" step="1"
                                   aria-label="Quantité de <?php echo htmlspecialchars($unProduit->nom); ?>" />
                            <input type="submit" value="OK" title="Modifier la quantité" />
                        </form>
                    </td>
                    <td class="panier-sous-total"><?php echo number_format($uneLigne->sousTotal, 2, ',', ' '); ?> €</td>
                    <td>
                        <a href="index.php?controleur=Admin&action=supprimerLigneCommande&idCommande=<?php echo (int) $commande->id; ?>&idProduit=<?php echo (int) $unProduit->id; ?>"
                           data-confirm="<?php echo htmlspecialchars(
                               'Retirer « ' . $unProduit->nom . ' » de la commande ?'
                               . (count($lignes) == 1 ? ' La commande sera supprimée.' : ''), ENT_QUOTES); ?>"
                           title="Retirer le produit">&#10006;</a>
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
    </fieldset>

    <p>
        <a href="index.php?controleur=Admin&action=supprimerCommande&idCommande=<?php echo (int) $commande->id; ?>"
           data-confirm="Supprimer définitivement la commande n° <?php echo (int) $commande->id; ?> ?">&#10006; Supprimer la commande</a>
    </p>
</section>

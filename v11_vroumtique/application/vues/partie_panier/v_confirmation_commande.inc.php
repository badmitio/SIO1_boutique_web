<?php
$commande = VariablesGlobales::$laCommande;
$client   = VariablesGlobales::$leClient;
$lignes   = VariablesGlobales::$lignesPanier;
?>
<section class="panier">
    <div class="titre">Commande validée</div>

    <p class="message message-ok">Merci <?php echo htmlspecialchars($client->prenom); ?> ! Votre commande n° <?php echo (int) $commande->id; ?>
        du <?php echo htmlspecialchars($commande->date); ?> a bien été enregistrée.</p>

    <div class="table-scroll">
    <table class="table-panier">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($lignes as $uneLigne) : ?>
            <tr>
                <td class="panier-produit"><span><?php echo htmlspecialchars($uneLigne->produit->nom); ?></span></td>
                <td><?php echo number_format($uneLigne->produit->prix, 2, ',', ' '); ?> €</td>
                <td><?php echo $uneLigne->qte; ?></td>
                <td class="panier-sous-total"><?php echo number_format($uneLigne->sousTotal, 2, ',', ' '); ?> €</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="panier-total-label">Total</td>
                <td class="panier-total"><?php echo number_format(VariablesGlobales::$totalPanier, 2, ',', ' '); ?> €</td>
            </tr>
        </tfoot>
    </table>
    </div>

    <p class="panier-info">
        <strong>Livraison à :</strong>
        <?php echo htmlspecialchars($client->prenom . ' ' . $client->nom); ?>,
        <?php echo htmlspecialchars($client->rue); ?>,
        <?php echo htmlspecialchars($client->codePostal . ' ' . $client->ville); ?>
    </p>

    <div class="panier-actions">
        <a class="panier-lien" href="index.php">&larr; Retour à la boutique</a>
        <a class="panier-lien" href="index.php?controleur=Client&action=afficherCommandes">📦 Mes commandes</a>
    </div>
</section>

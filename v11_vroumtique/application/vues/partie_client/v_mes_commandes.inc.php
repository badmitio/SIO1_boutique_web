<section>
    <div class="titre">Mes commandes</div>

    <?php if (count(VariablesGlobales::$lesCommandes) == 0) : ?>
        <p class="aucun-produit">Vous n'avez pas encore passé de commande.</p>
    <?php else : ?>
        <div class="table-scroll">
        <table class="table-panier">
            <thead>
                <tr><th>N°</th><th>Date</th><th>Articles</th><th>Total</th><th>Détail</th></tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesCommandes as $uneCommande) : ?>
                <tr>
                    <td><?php echo (int) $uneCommande->id; ?></td>
                    <td><?php echo htmlspecialchars($uneCommande->date); ?></td>
                    <td><?php echo (int) $uneCommande->nbArticles; ?></td>
                    <td class="panier-sous-total"><?php echo number_format($uneCommande->total, 2, ',', ' '); ?> €</td>
                    <td><a href="index.php?controleur=Panier&action=afficherConfirmation&idCommande=<?php echo (int) $uneCommande->id; ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>

    <p><a href="index.php?controleur=Client&action=afficherCompte">&larr; Retour à mon compte</a></p>
</section>

<section>
    <div class="titre">
        Gestion des commandes<br/>
        <small>- Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> -</small>
    </div>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>

    <?php require Chemins::VUES_ADMIN . 'v_message_admin.inc.php'; ?>

    <fieldset>
        <legend>Liste des commandes (<?php echo count(VariablesGlobales::$lesCommandes); ?>)</legend>

        <?php if (count(VariablesGlobales::$lesCommandes) == 0) : ?>
            <p class="aucun-produit">Aucune commande pour le moment.</p>
        <?php else : ?>
            <div class="table-scroll">
            <table class="table-panier">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Articles</th>
                        <th>Total</th>
                        <th>Détail</th>
                        <th>Supprimer</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach (VariablesGlobales::$lesCommandes as $uneCommande) : ?>
                    <tr>
                        <td><?php echo (int) $uneCommande->id; ?></td>
                        <td><?php echo htmlspecialchars($uneCommande->date ?? ''); ?></td>
                        <td>
                            <?php echo htmlspecialchars(trim(($uneCommande->prenom ?? '') . ' ' . ($uneCommande->nom ?? ''))); ?>
                            <?php if (!empty($uneCommande->pseudo)) : ?>
                                <br/><small><?php echo htmlspecialchars($uneCommande->pseudo); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo (int) $uneCommande->nbArticles; ?></td>
                        <td class="panier-sous-total"><?php echo number_format($uneCommande->total, 2, ',', ' '); ?> €</td>
                        <td><a href="index.php?controleur=Admin&action=afficherDetailCommande&idCommande=<?php echo (int) $uneCommande->id; ?>">Voir</a></td>
                        <td>
                            <a href="index.php?controleur=Admin&action=supprimerCommande&idCommande=<?php echo (int) $uneCommande->id; ?>"
                               data-confirm="Supprimer définitivement la commande n° <?php echo (int) $uneCommande->id; ?> ?"
                               title="Supprimer la commande">&#10006;</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </fieldset>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>
</section>

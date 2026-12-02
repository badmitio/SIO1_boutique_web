<section>
    <div class="titre">
        Gestion des catégories<br/>
        <small>- Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> -</small>
    </div>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>

    <?php require Chemins::VUES_ADMIN . 'v_message_admin.inc.php'; ?>

    <!-- Formulaire d'ajout -->
    <fieldset>
        <legend>Ajouter une catégorie</legend>
        <form method="post" action="index.php?controleur=Admin&action=ajouterCategorie">
            <label for="libelleCateg">Libellé :</label>
            <input type="text" name="libelleCateg" id="libelleCateg" placeholder="Ex : Classique" required />
            <br/>
            <input type="submit" value="Ajouter" />
        </form>
    </fieldset>

    <!-- Liste des catégories existantes -->
    <fieldset>
        <legend>Liste des catégories</legend>
        <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Libellé</th>
                    <th>Modifier</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesCategories as $uneCateg) : ?>
                <tr>
                    <td><?php echo $uneCateg->id; ?></td>
                    <td><?php echo htmlspecialchars($uneCateg->libelle); ?></td>

                    <!-- Formulaire de modification inline -->
                    <td>
                        <form method="post" action="index.php?controleur=Admin&action=modifierCategorie">
                            <input type="hidden" name="idCateg" value="<?php echo $uneCateg->id; ?>" />
                            <input type="text" name="libelleCateg" value="<?php echo htmlspecialchars($uneCateg->libelle); ?>" class="saisie-libelle" />
                            <input type="submit" value="OK" class="bouton-ok" />
                        </form>
                    </td>

                    <!-- Lien de suppression avec confirmation JS -->
                    <td>
                        <a href="index.php?controleur=Admin&action=supprimerCategorie&idCateg=<?php echo $uneCateg->id; ?>"
                           data-confirm="<?php echo htmlspecialchars('Supprimer la catégorie « ' . $uneCateg->libelle . ' » ?', ENT_QUOTES); ?>">
                            &#10006; Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </fieldset>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>
</section>

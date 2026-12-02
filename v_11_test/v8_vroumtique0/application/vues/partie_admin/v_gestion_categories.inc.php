<section>
    <div class="titre">
        Gestion des catégories<br/>
        <small style="font-size:16px;">- Connecté : <?php echo $_SESSION['login_admin']; ?> -</small>
    </div>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>

    <?php if (VariablesGlobales::$erreurAdmin !== '') : ?>
        <p class="message message-erreur"><?php echo htmlspecialchars(VariablesGlobales::$erreurAdmin); ?></p>
    <?php endif; ?>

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
        <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
            <thead style="background-color:#34393E; color:white;">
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
                            <input type="text" name="libelleCateg" value="<?php echo htmlspecialchars($uneCateg->libelle); ?>" style="width:120px;" />
                            <input type="submit" value="OK" style="width:40px; margin-bottom:0;" />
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
    </fieldset>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>
</section>

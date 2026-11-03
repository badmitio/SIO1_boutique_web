<section>
    <div class="titre">
        Gestion des produits<br/>
        <small style="font-size:16px;">- Connecté : <?php echo $_SESSION['login_admin']; ?> -</small>
    </div>

    <!-- Formulaire d'ajout -->
    <fieldset>
        <legend>Ajouter un produit</legend>
        <form method="post" action="index.php?controleur=Admin&action=ajouterProduit">
            <label for="nomProduit">Nom :</label>
            <input type="text" name="nomProduit" id="nomProduit" placeholder="Ex : Miles Davis Live" required />
            <br/>
            <label for="descProduit">Description :</label>
            <input type="text" name="descProduit" id="descProduit" placeholder="Courte description" />
            <br/>
            <label for="prixProduit">Prix (€) :</label>
            <input type="text" name="prixProduit" id="prixProduit" placeholder="Ex : 19.99" />
            <br/>
            <label for="imageProduit">Image (nom fichier) :</label>
            <input type="text" name="imageProduit" id="imageProduit" placeholder="Ex : nom_fichier.jpg" />
            <br/>
            <label for="idCateg">Catégorie :</label>
            <select name="idCateg" id="idCateg" style="margin-bottom:15px; padding:4px; width:200px;">
                <?php foreach (VariablesGlobales::$lesCategories as $uneCateg) : ?>
                    <option value="<?php echo $uneCateg->id; ?>">
                        <?php echo htmlspecialchars($uneCateg->libelle); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br/>
            <input type="submit" value="Ajouter le produit" />
        </form>
    </fieldset>

    <!-- Liste des produits -->
    <fieldset>
        <legend>Liste des produits (<?php echo count(VariablesGlobales::$lesProduits); ?> produits)</legend>
        <table border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse; font-size:13px;">
            <thead style="background-color:#34393E; color:white;">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Prix</th>
                    <th>Image</th>
                    <th>Catégorie</th>
                    <th>Modifier</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesProduits as $unProduit) : ?>
                <tr>
                    <td><?php echo $unProduit->id; ?></td>

                    <!-- Formulaire de modification inline par produit -->
                    <form method="post" action="index.php?controleur=Admin&action=modifierProduit">
                        <input type="hidden" name="idProduit" value="<?php echo $unProduit->id; ?>" />
                        <td><input type="text" name="nomProduit" value="<?php echo htmlspecialchars($unProduit->nom); ?>" style="width:130px;" /></td>
                        <td><input type="text" name="descProduit" value="<?php echo htmlspecialchars($unProduit->description); ?>" style="width:130px;" /></td>
                        <td><input type="text" name="prixProduit" value="<?php echo $unProduit->prix; ?>" style="width:60px;" /></td>
                        <td><input type="text" name="imageProduit" value="<?php echo htmlspecialchars($unProduit->image); ?>" style="width:130px;" /></td>
                        <td>
                            <select name="idCateg" style="width:80px;">
                                <?php foreach (VariablesGlobales::$lesCategories as $uneCateg) : ?>
                                    <option value="<?php echo $uneCateg->id; ?>"
                                        <?php if ($uneCateg->id == $unProduit->idCategorie) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($uneCateg->libelle); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <input type="submit" value="OK" style="width:40px; margin-bottom:0;" />
                        </td>
                    </form>

                    <!-- Suppression (hors du form de modif) -->
                    <td>
                        <a href="index.php?controleur=Admin&action=supprimerProduit&idProduit=<?php echo $unProduit->id; ?>"
                           onclick="return confirm('Supprimer «<?php echo htmlspecialchars($unProduit->nom); ?>» ?');">
                            &#10006;
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </fieldset>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>
</section>

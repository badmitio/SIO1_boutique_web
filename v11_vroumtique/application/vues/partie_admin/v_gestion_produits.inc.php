<section>
    <div class="titre">
        Gestion des produits<br/>
        <small>- Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> -</small>
    </div>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>

    <?php require Chemins::VUES_ADMIN . 'v_message_admin.inc.php'; ?>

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
            <select name="idCateg" id="idCateg" class="liste-categories">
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
        <div class="table-scroll">
        <table class="table-produits">
            <thead>
                <tr>
                    <th class="col-id">ID</th>
                    <th class="col-nom">Nom</th>
                    <th class="col-description">Description</th>
                    <th class="col-prix">Prix</th>
                    <th class="col-image">Image</th>
                    <th class="col-categorie">Catégorie</th>
                    <th class="col-action">Modifier</th>
                    <th class="col-action">Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesProduits as $unProduit) : ?>
                <?php $idForm = 'modifProduit' . $unProduit->id; ?>
                <tr>
                    <td><?php echo $unProduit->id; ?></td>
                    <!-- Les champs sont rattachés au formulaire de la ligne via l'attribut form="..." -->
                    <td><input type="text" name="nomProduit" form="<?php echo $idForm; ?>" value="<?php echo htmlspecialchars($unProduit->nom); ?>" /></td>
                    <td><input type="text" name="descProduit" form="<?php echo $idForm; ?>" value="<?php echo htmlspecialchars($unProduit->description); ?>" /></td>
                    <td><input type="text" name="prixProduit" form="<?php echo $idForm; ?>" value="<?php echo $unProduit->prix; ?>" /></td>
                    <td><input type="text" name="imageProduit" form="<?php echo $idForm; ?>" value="<?php echo htmlspecialchars($unProduit->image); ?>" /></td>
                    <td>
                        <select name="idCateg" form="<?php echo $idForm; ?>">
                            <?php foreach (VariablesGlobales::$lesCategories as $uneCateg) : ?>
                                <option value="<?php echo $uneCateg->id; ?>"
                                    <?php if ($uneCateg->id == $unProduit->idCategorie) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($uneCateg->libelle); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <form id="<?php echo $idForm; ?>" method="post" action="index.php?controleur=Admin&action=modifierProduit" hidden>
                            <input type="hidden" name="idProduit" value="<?php echo $unProduit->id; ?>" />
                        </form>
                        <input type="submit" form="<?php echo $idForm; ?>" value="OK" />
                    </td>
                    <td>
                        <a href="index.php?controleur=Admin&action=supprimerProduit&idProduit=<?php echo $unProduit->id; ?>"
                           data-confirm="<?php echo htmlspecialchars('Supprimer « ' . $unProduit->nom . ' » ?', ENT_QUOTES); ?>"
                           title="Supprimer">
                            &#10006;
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

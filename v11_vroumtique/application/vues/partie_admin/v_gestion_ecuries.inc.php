<section>
    <div class="titre">
        Gestion des écuries<br/>
        <small>- Connecté : <?php echo htmlspecialchars($_SESSION['login_admin']); ?> -</small>
    </div>

    <p><a href="index.php?controleur=Admin&action=afficherIndexAdmin">&larr; Retour au menu admin</a></p>

    <?php require Chemins::VUES_ADMIN . 'v_message_admin.inc.php'; ?>

    <!-- Formulaire d'ajout -->
    <fieldset>
        <legend>Ajouter une écurie</legend>
        <form method="post" action="index.php?controleur=Admin&action=ajouterEcurie">
            <label for="nomEcurie">Nom :</label>
            <input type="text" name="nomEcurie" id="nomEcurie" placeholder="Ex : Red Bull Racing" required />
            <br/>
            <label for="logoEcurie">URL du logo :</label>
            <input type="text" name="logoEcurie" id="logoEcurie" placeholder="https://..." />
            <br/>
            <input type="submit" value="Ajouter" />
        </form>
    </fieldset>

    <!-- Liste des écuries -->
    <fieldset>
        <legend>Liste des écuries</legend>
        <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Logo</th>
                    <th>Nom</th>
                    <th>Modifier</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (VariablesGlobales::$lesEcuries as $uneEcurie) : ?>
                <tr>
                    <td><?php echo $uneEcurie->id; ?></td>

                    <td>
                        <?php if (!empty($uneEcurie->logo) && strpos($uneEcurie->logo, 'http') === 0) : ?>
                            <img src="<?php echo htmlspecialchars($uneEcurie->logo); ?>"
                                 alt="<?php echo htmlspecialchars($uneEcurie->nom); ?>"
                                 class="logo-admin" />
                        <?php else : ?>
                            —
                        <?php endif; ?>
                    </td>

                    <td><?php echo htmlspecialchars($uneEcurie->nom); ?></td>

                    <!-- Modification inline -->
                    <td>
                        <form method="post" action="index.php?controleur=Admin&action=modifierEcurie">
                            <input type="hidden" name="idEcurie" value="<?php echo $uneEcurie->id; ?>" />
                            <input type="text" name="nomEcurie"
                                   value="<?php echo htmlspecialchars($uneEcurie->nom); ?>"
                                   class="saisie-nom" />
                            <input type="text" name="logoEcurie"
                                   value="<?php echo htmlspecialchars($uneEcurie->logo ?? ''); ?>"
                                   class="saisie-logo"
                                   placeholder="URL logo" />
                            <input type="submit" value="OK" class="bouton-ok" />
                        </form>
                    </td>

                    <!-- Suppression -->
                    <td>
                        <a href="index.php?controleur=Admin&action=supprimerEcurie&idEcurie=<?php echo $uneEcurie->id; ?>"
                           data-confirm="<?php echo htmlspecialchars('Supprimer l\'écurie « ' . $uneEcurie->nom . ' » ?', ENT_QUOTES); ?>">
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

<?php
$valeurs = VariablesGlobales::$valeursClient;
$erreurs = VariablesGlobales::$erreursClient;
$client  = VariablesGlobales::$leClient;
?>
<section>
    <div class="titre">
        Mon compte<br/>
        <small style="font-size:16px;">- Connecté : <?php echo htmlspecialchars($client->pseudo); ?> -</small>
    </div>

    <form id="formClient" method="post" novalidate
          action="index.php?controleur=Client&action=modifierCompte">

        <?php if (VariablesGlobales::$messageClient !== '') : ?>
            <p class="message message-ok"><?php echo htmlspecialchars(VariablesGlobales::$messageClient); ?></p>
        <?php endif; ?>

        <fieldset>
            <legend>Mes coordonnées</legend>

            <div class="champ">
                <label for="mail">Adresse mail :</label>
                <input type="email" name="mail" id="mail" maxlength="100" autocomplete="email"
                       aria-describedby="msg-mail"
                       value="<?php echo htmlspecialchars($valeurs['mail'] ?? ''); ?>">
                <span class="message<?php echo isset($erreurs['mail']) ? ' message-erreur' : ''; ?>" id="msg-mail" aria-live="polite"><?php echo htmlspecialchars($erreurs['mail'] ?? ''); ?></span>
            </div>

            <div class="champ">
                <label for="nom">Nom :</label>
                <input type="text" name="nom" id="nom" maxlength="30" autocomplete="family-name"
                       aria-describedby="msg-nom"
                       value="<?php echo htmlspecialchars($valeurs['nom'] ?? ''); ?>">
                <span class="message<?php echo isset($erreurs['nom']) ? ' message-erreur' : ''; ?>" id="msg-nom" aria-live="polite"><?php echo htmlspecialchars($erreurs['nom'] ?? ''); ?></span>
            </div>

            <div class="champ">
                <label for="prenom">Prénom :</label>
                <input type="text" name="prenom" id="prenom" maxlength="50" autocomplete="given-name"
                       aria-describedby="msg-prenom"
                       value="<?php echo htmlspecialchars($valeurs['prenom'] ?? ''); ?>">
                <span class="message<?php echo isset($erreurs['prenom']) ? ' message-erreur' : ''; ?>" id="msg-prenom" aria-live="polite"><?php echo htmlspecialchars($erreurs['prenom'] ?? ''); ?></span>
            </div>

            <div class="champ">
                <label for="rue">Adresse (n° et rue) :</label>
                <input type="text" name="rue" id="rue" maxlength="255" autocomplete="street-address"
                       aria-describedby="msg-rue"
                       value="<?php echo htmlspecialchars($valeurs['rue'] ?? ''); ?>">
                <span class="message<?php echo isset($erreurs['rue']) ? ' message-erreur' : ''; ?>" id="msg-rue" aria-live="polite"><?php echo htmlspecialchars($erreurs['rue'] ?? ''); ?></span>
            </div>

            <div class="champ">
                <label for="cp">Code postal :</label>
                <!-- La liste de suggestions est alimentée par l'API des communes (voir client.js) -->
                <input type="text" name="cp" id="cp" autocomplete="off" inputmode="numeric"
                       list="suggestionsCommunes" placeholder="ex : 75011" aria-describedby="msg-cp"
                       value="<?php echo htmlspecialchars($valeurs['cp'] ?? ''); ?>">
                <datalist id="suggestionsCommunes"></datalist>
                <span class="message<?php echo isset($erreurs['cp']) ? ' message-erreur' : ''; ?>" id="msg-cp" aria-live="polite"><?php echo htmlspecialchars($erreurs['cp'] ?? ''); ?></span>
            </div>

            <div class="champ">
                <label for="ville">Ville :</label>
                <input type="text" name="ville" id="ville" maxlength="100" autocomplete="address-level2"
                       aria-describedby="msg-ville"
                       value="<?php echo htmlspecialchars($valeurs['ville'] ?? ''); ?>">
                <span class="message<?php echo isset($erreurs['ville']) ? ' message-erreur' : ''; ?>" id="msg-ville" aria-live="polite"><?php echo htmlspecialchars($erreurs['ville'] ?? ''); ?></span>
            </div>

            <div class="champ">
                <label for="tel">Téléphone :</label>
                <input type="tel" name="tel" id="tel" maxlength="14" inputmode="tel" autocomplete="tel"
                       placeholder="06 12 34 56 78" aria-describedby="msg-tel"
                       value="<?php echo htmlspecialchars($valeurs['tel'] ?? ''); ?>">
                <span class="message<?php echo isset($erreurs['tel']) ? ' message-erreur' : ''; ?>" id="msg-tel" aria-live="polite"><?php echo htmlspecialchars($erreurs['tel'] ?? ''); ?></span>
            </div>
        </fieldset>

        <input type="submit" value="Enregistrer" />
        <p><a href="index.php?controleur=Client&action=seDeconnecter">🚪 Me déconnecter</a></p>
    </form>

    <!-- Commandes : nombre = fonction stockée, historique = procédure stockée (voir GestionBoutique) -->
    <div class="titre">Mes commandes</div>

    <?php if (VariablesGlobales::$nbCommandes === 0) : ?>
        <p>Vous n'avez pas encore passé de commande.</p>
    <?php else : ?>
        <p>Vous avez passé <strong><?php echo VariablesGlobales::$nbCommandes; ?></strong>
           commande<?php echo VariablesGlobales::$nbCommandes > 1 ? 's' : ''; ?>.</p>

        <div class="table-scroll">
            <table class="table-commandes">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Date</th>
                        <th>Articles</th>
                        <th>Total</th>
                        <th>Règlement</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach (VariablesGlobales::$lesCommandes as $uneCommande) : ?>
                    <tr>
                        <td><?php echo $uneCommande->id; ?></td>
                        <td><?php echo $uneCommande->date ? date('d/m/Y', strtotime($uneCommande->date)) : '-'; ?></td>
                        <td><?php echo $uneCommande->nbArticles; ?></td>
                        <td><?php echo number_format($uneCommande->total, 2, ',', ' '); ?> €</td>
                        <td>
                            <?php if ($uneCommande->attenteDeReglement) : ?>
                                <span class="statut-attente">À régler</span>
                            <?php else : ?>
                                <span class="statut-regle">Réglée</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

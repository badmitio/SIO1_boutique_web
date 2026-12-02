<?php
$valeurs = VariablesGlobales::$valeursClient;
$erreurs = VariablesGlobales::$erreursClient;
?>
<section>
    <div class="titre">Créer un compte</div>

    <form id="formClient" method="post" novalidate
          action="index.php?controleur=Client&action=creerCompte"
          data-url-pseudo="index.php?controleur=Client&action=verifierPseudo&ajax=1">

        <?php if (isset($erreurs['general'])) : ?>
            <p class="message message-erreur"><?php echo htmlspecialchars($erreurs['general']); ?></p>
        <?php endif; ?>

        <fieldset>
            <legend>Identification</legend>

            <div class="champ">
                <label for="pseudo">Pseudo choisi :</label>
                <input type="text" name="pseudo" id="pseudo" maxlength="15" autocomplete="username"
                       placeholder="3 à 15 caractères" aria-describedby="msg-pseudo"
                       value="<?php echo htmlspecialchars($valeurs['pseudo'] ?? ''); ?>">
                <span class="message<?php echo isset($erreurs['pseudo']) ? ' message-erreur' : ''; ?>" id="msg-pseudo" aria-live="polite"><?php echo htmlspecialchars($erreurs['pseudo'] ?? ''); ?></span>
            </div>

            <div class="champ">
                <label for="pass1">Mot de passe :</label>
                <input type="password" name="pass1" id="pass1" maxlength="64" autocomplete="new-password"
                       aria-describedby="msg-pass1">
                <label class="enligne"><input type="checkbox" class="voir-passe" data-cible="pass1"> Afficher</label>
                <span class="message<?php echo isset($erreurs['pass1']) ? ' message-erreur' : ''; ?>" id="msg-pass1" aria-live="polite"><?php echo htmlspecialchars($erreurs['pass1'] ?? ''); ?></span>
            </div>

            <div class="champ">
                <label for="pass2">Resaisir le mot de passe :</label>
                <input type="password" name="pass2" id="pass2" maxlength="64" autocomplete="new-password"
                       aria-describedby="msg-pass2">
                <span class="message<?php echo isset($erreurs['pass2']) ? ' message-erreur' : ''; ?>" id="msg-pass2" aria-live="polite"><?php echo htmlspecialchars($erreurs['pass2'] ?? ''); ?></span>
            </div>
        </fieldset>

        <fieldset>
            <legend>Coordonnées</legend>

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

        <div class="champ">
            <label class="enligne">
                <input type="checkbox" name="conditions" id="conditions" aria-describedby="msg-conditions"
                    <?php if (!empty($valeurs['conditions'])) echo 'checked'; ?>>
                J'accepte les conditions générales de vente
            </label>
            <span class="message<?php echo isset($erreurs['conditions']) ? ' message-erreur' : ''; ?>" id="msg-conditions" aria-live="polite"><?php echo htmlspecialchars($erreurs['conditions'] ?? ''); ?></span>
        </div>

        <input type="submit" value="Créer mon compte" />
        <p>Déjà inscrit ? <a href="index.php?controleur=Client&action=afficherConnexion">Se connecter</a></p>
    </form>
</section>

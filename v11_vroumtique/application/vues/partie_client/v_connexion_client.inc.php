<?php
$valeurs = VariablesGlobales::$valeursClient;
$erreurs = VariablesGlobales::$erreursClient;
?>
<section>
    <div class="titre">Connexion client</div>

    <form id="formConnexionClient" method="post" novalidate
          action="index.php?controleur=Client&action=connecter">

        <?php if (VariablesGlobales::$messageClient !== '') : ?>
            <p class="message message-ok"><?php echo htmlspecialchars(VariablesGlobales::$messageClient); ?></p>
        <?php endif; ?>
        <?php if (isset($erreurs['general'])) : ?>
            <p class="message message-erreur"><?php echo htmlspecialchars($erreurs['general']); ?></p>
        <?php endif; ?>

        <fieldset>
            <legend>Identification</legend>

            <div class="champ">
                <label for="pseudo">Pseudo :</label>
                <input type="text" name="pseudo" id="pseudo" maxlength="15" autocomplete="username"
                       aria-describedby="msg-pseudo"
                       value="<?php echo htmlspecialchars($valeurs['pseudo'] ?? ''); ?>">
                <span class="message" id="msg-pseudo" aria-live="polite"></span>
            </div>

            <div class="champ">
                <label for="passe">Mot de passe :</label>
                <input type="password" name="passe" id="passe" maxlength="64" autocomplete="current-password"
                       aria-describedby="msg-passe">
                <label class="enligne"><input type="checkbox" class="voir-passe" data-cible="passe"> Afficher</label>
                <span class="message" id="msg-passe" aria-live="polite"></span>
            </div>
        </fieldset>

        <input type="submit" value="Se connecter" />
        <p>Pas encore de compte ? <a href="index.php?controleur=Client&action=afficherInscription">Créer un compte</a></p>
    </form>
</section>

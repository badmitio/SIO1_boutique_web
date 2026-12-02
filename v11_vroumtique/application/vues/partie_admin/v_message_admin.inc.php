<?php if (VariablesGlobales::$messageAdmin !== '') : ?>
    <p class="message-panier message-ok"><?php echo htmlspecialchars(VariablesGlobales::$messageAdmin); ?></p>
<?php endif; ?>
<?php if (VariablesGlobales::$erreurAdmin !== '') : ?>
    <p class="message-panier message-panier-erreur message-erreur"><?php echo htmlspecialchars(VariablesGlobales::$erreurAdmin); ?></p>
<?php endif; ?>

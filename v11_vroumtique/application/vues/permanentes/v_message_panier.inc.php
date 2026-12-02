<?php if (VariablesGlobales::$messagePanier !== '') : ?>
    <p class="message-panier message-ok"><?php echo htmlspecialchars(VariablesGlobales::$messagePanier); ?>
        <a href="index.php?controleur=Panier&action=afficherPanier">Voir mon panier</a></p>
<?php endif; ?>

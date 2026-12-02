<?php $destinataire = VariablesGlobales::EMAIL_CONTACT; ?>
<section class="contact">
    <div class="titre">Nous contacter</div>

    <p class="contact-intro">Une question sur un produit ou sur une commande ? Écrivez-nous à
        <a class="lien-texte" href="mailto:<?php echo htmlspecialchars($destinataire); ?>"><?php echo htmlspecialchars($destinataire); ?></a>
        ou utilisez le formulaire ci-dessous.</p>

    <noscript>
        <p class="message message-erreur">Le formulaire a besoin de JavaScript. Utilisez l'adresse ci-dessus.</p>
    </noscript>

    <form id="formContact" novalidate data-destinataire="<?php echo htmlspecialchars($destinataire); ?>">
        <fieldset>
            <legend>Votre message</legend>

            <div class="champ">
                <label for="contactNom">Nom :</label>
                <input type="text" id="contactNom" maxlength="60" autocomplete="name" aria-describedby="msg-contactNom">
                <span class="message" id="msg-contactNom" aria-live="polite"></span>
            </div>

            <div class="champ">
                <label for="contactMail">Adresse mail :</label>
                <input type="email" id="contactMail" maxlength="100" autocomplete="email" aria-describedby="msg-contactMail">
                <span class="message" id="msg-contactMail" aria-live="polite"></span>
            </div>

            <div class="champ">
                <label for="contactSujet">Sujet :</label>
                <input type="text" id="contactSujet" maxlength="100" aria-describedby="msg-contactSujet">
                <span class="message" id="msg-contactSujet" aria-live="polite"></span>
            </div>

            <div class="champ">
                <label for="contactMessage">Message :</label>
                <textarea id="contactMessage" rows="6" maxlength="1500" aria-describedby="msg-contactMessage"></textarea>
                <span class="message" id="msg-contactMessage" aria-live="polite"></span>
            </div>
        </fieldset>

        <input type="submit" value="Préparer mon e-mail" />
        <p class="contact-aide">Votre logiciel de messagerie s'ouvre avec le message déjà rempli :
            il n'est envoyé que lorsque vous l'envoyez depuis ce logiciel.</p>
        <p class="message" id="retourContact" aria-live="polite"></p>
    </form>
</section>

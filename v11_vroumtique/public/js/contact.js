/**
 * Vroumtique - formulaire "Nous contacter".
 * Contrôle la saisie puis prépare l'e-mail dans le logiciel de messagerie du visiteur (lien mailto:).
 * Réutilise afficherErreur / afficherOk / effacerMessage et REGLES de client.js (chargé avant).
 */
document.addEventListener('DOMContentLoaded', () => {
    const formulaire = document.querySelector('#formContact');
    if (!formulaire) return; // on n'est pas sur la page de contact

    // Une longueur minimale (et un message) par champ ; l'adresse mail a sa propre règle
    const regles = {
        contactNom: { min: 2, message: 'Indiquez votre nom (2 caractères minimum) !' },
        contactMail: { regex: REGLES.mail.regex, message: REGLES.mail.message },
        contactSujet: { min: 3, message: 'Indiquez un sujet (3 caractères minimum) !' },
        contactMessage: { min: 10, message: 'Votre message est trop court (10 caractères minimum) !' }
    };
    const champs = Object.keys(regles).map(id => formulaire.querySelector('#' + id));

    function validerChamp(champ) {
        const regle = regles[champ.id];
        const valeur = champ.value.trim();
        const valide = regle.regex ? regle.regex.test(valeur) : valeur.length >= regle.min;
        return valide ? afficherOk(champ) : afficherErreur(champ, regle.message);
    }

    champs.forEach(champ => {
        champ.addEventListener('input', () => effacerMessage(champ));
        champ.addEventListener('blur', () => validerChamp(champ));
    });

    formulaire.addEventListener('submit', evenement => {
        evenement.preventDefault();

        // map puis includes : tous les champs sont contrôlés, même après une première erreur
        if (champs.map(validerChamp).includes(false)) {
            formulaire.querySelector('[aria-invalid="true"]').focus();
            return;
        }

        const [nom, mail, sujet, message] = champs.map(champ => champ.value.trim());
        const corps = `${message}\n\n-- \n${nom} (${mail})`;
        window.location.href = `mailto:${formulaire.dataset.destinataire}`
            + `?subject=${encodeURIComponent(sujet)}&body=${encodeURIComponent(corps)}`;

        document.querySelector('#retourContact').textContent =
            "E-mail préparé : terminez l'envoi dans votre logiciel de messagerie.";
    });
});

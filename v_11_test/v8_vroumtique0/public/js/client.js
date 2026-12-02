/**
 * Vroumtique - contrôle de saisie de l'espace client
 * (inscription, "Mon compte" et connexion).
 *
 * Confort uniquement : toutes ces règles sont REFAITES côté PHP (ControleurClient),
 * car le JavaScript peut être désactivé ou contourné.
 */

// ── Règles de validation : une expression régulière et un message par champ ──
const REGLES = {
    pseudo: {
        regex: /^\w{3,15}$/,
        message: 'Pseudo non valide : 3 à 15 caractères (lettres, chiffres ou _) !'
    },
    pass1: {
        regex: /^(?=.*[A-Za-z])(?=.*\d).{8,64}$/,
        message: 'Mot de passe non valide : 8 caractères minimum, avec une lettre et un chiffre !'
    },
    mail: {
        regex: /^(?=.{5,100}$)[^\s@]+@[^\s@]+\.[^\s@]{2,}$/,
        message: 'Adresse mail non valide !'
    },
    nom: {
        regex: /^\p{L}[\p{L}' -]{1,29}$/u,
        message: 'Nom non valide : 2 à 30 lettres !'
    },
    prenom: {
        regex: /^\p{L}[\p{L}' -]{1,49}$/u,
        message: 'Prénom non valide : 2 à 50 lettres !'
    },
    rue: {
        regex: /^.{5,255}$/,
        message: 'Adresse non valide : 5 caractères minimum !'
    },
    cp: {
        regex: /^\d{5}$/,
        message: 'Code postal non valide : 5 chiffres !'
    },
    ville: {
        regex: /^\p{L}[\p{L}0-9' .-]{1,99}$/u,
        message: 'Ville non valide !'
    },
    tel: {
        regex: /^0[1-9]\d{8}$/,
        message: 'Téléphone non valide : 10 chiffres commençant par 0 !'
    }
};

// ── Affichage des messages (utilisé par les deux formulaires) ──
function zoneMessage(champ) {
    return document.querySelector('#msg-' + champ.id);
}

function afficherErreur(champ, texte) {
    const message = zoneMessage(champ);
    message.textContent = texte;
    message.className = 'message message-erreur';
    champ.setAttribute('aria-invalid', 'true');
    return false;
}

function afficherOk(champ, texte = 'OK') {
    const message = zoneMessage(champ);
    message.textContent = texte;
    message.className = 'message message-ok';
    champ.setAttribute('aria-invalid', 'false');
    return true;
}

function effacerMessage(champ) {
    const message = zoneMessage(champ);
    message.textContent = '';
    message.className = 'message';
    champ.removeAttribute('aria-invalid');
}

// Un mot de passe n'est jamais "nettoyé" : les espaces peuvent en faire partie
function valeurDe(champ) {
    return champ.type === 'password' ? champ.value : champ.value.trim();
}

// ═══════════════════════════════════════════════════════════════════
//  Formulaire d'inscription / "Mon compte"
// ═══════════════════════════════════════════════════════════════════
function initialiserFormulaireClient() {
    const formulaire = document.querySelector('#formClient');
    if (!formulaire) return;

    // Les champs de saisie (la case "conditions" est traitée à part)
    const champs = formulaire.querySelectorAll('.champ input:not([type="checkbox"])');
    const pass1 = formulaire.querySelector('#pass1');
    const pass2 = formulaire.querySelector('#pass2');
    const conditions = formulaire.querySelector('#conditions');
    const urlPseudo = formulaire.dataset.urlPseudo;

    // Dernier résultat de la vérification AJAX du pseudo : { valeur, libre }
    let dispoPseudo = null;

    // --- Contrôles ---
    function validerChamp(champ) {
        const valeur = valeurDe(champ);

        if (valeur === '') {
            return afficherErreur(champ, 'Le champ est vide !');
        }

        // Le téléphone peut être saisi avec des espaces, points ou tirets
        const aTester = champ.id === 'tel' ? valeur.replace(/[\s.-]/g, '') : valeur;
        const regle = REGLES[champ.id];
        if (regle && !regle.regex.test(aTester)) {
            return afficherErreur(champ, regle.message);
        }

        if (champ.id === 'pass2' && valeur !== pass1.value) {
            return afficherErreur(champ, 'Les deux mots de passe sont différents !');
        }

        // Pseudo déjà vérifié par AJAX et indisponible : on bloque aussi à l'envoi
        if (champ.id === 'pseudo' && dispoPseudo
            && dispoPseudo.valeur === valeur && !dispoPseudo.libre) {
            return afficherErreur(champ, 'Ce pseudo est déjà utilisé !');
        }

        return afficherOk(champ);
    }

    function validerConditions() {
        if (!conditions.checked) {
            return afficherErreur(conditions, 'Acceptation obligatoire !');
        }
        effacerMessage(conditions);
        return true;
    }

    // --- AJAX : le pseudo est-il disponible ? (même principe que 01_verifierPseudoAjax) ---
    async function verifierPseudoDisponible(champ) {
        const valeur = valeurDe(champ);
        const message = zoneMessage(champ);
        message.textContent = 'Vérification en cours...';
        message.className = 'message';

        try {
            const reponse = await fetch(urlPseudo, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'pseudo=' + encodeURIComponent(valeur)
            });
            const resultat = await reponse.json();

            // L'utilisateur a modifié le champ pendant l'attente : réponse périmée, on l'ignore
            if (valeurDe(champ) !== valeur) return;

            dispoPseudo = { valeur: valeur, libre: !resultat.existe };
            if (resultat.existe) {
                afficherErreur(champ, 'Ce pseudo est déjà utilisé !');
            } else {
                afficherOk(champ, 'OK, ce pseudo est disponible');
            }
        } catch (erreur) {
            // Serveur injoignable : le contrôle PHP prendra le relais à l'envoi
            if (valeurDe(champ) === valeur) afficherOk(champ);
        }
    }

    // --- Évènements ---
    formulaire.addEventListener('submit', (evenement) => {
        let formValide = true;

        champs.forEach(champ => {
            if (!validerChamp(champ)) formValide = false;
        });
        if (conditions && !validerConditions()) formValide = false;

        if (!formValide) {
            evenement.preventDefault();
            // On place le curseur sur le premier champ en erreur
            formulaire.querySelector('[aria-invalid="true"]').focus();
        }
    });

    champs.forEach(champ => {
        champ.addEventListener('input', () => effacerMessage(champ));

        champ.addEventListener('blur', async () => {
            const valide = validerChamp(champ);

            // Si le premier mot de passe change, on revérifie la confirmation
            if (champ === pass1 && pass2.value !== '') validerChamp(pass2);

            if (valide && champ.id === 'pseudo' && urlPseudo) {
                await verifierPseudoDisponible(champ);
            }
        });
    });

    if (conditions) conditions.addEventListener('change', validerConditions);

    initialiserAutocompletionCommunes(formulaire, validerChamp);
}

// ═══════════════════════════════════════════════════════════════════
//  Autocomplétion code postal -> ville (même principe que 02_autocompletionCommunes)
// ═══════════════════════════════════════════════════════════════════
function initialiserAutocompletionCommunes(formulaire, validerChamp) {
    const champCP = formulaire.querySelector('#cp');
    const champVille = formulaire.querySelector('#ville');
    const suggestions = formulaire.querySelector('#suggestionsCommunes');
    if (!champCP || !champVille || !suggestions) return;

    let delaiRecherche;

    async function chercherCommunes(recherche) {
        const url = `https://data.geopf.fr/geocodage/search/?q=${encodeURIComponent(recherche)}&type=municipality&limit=5`;
        const reponse = await fetch(url);
        const resultat = await reponse.json();
        return resultat.features;
    }

    // Si la valeur saisie est une des suggestions ("75011 Paris"), on remplit cp + ville
    function appliquerChoix() {
        const optionChoisie = [...suggestions.options]
            .find(option => option.value === champCP.value);
        if (!optionChoisie) return false;

        const [cp, ...motsVille] = champCP.value.split(' ');
        champCP.value = cp;
        champVille.value = motsVille.join(' ');
        validerChamp(champCP);
        validerChamp(champVille);
        return true;
    }

    champCP.addEventListener('input', () => {
        clearTimeout(delaiRecherche);
        if (appliquerChoix()) return;

        const recherche = champCP.value.trim();
        if (recherche.length < 2) {
            suggestions.innerHTML = '';
            return;
        }

        // On attend une courte pause après la dernière frappe avant d'interroger
        // l'API, pour éviter d'envoyer une requête à chaque caractère tapé
        delaiRecherche = setTimeout(async () => {
            try {
                const communes = await chercherCommunes(recherche);
                suggestions.innerHTML = '';
                communes.forEach(commune => {
                    const infos = commune.properties;
                    // Une grande ville peut avoir plusieurs codes postaux
                    const codes = Array.isArray(infos.postcode) ? infos.postcode : [infos.postcode];
                    codes.forEach(code => {
                        if (!code || suggestions.options.length >= 10) return;
                        const option = document.createElement('option');
                        option.value = `${code} ${infos.city}`;
                        suggestions.appendChild(option);
                    });
                });
            } catch (erreur) {
                // API injoignable : l'utilisateur peut simplement saisir à la main
            }
        }, 300);
    });

    champCP.addEventListener('change', appliquerChoix);
}

// ═══════════════════════════════════════════════════════════════════
//  Formulaire de connexion
// ═══════════════════════════════════════════════════════════════════
function initialiserFormulaireConnexion() {
    const formulaire = document.querySelector('#formConnexionClient');
    if (!formulaire) return;

    const champs = formulaire.querySelectorAll('.champ input:not([type="checkbox"])');

    formulaire.addEventListener('submit', (evenement) => {
        let formValide = true;

        champs.forEach(champ => {
            if (valeurDe(champ) === '') {
                afficherErreur(champ, 'Le champ est vide !');
                formValide = false;
            }
        });

        if (!formValide) {
            evenement.preventDefault();
            formulaire.querySelector('[aria-invalid="true"]').focus();
        }
    });

    champs.forEach(champ => {
        champ.addEventListener('input', () => effacerMessage(champ));
    });
}

// ═══════════════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', () => {
    // Cases "Afficher" : montrent ou masquent le mot de passe
    document.querySelectorAll('.voir-passe').forEach(caseVoir => {
        caseVoir.addEventListener('change', () => {
            document.querySelector('#' + caseVoir.dataset.cible).type =
                caseVoir.checked ? 'text' : 'password';
        });
    });

    initialiserFormulaireClient();
    initialiserFormulaireConnexion();
});

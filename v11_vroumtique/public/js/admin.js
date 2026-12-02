/**
 * Vroumtique - scripts de la partie admin.
 * Confort uniquement : toutes les vérifications sont refaites côté PHP.
 */
document.addEventListener('DOMContentLoaded', function () {

    // ── Confirmation avant suppression (liens portant data-confirm) ──
    document.querySelectorAll('[data-confirm]').forEach(function (lien) {
        lien.addEventListener('click', function (e) {
            if (!confirm(lien.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // ── Formulaire de connexion ──────────────────────────────────────
    var formConnexion = document.querySelector('form[action*="verifierConnexion"]');
    var champLogin = formConnexion ? formConnexion.querySelector('#login') : null;
    var champPasse = formConnexion ? formConnexion.querySelector('#passe') : null;
    if (formConnexion && champLogin && champPasse) {

        // Case « afficher le mot de passe »
        var caseVoir = document.createElement('input');
        caseVoir.type = 'checkbox';
        caseVoir.id = 'voir_passe';
        var labelVoir = document.createElement('label');
        labelVoir.htmlFor = 'voir_passe';
        labelVoir.className = 'enligne';
        labelVoir.textContent = ' Afficher le mot de passe';
        champPasse.insertAdjacentElement('afterend', labelVoir);
        champPasse.insertAdjacentElement('afterend', caseVoir);
        caseVoir.addEventListener('change', function () {
            champPasse.type = caseVoir.checked ? 'text' : 'password';
        });

        formConnexion.addEventListener('submit', function (e) {
            if (champLogin.value.trim() === '' || champPasse.value === '') {
                e.preventDefault();
                alert('Veuillez saisir votre login et votre mot de passe.');
                (champLogin.value.trim() === '' ? champLogin : champPasse).focus();
            }
        });
    }

    // ── Formulaires produit (ajout + modification) ───────────────────
    document.querySelectorAll('form[action*="ajouterProduit"], form[action*="modifierProduit"]')
        .forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var erreur = '';
                var prix = form.elements['prixProduit'].value.trim().replace(',', '.');
                var image = form.elements['imageProduit'].value.trim();

                if (form.elements['nomProduit'].value.trim() === '') {
                    erreur = 'Le nom du produit est obligatoire.';
                } else if (prix === '' || isNaN(prix) || parseFloat(prix) < 0) {
                    erreur = 'Le prix doit être un nombre positif (ex : 19.99).';
                } else if (image !== '' && !/\.(jpe?g|png|webp|gif)$/i.test(image)) {
                    erreur = "L'image doit se terminer par .jpg, .png, .webp ou .gif.";
                }

                if (erreur) {
                    e.preventDefault();
                    alert(erreur);
                } else {
                    form.elements['prixProduit'].value = prix; // virgule -> point
                }
            });
        });

    // ── Formulaires écurie (ajout + modification) ────────────────────
    document.querySelectorAll('form[action*="ajouterEcurie"], form[action*="modifierEcurie"]')
        .forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var logo = form.elements['logoEcurie'].value.trim();
                if (form.elements['nomEcurie'].value.trim() === '') {
                    e.preventDefault();
                    alert("Le nom de l'écurie est obligatoire.");
                } else if (logo !== '' && !/^https?:\/\//i.test(logo)) {
                    e.preventDefault();
                    alert("L'URL du logo doit commencer par http:// ou https://");
                }
            });
        });
});

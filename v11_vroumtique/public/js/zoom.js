/**
 * Vroumtique - zoom sur l'image de la fiche produit (principe des sites marchands).
 *  - survol à la souris : une "loupe" suit le curseur et un panneau montre la zone agrandie ;
 *  - clic ou appui : l'image s'ouvre en grand ; un nouveau clic zoome dedans, Échap ferme.
 */
const FACTEUR_ZOOM = 2.5;      // agrandissement du panneau de droite
const FACTEUR_PLEIN_ECRAN = 2.5;

const borner = (valeur, min, max) => Math.min(Math.max(valeur, min), max);

// ── Zoom au survol ──────────────────────────────────────────────
function initialiserZoomSurvol(zone, image, loupe, resultat) {
    function masquer() {
        loupe.style.display = 'none';
        resultat.style.display = 'none';
    }

    function deplacer(evenement) {
        // Sur un écran tactile, pas de survol : on utilise l'affichage en grand
        if (evenement.pointerType === 'touch') return;

        const cadreImage = image.getBoundingClientRect();
        const cadreZone = zone.getBoundingClientRect();
        const x = evenement.clientX - cadreImage.left;
        const y = evenement.clientY - cadreImage.top;

        if (x < 0 || y < 0 || x > cadreImage.width || y > cadreImage.height) {
            masquer();
            return;
        }

        loupe.style.display = 'block';
        resultat.style.display = 'block';

        // La loupe couvre exactement la partie de l'image visible dans le panneau
        const largeurLoupe = Math.min(resultat.clientWidth / FACTEUR_ZOOM, cadreImage.width);
        const hauteurLoupe = Math.min(resultat.clientHeight / FACTEUR_ZOOM, cadreImage.height);
        const gauche = borner(x - largeurLoupe / 2, 0, cadreImage.width - largeurLoupe);
        const haut = borner(y - hauteurLoupe / 2, 0, cadreImage.height - hauteurLoupe);

        loupe.style.width = largeurLoupe + 'px';
        loupe.style.height = hauteurLoupe + 'px';
        loupe.style.left = (cadreImage.left - cadreZone.left - zone.clientLeft + gauche) + 'px';
        loupe.style.top = (cadreImage.top - cadreZone.top - zone.clientTop + haut) + 'px';

        resultat.style.backgroundImage = `url("${image.src}")`;
        resultat.style.backgroundSize =
            `${cadreImage.width * FACTEUR_ZOOM}px ${cadreImage.height * FACTEUR_ZOOM}px`;
        resultat.style.backgroundPosition = `-${gauche * FACTEUR_ZOOM}px -${haut * FACTEUR_ZOOM}px`;
    }

    zone.addEventListener('pointermove', deplacer);
    zone.addEventListener('pointerleave', masquer);
    return masquer;
}

// ── Affichage en grand ──────────────────────────────────────────
function ouvrirPleinEcran(image) {
    const fond = document.createElement('div');
    fond.className = 'zoom-plein-ecran';
    fond.setAttribute('role', 'dialog');
    fond.setAttribute('aria-label', image.alt);

    const grande = document.createElement('img');
    grande.src = image.src;
    grande.alt = image.alt;

    const bouton = document.createElement('button');
    bouton.type = 'button';
    bouton.className = 'zoom-fermer';
    bouton.textContent = '✖ Fermer';

    fond.append(grande, bouton);
    document.body.appendChild(fond);
    bouton.focus();

    function fermer() {
        fond.remove();
        document.removeEventListener('keydown', toucheEchap);
    }
    function toucheEchap(evenement) {
        if (evenement.key === 'Escape') fermer();
    }
    // Le point agrandi suit le curseur
    function viser(evenement) {
        const cadre = fond.getBoundingClientRect();
        grande.style.transformOrigin =
            `${(evenement.clientX - cadre.left) / cadre.width * 100}% ${(evenement.clientY - cadre.top) / cadre.height * 100}%`;
    }

    grande.addEventListener('click', evenement => {
        evenement.stopPropagation();
        viser(evenement);
        const agrandie = grande.classList.toggle('agrandie');
        grande.style.transform = agrandie ? `scale(${FACTEUR_PLEIN_ECRAN})` : 'none';
    });
    grande.addEventListener('pointermove', viser);
    bouton.addEventListener('click', fermer);
    fond.addEventListener('click', evenement => {
        if (evenement.target === fond) fermer();
    });
    document.addEventListener('keydown', toucheEchap);
}

document.addEventListener('DOMContentLoaded', () => {
    const zone = document.querySelector('#zoomZone');
    if (!zone) return; // on n'est pas sur une fiche produit

    const image = document.querySelector('#zoomImage');
    const loupe = document.querySelector('#zoomLoupe');
    const resultat = document.querySelector('#zoomResultat');

    function signalerImageAbsente() {
        zone.classList.add('sans-image');
    }
    if (!image) {
        signalerImageAbsente();
        return;
    }
    // L'image a peut-être déjà échoué avant l'exécution de ce script
    if (image.complete && image.naturalWidth === 0) {
        signalerImageAbsente();
        return;
    }
    image.addEventListener('error', signalerImageAbsente);

    const masquer = initialiserZoomSurvol(zone, image, loupe, resultat);
    zone.addEventListener('click', () => {
        if (zone.classList.contains('sans-image')) return;
        masquer();
        ouvrirPleinEcran(image);
    });
});

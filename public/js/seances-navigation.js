
document.addEventListener('DOMContentLoaded', () => {

    const boutons = document.querySelectorAll('[data-view-target]');
    const panneaux = document.querySelectorAll('[data-view-panel]');

    boutons.forEach((bouton) => {

        bouton.addEventListener('click', () => {

            const vueDemandee = bouton.dataset.viewTarget;

            // Afficher le panneau correspondant
            panneaux.forEach((panneau) => {
                panneau.hidden = panneau.dataset.viewPanel !== vueDemandee;
            });

            // Mettre à jour l'apparence et l'accessibilité des boutons
            boutons.forEach((element) => {

                const actif = element.dataset.viewTarget === vueDemandee;

                element.classList.toggle('active', actif);
                element.setAttribute('aria-pressed', actif ? 'true' : 'false');

            });

        });

    });

});

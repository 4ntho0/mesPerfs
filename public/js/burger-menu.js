
document.addEventListener('DOMContentLoaded', function () {

    const burgerButton = document.getElementById('burgerButton');
    const burgerLinks = document.getElementById('burgerLinks');

    // Vérification de la présence du menu
    if (!burgerButton || !burgerLinks) {
        return;
    }

    // Ouvrir / fermer le menu
    burgerButton.addEventListener('click', function () {

        const isOpen = burgerLinks.classList.toggle('active');

        burgerButton.setAttribute('aria-expanded', isOpen);

        burgerButton.setAttribute(
            'aria-label',
            isOpen ? 'Fermer le menu' : 'Ouvrir le menu'
        );

    });

    // Fermer le menu en cliquant à l'extérieur
    document.addEventListener('click', function (event) {

        if (
            !burgerButton.contains(event.target) &&
            !burgerLinks.contains(event.target)
        ) {
            closeMenu();
        }

    });

    // Fermer le menu après sélection d'un lien
    burgerLinks.querySelectorAll('a').forEach(function (link) {

        link.addEventListener('click', function () {
            closeMenu();
        });

    });

    // Fonction de fermeture
    function closeMenu() {

        burgerLinks.classList.remove('active');

        burgerButton.setAttribute('aria-expanded', 'false');

        burgerButton.setAttribute('aria-label', 'Ouvrir le menu');

    }

});

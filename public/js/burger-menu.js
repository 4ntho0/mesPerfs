
function initBurgerMenu() {
    const burgerButton = document.getElementById('burgerButton');
    const burgerLinks = document.getElementById('burgerLinks');

    if (!burgerButton || !burgerLinks) {
        return;
    }

    // Éviter de rattacher plusieurs fois les événements
    if (burgerButton.dataset.initialized === 'true') {
        return;
    }

    burgerButton.dataset.initialized = 'true';

    burgerButton.addEventListener('click', function (event) {
        event.stopPropagation();

        const isOpen = burgerLinks.classList.toggle('active');

        burgerButton.setAttribute('aria-expanded', String(isOpen));
        burgerButton.setAttribute(
            'aria-label',
            isOpen ? 'Fermer le menu' : 'Ouvrir le menu'
        );
    });

    document.addEventListener('click', function (event) {
        if (
            !burgerButton.contains(event.target) &&
            !burgerLinks.contains(event.target)
        ) {
            closeMenu();
        }
    });

    burgerLinks.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    function closeMenu() {
        burgerLinks.classList.remove('active');
        burgerButton.setAttribute('aria-expanded', 'false');
        burgerButton.setAttribute('aria-label', 'Ouvrir le menu');
    }
}

// Chargement classique
document.addEventListener('DOMContentLoaded', initBurgerMenu);

// Navigation avec Turbo
document.addEventListener('turbo:load', initBurgerMenu);

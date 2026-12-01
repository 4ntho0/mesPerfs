
document.addEventListener('DOMContentLoaded', () => {

    const openButtons = document.querySelectorAll('[data-sessions-modal]');
    const modals = document.querySelectorAll('.sessions-modal');

    function closeModal(modal) {
        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');
    }

    openButtons.forEach(button => {
        button.addEventListener('click', () => {
            const modalId = button.dataset.sessionsModal;
            const modal = document.getElementById(modalId);

            if (modal) {
                modal.classList.add('is-visible');
                modal.setAttribute('aria-hidden', 'false');
            }
        });
    });

    modals.forEach(modal => {

        const closeButton = modal.querySelector('.sessions-modal-close');

        closeButton.addEventListener('click', () => {
            closeModal(modal);
        });

        modal.addEventListener('click', event => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });

    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            modals.forEach(closeModal);
        }
    });

});

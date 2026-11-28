
document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('profileModal');

    if (!modal) {
        return;
    }

    const closeButtons = modal.querySelectorAll('[data-modal-close]');

    const username = document.getElementById('modalUsername');
    const avatar = document.getElementById('modalAvatar');
    const rank = document.getElementById('modalRank');
    const position = document.getElementById('modalPosition');
    const rankIcon = document.getElementById('modalRankIcon');

    const xp = document.getElementById('modalXp');
    const sessions = document.getElementById('modalSeances');
    const badgesCount = document.getElementById('modalBadgesCount');
    const badgesContainer = document.getElementById('modalBadges');

    let previousFocus = null;

    // FORMATAGE XP
    const formatXP = (value) => {
        return new Intl.NumberFormat('fr-FR').format(value) + ' XP';
    };

    // OUVRIR LA MODALE
    document.querySelectorAll('.classement-card[data-profile]').forEach(card => {

        card.addEventListener('click', () => {

            let profile;

            try {
                profile = JSON.parse(card.dataset.profile);
            } catch (error) {
                console.error('Impossible de lire le profil du joueur.', error);
                return;
            }

            previousFocus = document.activeElement;

            // IDENTITÉ
            username.textContent = profile.username;
            avatar.textContent = profile.username.charAt(0).toUpperCase();

            rank.textContent = profile.rangNom;
            rank.style.color = profile.rangCouleur;

            position.textContent = 'Position : #' + profile.position;

            // ICÔNE DU RANG
            if (profile.rangIcone) {
                rankIcon.src = modal.dataset.rankBase + profile.rangIcone;
                rankIcon.alt = profile.rangNom;
                rankIcon.hidden = false;
            } else {
                rankIcon.hidden = true;
                rankIcon.removeAttribute('src');
            }

            // XP ET STATISTIQUES
            xp.textContent = formatXP(profile.xp);
            sessions.textContent = profile.nombreSeances;
            badgesCount.textContent = profile.nombreBadges;

            // BADGES
            badgesContainer.replaceChildren();

            if (profile.badges && profile.badges.length > 0) {

                profile.badges.forEach(badge => {

                    const badgeElement = document.createElement('div');
                    badgeElement.className = 'profile-modal-badge';

                    const image = document.createElement('img');
                    image.src = modal.dataset.badgeBase + badge.icone;
                    image.alt = badge.nom;
                    image.className = 'profile-modal-badge-icon';

                    const tooltip = document.createElement('div');
                    tooltip.className = 'profile-modal-badge-tooltip';

                    const badgeName = document.createElement('strong');
                    badgeName.textContent = badge.nom;

                    const badgeDescription = document.createElement('p');
                    badgeDescription.textContent = badge.description || 'Aucune description disponible.';

                    tooltip.appendChild(badgeName);
                    tooltip.appendChild(badgeDescription);

                    badgeElement.appendChild(image);
                    badgeElement.appendChild(tooltip);

                    badgesContainer.appendChild(badgeElement);
                });

            } else {

                const emptyMessage = document.createElement('p');
                emptyMessage.className = 'profile-modal-empty';
                emptyMessage.textContent = 'Aucun badge obtenu.';

                badgesContainer.appendChild(emptyMessage);
            }

            // AFFICHAGE
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');

            modal.querySelector('.profile-modal-close').focus();
        });
    });

    // FERMER LA MODALE
    const closeModal = () => {

        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');

        if (previousFocus) {
            previousFocus.focus();
        }
    };

    closeButtons.forEach(button => {
        button.addEventListener('click', closeModal);
    });

    // FERMETURE AVEC ÉCHAP
    document.addEventListener('keydown', event => {

        if (
            event.key === 'Escape' &&
            modal.getAttribute('aria-hidden') === 'false'
        ) {
            closeModal();
        }
    });

});

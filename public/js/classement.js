
document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('profileModal');

    if (!modal) return;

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
    const formatXP = value => {
        return new Intl.NumberFormat('fr-FR').format(Number(value) || 0) + ' XP';
    };

    // CRÉATION D'UN BADGE
    const createBadge = badge => {

        const badgeElement = document.createElement('div');
        badgeElement.className = 'profile-modal-badge';

        const image = document.createElement('img');
        image.src = modal.dataset.badgeBase + badge.icone;
        image.alt = badge.nom;
        image.className = 'profile-modal-badge-icon';
        image.loading = 'lazy';

        const tooltip = document.createElement('div');
        tooltip.className = 'profile-modal-badge-tooltip';

        const badgeName = document.createElement('strong');
        badgeName.textContent = badge.nom;

        const badgeDescription = document.createElement('p');
        badgeDescription.textContent =
            badge.description || 'Aucune description disponible.';

        tooltip.append(badgeName, badgeDescription);
        badgeElement.append(image, tooltip);

        return badgeElement;
    };

    // AFFICHER LES BADGES
    const displayBadges = badges => {

        badgesContainer.replaceChildren();

        if (Array.isArray(badges) && badges.length > 0) {

            badges.forEach(badge => {
                badgesContainer.appendChild(createBadge(badge));
            });

        } else {

            const emptyMessage = document.createElement('p');
            emptyMessage.className = 'profile-modal-empty';
            emptyMessage.textContent = 'Aucun badge obtenu.';

            badgesContainer.appendChild(emptyMessage);
        }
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
            username.textContent = profile.username || 'Joueur';

            avatar.textContent =
                (profile.username || '?').charAt(0).toUpperCase();

            rank.textContent = profile.rangNom || 'Sans rang';
            rank.style.color = profile.rangCouleur || 'var(--color-primary-light)';

            position.textContent = 'Position : #' + (profile.position || '--');

            // ICÔNE DU RANG
            if (profile.rangIcone) {

                rankIcon.src = modal.dataset.rankBase + profile.rangIcone;
                rankIcon.alt = profile.rangNom || 'Rang';
                rankIcon.hidden = false;

            } else {

                rankIcon.hidden = true;
                rankIcon.removeAttribute('src');
            }

            // EXPÉRIENCE ET STATISTIQUES
            xp.textContent = formatXP(profile.xp);
            sessions.textContent = profile.nombreSeances ?? 0;
            badgesCount.textContent = profile.nombreBadges ?? 0;

            // BADGES
            displayBadges(profile.badges);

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

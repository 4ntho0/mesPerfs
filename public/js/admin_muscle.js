
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('muscleSearch');
    const muscleItems = document.querySelectorAll('.muscle-item');
    const noResult = document.getElementById('muscleNoResult');

    if (!searchInput) {
        return;
    }

    searchInput.addEventListener('input', () => {
        const search = searchInput.value
            .trim()
            .toLocaleLowerCase('fr');

        let visibleCount = 0;

        muscleItems.forEach((item) => {
            const name = item.dataset.name || '';
            const matches = name.includes(search);

            item.hidden = !matches;

            if (matches) {
                visibleCount++;
            }
        });

        if (noResult) {
            noResult.hidden = visibleCount > 0;
        }
    });
});


document.addEventListener('DOMContentLoaded', () => {
    const championSelect = document.getElementById('champion');
    const prChampionInput = document.getElementById('prChampion');

    if (!championSelect || !prChampionInput) {
        return;
    }

    function updateChampionFields() {
        const hasChampion = championSelect.value !== '';

        prChampionInput.disabled = !hasChampion;

        if (!hasChampion) {
            prChampionInput.value = '';
        }
    }

    championSelect.addEventListener('change', updateChampionFields);

    updateChampionFields();
});

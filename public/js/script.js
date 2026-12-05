class CatAdoptionFinder {
    constructor(root) {
        this.cards = Array.from(root.parentElement.getElementsByClassName('adoption-card'));
        this.favorites = this.loadFavorites();
        this.showFavorites = false;

        this.cards.forEach(card => {
            const favorite = this.favorites.includes(card.dataset.catId);
            const button = document.getElementById('cat-favorite-' + card.dataset.catId);
            button.classList.toggle('is-active', favorite);
            button.addEventListener('click', () => this.toggleFavorite(button));
        });

        document.getElementById('cat-search').addEventListener('input', () => this.filter());
        document.getElementById('cat-status-filter').addEventListener('change', () => this.filter());
        document.getElementById('cat-age-filter').addEventListener('change', () => this.filter());
        document.getElementById('cat-favorites-filter').addEventListener('click', event => {
            this.showFavorites = !this.showFavorites;
            event.currentTarget.classList.toggle('is-active', this.showFavorites);
            this.filter();
        });
        document.getElementById('cat-reset-filter').addEventListener('click', () => this.reset());
        root.hidden = false;
        this.filter();
    }

    loadFavorites() {
        try {
            const favorites = JSON.parse(localStorage.getItem('mackafe-favorite-cats'));
            return Array.isArray(favorites) ? favorites.filter(id => typeof id === 'string') : [];
        } catch (error) {
            console.error('Obľúbené mačky sa nepodarilo načítať.', error);
            return [];
        }
    }

    toggleFavorite(button) {
        const id = button.dataset.catId;
        const index = this.favorites.indexOf(id);

        if (index === -1) {
            this.favorites.push(id);
        } else {
            this.favorites.splice(index, 1);
        }

        try {
            localStorage.setItem('mackafe-favorite-cats', JSON.stringify(this.favorites));
        } catch (error) {
            console.error('Obľúbené mačky sa nepodarilo uložiť.', error);
        }
        this.filter();
    }

    filter() {
        const query = document.getElementById('cat-search').value.toLowerCase().trim();
        const status = document.getElementById('cat-status-filter').value;
        const age = document.getElementById('cat-age-filter').value;
        let visible = 0;

        this.cards.forEach(card => {
            const id = card.dataset.catId;
            const months = Number(card.dataset.ageMonths);
            const text = card.getElementsByTagName('h2')[0].textContent.toLowerCase();

            let ageMatches = true;
            if (age === 'kitten') {
                ageMatches = months <= 12;
            } else if (age === 'adult') {
                ageMatches = months > 12 && months <= 84;
            } else if (age === 'senior') {
                ageMatches = months > 84;
            }

            let matches = text.includes(query);
            if (status && card.dataset.adoptionStatus !== status) matches = false;
            if (this.showFavorites && !this.favorites.includes(id)) matches = false;
            if (!ageMatches) matches = false;

            card.hidden = !matches;
            if (matches) visible++;

            const button = document.getElementById('cat-favorite-' + id);
            const favorite = this.favorites.includes(id);
            button.classList.toggle('is-active', favorite);
        });

        document.getElementById('cat-finder-empty').hidden = visible > 0;
    }

    reset() {
        document.getElementById('cat-search').value = '';
        document.getElementById('cat-status-filter').value = '';
        document.getElementById('cat-age-filter').value = '';
        this.filter();
    }
}

const finder = document.getElementById('cat-finder');
if (finder) new CatAdoptionFinder(finder);

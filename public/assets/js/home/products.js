document.addEventListener('DOMContentLoaded', function () {
    const productsGrid = document.querySelector('.products-grid');
    const sortButtons = document.querySelectorAll('.sort-option');

    if (!productsGrid || !sortButtons.length) return;

    sortButtons.forEach(function (button) {
        button.addEventListener('click', function () {

            sortButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            button.classList.add('active');

            const sortType = button.dataset.sort;

            const cards = Array.from(
                productsGrid.querySelectorAll('.product-card')
            );

            cards.sort(function (a, b) {
                const priceA = Number(a.dataset.price);
                const priceB = Number(b.dataset.price);

                const discountA = Number(a.dataset.discount);
                const discountB = Number(b.dataset.discount);

                switch (sortType) {
                    case 'cheap':
                        return priceA - priceB;

                    case 'expensive':
                        return priceB - priceA;

                    case 'discount':
                        return discountB - discountA;

                    default:
                        return Number(a.dataset.order) -
                               Number(b.dataset.order);
                }
            });

            cards.forEach(function (card) {
                productsGrid.appendChild(card);
            });
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const filters = document.querySelectorAll(
        '.products-sidebar .filter-dropdown'
    );

    filters.forEach(function (filter) {
        filter.addEventListener('toggle', function () {
            if (!filter.open) return;

            filters.forEach(function (other) {
                if (other !== filter) {
                    other.open = false;
                }
            });
        });
    });
});
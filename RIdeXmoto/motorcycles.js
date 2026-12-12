const searchForm = document.getElementById("search-form");
const searchInput = document.getElementById("search");
const cards = document.querySelectorAll(".product-card");
const noResults = document.getElementById("no-results");

searchForm.addEventListener("submit", event => {
    event.preventDefault();
    const term = searchInput.value.trim().toLowerCase();
    let shown = 0;
    cards.forEach(card => {
        const match = card.dataset.name.includes(term);
        card.hidden = !match;
        if (match) shown++;
    });
    noResults.hidden = shown !== 0;
});

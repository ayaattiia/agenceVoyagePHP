// ===== FILTRES DYNAMIQUES =====
const typeFilter = document.getElementById("typeFilter");
const budgetFilter = document.getElementById("budgetFilter");
const cards = document.querySelectorAll(".destination-card");

function filterDestinations() {
    const selectedType = typeFilter.value;
    const selectedBudget = budgetFilter.value;

    cards.forEach(card => {
        const type = card.getAttribute("data-type");
        const budget = card.getAttribute("data-budget");

        const typeMatch = (selectedType === "all" || type === selectedType);
        const budgetMatch = (selectedBudget === "all" || budget === selectedBudget);

        card.style.display = (typeMatch && budgetMatch) ? "block" : "none";
    });
}

// Events
typeFilter.addEventListener("change", filterDestinations);
budgetFilter.addEventListener("change", filterDestinations);

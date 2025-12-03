const form = document.getElementById("reservationForm");
const recap = document.getElementById("recapText");
const confirmation = document.getElementById("confirmationMessage");

form.addEventListener("input", () => {
    let type = document.getElementById("typeVoyage").value;
    let dest = document.getElementById("destination").value;
    let dep = document.getElementById("dateDepart").value;
    let ret = document.getElementById("dateRetour").value;
    let pax = document.getElementById("passagers").value;

    if (type && dest && dep && ret && pax) {
        recap.innerHTML = `
            <strong>Type :</strong> ${type}<br>
            <strong>Destination :</strong> ${dest}<br>
            <strong>Départ :</strong> ${dep}<br>
            <strong>Retour :</strong> ${ret}<br>
            <strong>Passagers :</strong> ${pax}
        `;
    }
});

form.addEventListener("submit", function(e) {
    e.preventDefault();

    // Validation simple des dates
    let dep = new Date(document.getElementById("dateDepart").value);
    let ret = new Date(document.getElementById("dateRetour").value);

    if (ret <= dep) {
        alert("La date de retour doit être après la date de départ.");
        return;
    }

    confirmation.classList.remove("hidden");
    confirmation.scrollIntoView({ behavior: "smooth" });
});

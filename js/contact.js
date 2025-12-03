const form = document.getElementById("contactForm");
const success = document.getElementById("successMessage");

form.addEventListener("submit", function(e) {
    e.preventDefault();

    let nom = document.getElementById("nom").value.trim();
    let email = document.getElementById("email").value.trim();
    let sujet = document.getElementById("sujet").value.trim();
    let message = document.getElementById("message").value.trim();

    if (!nom || !email || !sujet || !message) {
        alert("Veuillez remplir tous les champs.");
        return;
    }

    if (!email.includes("@")) {
        alert("Veuillez entrer un email valide.");
        return;
    }

    success.classList.remove("hidden");
    success.scrollIntoView({ behavior: "smooth" });

    form.reset();
});

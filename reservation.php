<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/reservation.css">

</head>
<body>
       <?php include "includes/header.php"; 
       include "config.php";
?>


    <script>
        // Menu responsive
        function toggleMenu() {
            document.getElementById("navLinks").classList.toggle("active");
        }
    </script>

        
    <section class="reservation-section">
        <h1>Réservez Votre Voyage</h1>
        <p class="subtitle">Remplissez le formulaire ci-dessous pour finaliser votre réservation.</p>

        <div class="reservation-container">

            <!-- FORMULAIRE DE RÉSERVATION -->
            <form id="reservationForm" class="reservation-form">
                <div class="input-group">
                    <label>Type de voyage</label>
                    <select id="typeVoyage" required>
                        <option value="">Sélectionner…</option>
                        <option value="Aventure">Aventure</option>
                        <option value="Plage">Plage</option>
                        <option value="Culture">Culture</option>
                        <option value="Romantique">Romantique</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Destination</label>
                    <input type="text" id="destination" placeholder="Ex : Bali, Paris…" required>
                </div>

                <div class="date-group">
                    <div class="input-group">
                        <label>Date de départ</label>
                        <input type="date" id="dateDepart" required>
                    </div>

                    <div class="input-group">
                        <label>Date de retour</label>
                        <input type="date" id="dateRetour" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Nombre de passagers</label>
                    <input type="number" id="passagers" min="1" value="1" required>
                </div>

                <div class="input-group">
                    <label>Nom complet</label>
                    <input type="text" id="nom" required>
                </div>

                <div class="input-group">
                    <label>Email</label>
                    <input type="email" id="email" required>
                </div>

                <button type="submit" class="btn-submit">Valider la Réservation</button>
            </form>

            <!-- RÉCAPITULATIF -->
            <div class="recap-box">
                <h2>Récapitulatif</h2>
                <p id="recapText">Complétez le formulaire pour voir votre récapitulatif.</p>
            </div>

        </div>

        <!-- MESSAGE CONFIRMATION -->
        <div id="confirmationMessage" class="confirmation hidden">
            Réservation confirmée ! Merci pour votre confiance ❤️  
            <br>
            <button class="btn-pay">Procéder au paiement</button>
        </div>

    </section>

    <script src="js/reservation.js"></script>

        <?php include "includes/footer.php"; ?>

        <?php $conn->close(); ?>

</body>
</html>
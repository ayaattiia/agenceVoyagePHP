<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/contact.css">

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
        

<section class="contact-section">

    <h1>Contactez-nous</h1>
    <p class="subtitle">Nous sommes là pour répondre à toutes vos questions</p>

    <div class="contact-container">

        <!-- FORMULAIRE DE CONTACT -->
        <form id="contactForm" class="contact-form">
            <div class="input-group">
                <label>Nom complet</label>
                <input type="text" id="nom" required>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" id="email" required>
            </div>

            <div class="input-group">
                <label>Sujet</label>
                <input type="text" id="sujet" required>
            </div>

            <div class="input-group">
                <label>Message</label>
                <textarea id="message" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn-submit">Envoyer le message</button>

            <p id="successMessage" class="success hidden">Message envoyé avec succès ! Nous vous répondrons bientôt.</p>
        </form>

        <!-- COORDONNÉES + MAP -->
        <div class="info-map">
            <div class="contact-info">
                <h2>Nos Coordonnées</h2>
                <p><strong>Adresse :</strong> Rue des Jasmins, Sousse, Tunisie</p>
                <p><strong>Téléphone :</strong> +216 55 555 555</p>
                <p><strong>Email :</strong> contact@travelagency.com</p>
            </div>

            <!-- GOOGLE MAP EMBED -->
            <div class="map">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3226.866112415059!2d10.64013251526753!3d35.82560318015861!2m3!1f0!2f0!3f0!
                    3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x13027586e63ed89f%3A0xb2bd13f3cb949015!2sSousse!5e0!3m2!1sfr!2stn!4v1700000000000!"
                    width="100%" height="250" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>

    </div>

</section>

<?php include "includes/footer.php"; ?>

<script src="js/contact.js"></script>
<?php $conn->close(); ?>

</body>
</html>
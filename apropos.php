<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/apropos.css">
        <link rel="stylesheet" href="css/style.css">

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



<section class="about-section">

    <!-- HISTOIRE -->
    <div class="about-block fade-in">
        <h1>À Propos de Nous</h1>
        <p>
            Fondée en 2010, TravelAgency est une agence de voyage passionnée par l'aventure,
            la découverte et l'organisation de séjours uniques. Notre mission est d’offrir
            des expériences de voyage inoubliables à travers le monde, tout en garantissant
            confort, sécurité et satisfaction.
        </p>
    </div>

    <!-- VALEURS -->
    <div class="values-section fade-in">
        <h2>Nos Valeurs</h2>
        <div class="values-list">
            <div class="value-item">
                <h3>🌍 Expertise</h3>
                <p>Une équipe professionnelle et expérimentée qui connaît chaque destination.</p>
            </div>
            <div class="value-item">
                <h3>🤝 Service Client</h3>
                <p>Un accompagnement personnalisé avant, pendant et après votre voyage.</p>
            </div>
            <div class="value-item">
                <h3>⭐ Qualité</h3>
                <p>Des séjours soigneusement sélectionnés pour garantir une expérience mémorable.</p>
            </div>
        </div>
    </div>

    <!-- ÉQUIPE -->
    <div class="team-section fade-in">
        <h2>Notre Équipe</h2>

        <div class="team-container">

            <!-- Membre 1 -->
            <div class="team-member slide-up">
                <div class="photo">
                    <img src="images/team1.jpg" alt="Directrice">
                </div>
                <h3>Sarra Ben Ali</h3>
                <p>Fondatrice & Directrice</p>
            </div>

            <!-- Membre 2 -->
            <div class="team-member slide-up">
                <div class="photo">
                    <img src="images/team2.jpg" alt="Conseiller voyage">
                </div>
                <h3>Mehdi Trabelsi</h3>
                <p>Conseiller en voyages</p>
            </div>

            <!-- Membre 3 -->
            <div class="team-member slide-up">
                <div class="photo">
                    <img src="images/team3.jpg" alt="Expert circuits">
                </div>
                <h3>Ons Khaled</h3>
                <p>Experte en circuits internationaux</p>
            </div>

        </div>
    </div>

</section>

<?php include "includes/footer.php"; ?>
<script src="js/apropos.js"></script>

<?php $conn->close(); ?>

  


</body>
</html>
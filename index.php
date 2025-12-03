<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include "includes/header.php"; 
    include "config.php";
?>
<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit();
}
?>


<script>
    // Menu responsive
    function toggleMenu() {
        document.getElementById("navLinks").classList.toggle("active");
    }
</script>
    

<!-- ===== HERO SECTION ===== -->
<section class="hero">
    <div class="hero-content">
        <h1>Découvrez vos destinations de rêve</h1>
        <p>Voyagez au meilleur prix avec notre agence</p>
        <a href="reservation.php" class="btn-hero">Réservez maintenant</a>
    </div>
</section>






<!-- ===== PRESENTATION RAPIDE ===== -->
<section class="services">
    <h2>Nos Services</h2>
    <p class="subtitle">Choisissez le voyage qui vous correspond</p>

    <div class="services-container">

        <!-- Service 1 -->
        <div class="service-box">
            <div class="icon">👨‍👩‍👧‍👦</div>
            <h3>Voyages en famille</h3>
            <p>Des séjours conçus pour les familles avec activités et offres adaptées.</p>
        </div>

        <!-- Service 2 -->
        <div class="service-box">
            <div class="icon">❤️</div>
            <h3>Escapades romantiques</h3>
            <p>Des destinations parfaites pour les couples à la recherche d’évasion.</p>
        </div>

        <!-- Service 3 -->
        <div class="service-box">
            <div class="icon">⛰️</div>
            <h3>Circuits aventure</h3>
            <p>Explorez des lieux extraordinaires et vivez des expériences uniques.</p>
        </div>

        <!-- Service 4 -->
        <div class="service-box">
            <div class="icon">✈️</div>
            <h3>Voyages organisés</h3>
            <p>Des circuits planifiés de A à Z pour voyager sans stress.</p>
        </div>

    </div>
</section>
<!-- ===== PROMOTIONS ===== -->
<section class="promotions">
    <h2>Offres Spéciales</h2>
    <p class="subtitle">Profitez des meilleures promotions du moment</p>

    <div class="promo-container">

        <!-- Promotion 1 -->
        <div class="promo-card">
            <img src="images/maldives.jpg" alt="Promo Maldives">
            <div class="promo-content">
                <h3>Maldives -30%</h3>
                <p>Séjour 5 nuits avec vols inclus. Offre limitée !</p>
                <a href="reservation.php" class="promo-btn">Réserver</a>
            </div>
        </div>

        <!-- Promotion 2 -->
        <div class="promo-card">
            <img src="images/paris.jpg" alt="Promo Paris">
            <div class="promo-content">
                <h3>Paris City Break -20%</h3>
                <p>Escapade romantique de 3 jours pour 2 personnes.</p>
                <a href="reservation.php" class="promo-btn">Réserver</a>
            </div>
        </div>

        <!-- Promotion 3 -->
        <div class="promo-card">
            <img src="images/turquie.jpg" alt="Promo Turquie">
            <div class="promo-content">
                <h3>Cappadoce -25%</h3>
                <p>Voyage aventure avec montgolfières et visites guidées.</p>
                <a href="reservation.php" class="promo-btn">Réserver</a>
            </div>
        </div>

    </div>
</section>
<?php include "includes/footer.php"; ?>



<?php $conn->close(); ?>


</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- <link rel="stylesheet" href="css/styledesct.css"> -->

</head>
<body>



    <?php 
    include "includes/header.php"; 
    include "config.php";
?>



 

    <script>
        function toggleMenu() {
            document.getElementById("navLinks").classList.toggle("active");
        }
    </script>
        


<!-- ===== PAGE DESTINATIONS ===== -->
<section class="destinations">
    <h1>Nos Destinations</h1>
    <p class="subtitle">Choisissez votre prochaine aventure</p>

    <!-- Filtres -->
    <div class="filters">
        <select id="typeFilter">
            <option value="all">Type de voyage</option>
            <option value="plage">Plage</option>
            <option value="aventure">Aventure</option>
            <option value="culture">Culture</option>
            <option value="romantique">Romantique</option>
        </select>

        <select id="budgetFilter">
            <option value="all">Budget</option>
            <option value="low">Moins de 700€</option>
            <option value="medium">700€ - 1500€</option>
            <option value="high">Plus de 1500€</option>
        </select>
    </div>

    <!-- LISTE DES DESTINATIONS -->
  <div class="destinations-container">

<?php
$sql = "SELECT * FROM destinations";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {

        echo '
        <div class="destination-card" data-type="'.$row["type"].'" data-budget="'.$row["budget"].'">
            <img src="images/'.$row["image"].'" alt="'.$row["nom"].'">
            <div class="card-content">
                <h3>'.$row["nom"].'</h3>
                <p>'.$row["description"].'</p>
                <p class="price">À partir de '.$row["prix"].'€</p>
                <a href="destination-details.php?id='.$row["id"].'" class="btn-details">Voir détails</a>
            </div>
        </div>';
    }
} else {
    echo "<p>Aucune destination trouvée.</p>";
}
?>

</div>

</section>

<script src="js/script.js"></script>

<?php include "includes/footer.php"; ?>


<?php $conn->close(); ?>

</body>
</html>
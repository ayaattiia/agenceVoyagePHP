<?php
include "config.php";
include "includes/header.php";

if (!isset($_GET['id'])) {
    echo "<h2>Destination introuvable.</h2>";
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM destinations WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<h2>Aucune destination trouvée.</h2>";
    exit;
}

$dest = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $dest["nom"]; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/styledesct.css">
</head>

<body>

<!-- HERO DE LA DESTINATION -->
<section class="destination-hero" style="background-image: url('images/<?php echo $dest["image"]; ?>');">
    <div class="hero-overlay">
        <h1><?php echo $dest["nom"]; ?></h1>
        <p><?php echo $dest["description"]; ?></p>
        <a href="reservation.php?destination=<?php echo $dest["nom"]; ?>" class="btn-hero">Réserver maintenant</a>
    </div>
</section>

<!-- SECTION DÉTAILS -->
<section class="destination-details">

    <div class="details-box">
        <h2>Informations sur la destination</h2>

        <p><strong>Destination :</strong> <?php echo $dest["nom"]; ?></p>
        <p><strong>Type de voyage :</strong> <?php echo ucfirst($dest["type"]); ?></p>
        <p><strong>Budget :</strong> 
            <?php 
                if ($dest["budget"] == "low") echo "Moins de 700€";
                elseif ($dest["budget"] == "medium") echo "700€ - 1500€";
                else echo "Plus de 1500€";
            ?>
        </p>
        <p><strong>Prix de départ :</strong> <?php echo $dest["prix"]; ?> €</p>

        <p><strong>Description complète :</strong></p>
        <p><?php echo $dest["description"]; ?></p>
    </div>



</section>

<?php include "includes/footer.php"; ?>
</body>
</html>

<?php $conn->close(); ?>


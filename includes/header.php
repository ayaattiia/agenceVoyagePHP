<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
    <nav class="navbar">

        <div class="logo">
            <a href="index.php"><img class="logoimg" src="images/logo.png" alt=""></a>
        </div>

        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Accueil</a></li>
            <li><a href="destinations.php">Destinations</a></li>
            <li><a href="reservation.php">Réservation</a></li>
            <li><a href="apropos.php">À propos</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>

        <div class="burger" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="nav-buttons">

            <!-- ADMIN -->
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="manage-destinations.php" class="btn">Gérer les destinations</a>
            <?php endif; ?>

            <!-- CONNECTÉ -->
            <?php if(isset($_SESSION['username'])): ?>
                <span class="welcome">Bienvenue, <?= $_SESSION['username'] ?></span>
                <a href="auth/logout.php" class="btn logout-btn">Logout</a>

            <!-- NON CONNECTÉ -->
            <?php else: ?>
                <a href="auth/login.php" class="btn login-btn">Login</a>
            <?php endif; ?>

        </div>

    </nav>
</header>

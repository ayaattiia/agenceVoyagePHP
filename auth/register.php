
<style>
    body {
    background: #ece3fe;
    font-family: "Poppins", sans-serif;
}

.register-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.register-card {
    background: #fff;
    width: 900px;
    height: 530px;
    display: flex;
    border-radius: 25px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

/* Left side */
.left-side {
    width: 50%;
    padding: 50px;
}

.input-custom {
    border-radius: 12px;
    padding: 12px;
    background: #f7f7ff;
    border: 1px solid #ddd;
}

.btn-custom {
    border-radius: 12px;
    padding: 12px;
    background: #6a5af9;
    border: none;
}

.btn-custom:hover {
    background: #5748d4;
}

/* Right side */
.right-side {
    width: 50%;
    background: linear-gradient(135deg, #7b66ff, #8f67ff);
    display: flex;
    align-items: center;
    justify-content: center;
    /* padding: 30px; */
}
.img-box {
    width: 50%;
    height: 100%;
    background-image: url('../images/girl.jpg');
    background-size: cover;      /* L'image remplit tout l’espace */
    background-position: center; /* Centrée parfaitement */
    background-repeat: no-repeat;
    border-radius: 20px;
}



</style>

<?php
include "../config.php";

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

    if($conn->query($sql)){
        $success = "Inscription réussie ! <a href='login.php'>Se connecter</a>";
    } else {
        $error = "Erreur : " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">

    <!-- Style custom -->
    <link rel="stylesheet" href="register.css">
</head>

<body>

<div class="container-fluid register-container">

    <!-- CARD MAIN -->
    <div class="register-card">

        <!-- LEFT : FORM -->
        <div class="left-side">

            <h2 class="text-center mb-3">REGISTER</h2>
            <p class="text-center text-muted mb-4">Créer un compte pour commencer</p>

            <?php if(!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="post">

                <div class="form-group">
                    <label>Nom d'utilisateur</label>
                    <input type="text" name="username" class="form-control input-custom" placeholder="Entrer un nom" required>
                </div>

                <div class="form-group">
                    <label>Adresse email</label>
                    <input type="email" name="email" class="form-control input-custom" placeholder="Entrer email" required>
                </div>

                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" class="form-control input-custom" placeholder="Mot de passe" required>
                </div>

                <button type="submit" name="register" class="btn btn-primary btn-custom btn-block">
                    S'inscrire
                </button>

            </form>

            <!-- Login redirect -->
            <p class="text-center mt-3">
                Déjà un compte ? <a href="login.php">Se connecter</a>
            </p>

        </div>

        <!-- RIGHT : IMAGE -->
    <div class="img-box"></div>

    </div>
</div>

</body>
</html>



<?php include "config.php"; ?>
<?php

if (isset($_POST['add'])) {

    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $type = $_POST['type'];
    $budget = $_POST['budget'];

    // Upload image
    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $conn->query("
        INSERT INTO destinations (nom, description, prix, type, budget, image)
        VALUES ('$nom', '$description', '$prix', '$type', '$budget', '$image')
    ");

    header("Location: manage-destinations.php");
    exit();
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM destinations WHERE id=$id");
    header("Location: manage-destinations.php");
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $type = $_POST['type'];
    $budget = $_POST['budget'];

    // Si image changée
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = $_POST['old_image'];
    }

    $conn->query("
        UPDATE destinations SET
        nom='$nom',
        description='$description',
        prix='$prix',
        type='$type',
        budget='$budget',
        image='$image'
        WHERE id=$id
    ");

    header("Location: manage-destinations.php");
    exit();
}

// Charger pour édition
$editData = null;
if (isset($_GET['edit'])) {
    $editData = $conn->query("SELECT * FROM destinations WHERE id=".$_GET['edit'])->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Destinations</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        th { background: #333; color: white; }
        input, textarea, select { width: 100%; padding: 8px; margin: 5px 0; }
        button { padding: 8px 12px; background: #333; color: white; border: none; cursor: pointer; }
        img { width: 100px; height: auto; }
        .box { background: #f2f2f2; padding: 20px; margin-top: 20px; }
    </style>
</head>

<body>

<h1>Gérer les Destinations</h1>

<div class="box">
    <h2><?= $editData ? "Modifier Destination" : "Ajouter Destination" ?></h2>

    <form method="post" enctype="multipart/form-data">
        <?php if ($editData): ?>
            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <input type="hidden" name="old_image" value="<?= $editData['image'] ?>">
        <?php endif; ?>

        <label>Nom :</label>
        <input type="text" name="nom" required value="<?= $editData['nom'] ?? '' ?>">

        <label>Description :</label>
        <textarea name="description" required><?= $editData['description'] ?? '' ?></textarea>

        <label>Prix :</label>
        <input type="number" name="prix" required value="<?= $editData['prix'] ?? '' ?>">

        <label>Type :</label>
        <select name="type" required>
            <option value="">Choisir...</option>
            <option value="Aventure" <?= isset($editData) && $editData['type']=="Aventure" ? "selected" : "" ?>>Aventure</option>
            <option value="Famille" <?= isset($editData) && $editData['type']=="Famille" ? "selected" : "" ?>>Famille</option>
            <option value="Luxe" <?= isset($editData) && $editData['type']=="Luxe" ? "selected" : "" ?>>Luxe</option>
        </select>

        <label>Budget :</label>
        <select name="budget" required>
            <option value="">Choisir...</option>
            <option value="Bas" <?= isset($editData) && $editData['budget']=="Bas" ? "selected" : "" ?>>Bas</option>
            <option value="Moyen" <?= isset($editData) && $editData['budget']=="Moyen" ? "selected" : "" ?>>Moyen</option>
            <option value="Haut" <?= isset($editData) && $editData['budget']=="Haut" ? "selected" : "" ?>>Haut</option>
        </select>

        <label>Image :</label>
        <input type="file" name="image">

        <?php if ($editData): ?>
            <img src="uploads/<?= $editData['image'] ?>" alt="">
        <?php endif; ?>

        <button type="submit" name="<?= $editData ? "update" : "add" ?>">
            <?= $editData ? "Mettre à jour" : "Ajouter" ?>
        </button>
    </form>
</div>

<h2>Liste des destinations</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Type</th>
        <th>Budget</th>
        <th>Prix</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>

    <?php
    $rows = $conn->query("SELECT * FROM destinations ORDER BY created_at DESC");
    while ($d = $rows->fetch_assoc()):
    ?>
    <tr>
        <td><?= $d['id'] ?></td>
        <td><?= $d['nom'] ?></td>
        <td><?= $d['type'] ?></td>
        <td><?= $d['budget'] ?></td>
        <td><?= $d['prix'] ?> €</td>
        <td><img src="uploads/<?= $d['image'] ?>"></td>
        <td>
            <a href="manage-destinations.php?edit=<?= $d['id'] ?>">✏ Modifier</a> |
            <a href="manage-destinations.php?delete=<?= $d['id'] ?>" onclick="return confirm('Supprimer ?');">🗑 Supprimer</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>

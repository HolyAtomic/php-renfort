<?php
    require_once __DIR__  . "/5.php";
    $pdo = db();
    $id = $_GET['id'];
    $st = $pdo->prepare("SELECT prix_jour FROM velos WHERE id=?");
    $st->execute([$id]);
    $velos = $st->fetch(PDO::FETCH_ASSOC);

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $prix_jour = $_POST['prix_jour'];

        $st = $pdo->prepare("UPDATE velos SET prix_jour=? WHERE id=?");
        $st->execute([$prix_jour, $id]);
        header('Location: edit.php');
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Bike</title>
</head>
<body>

    <h1>Edit Bike Price</h1>

    <form method="POST">

        <label for="prix_jour">New Price:</label>
        <input type="number" id="prix_jour" name="prix_jour" step="0.01" value="<?= e($velos['prix_jour']) ?>" required>

        <br><br>

        <button type="submit">Update Price</button>

    </form>

    <br>

    <a href="5.php">Back to Bike List</a>

</body>
</html>
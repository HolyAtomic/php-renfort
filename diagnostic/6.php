<?php
    require_once __DIR__ . "5.php";
    $pdo = db();
    $vilos = [
        'modele' => '',
        'reference' => '',
        'prix_jour' => ''
    ];
    if($_SERVER["REQUEST_SERVER"] === "POST"){
        $modele = $_POST["modele"];
        $reference = $_POST["reference"];
        $prix_jour = $_POST["prix_jour"];

        $st = $pdo->prepare("INSERT INTO velos (modele, reference, prix_jour) VALUES(?,?,?)");
    }


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Bike</title>
</head>
<body>

    <h1>Add a New Bike</h1>

    <form action="add.php" method="POST">

        <label for="modele">Model:</label>
        <input type="text" id="modele" name="modele" required>
        <br><br>

        <label for="reference">Reference:</label>
        <input type="text" id="reference" name="reference" required>
        <br><br>

        <label for="price">Price:</label>
        <input type="number" id="price" name="price" step="0.01" required>
        <br><br>

        <button type="submit">Add Bike</button>

    </form>

    <br>

    <a href="5.php">Back to Bike List</a>

</body>
</html>
<?php
    require_once __DIR__ . "/5.php";
    $pdo = db();

    $st = $pdo->prepare("SELECT locations.client AS client, locations.prix_total AS prix, velos.modele AS modele FROM locations JOIN velos ON locations.velo_id = velos.id");
    $st->execute();
    $locations = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rentals</title>
</head>
<body>

    <h1>Rentals</h1>

    <table border="1">
        <tr>
            <th>Client</th>
            <th>Bike</th>
            <th>Total price</th>
        </tr>

        <?php foreach ($locations as $location): ?>
            <tr>
                <td><?= htmlspecialchars($location["client"]) ?></td>
                <td><?= htmlspecialchars($location["modele"]) ?></td>
                <td><?= $location["prix"] / 100 ?> MAD</td>
            </tr>
        <?php endforeach; ?>
    </table>

    <br>

    <a href="5.php">Back to Bike List</a>

</body>
</html>
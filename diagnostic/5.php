<?php
    $dbname = "velo_nador";
    $host = "localhost";
    $username = "root";
    $password = "";
    function db(){
        global $dbname, $host , $username, $password;
        try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",$username,$password
        );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOExpresion $th) {
            die("Fatal Connection Database");
        }
    }
    function e($input){
        return htmlspecialchars($input);
    }
    $pdo = db();
    $st = $pdo->prepare("SELECT * FROM velos");
    $st->execute();
    $vilo = $st->fetchAll(PDO::FETCH_ASSOC);
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Velo Nador</title>
</head>
<body>

    <h1>List of Bikes</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Modele</th>
                <th>Price</th>
            </tr>
        </thead>
        
        <tbody>
            <?php foreach ($vilo as $v):?>
            <tr>
                <td><?= e($v['modele']) ?></td>
                <td><?= e($v['prix_jour']) ?></td>
            </tr>
            <?php endforeach?>
        </tbody>
    </table>

</body>
</html>
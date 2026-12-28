<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>validation</title>
</head>
<body>
    <form method="POST" action="">
        <label for="number">Number:</label>
        <input type="text" id="number" name="number" required>
        <button type="submit">Send</button>
    </form>
    <?php
        if(isset($_POST["number"])){
            $number = $_POST["number"];
            if($number < 1000 ||         $number > 50000 || !is_numeric($number)){
                echo "Fatal";
                exit;
            }
            echo $number;
        }
    ?>
</body>
</html>
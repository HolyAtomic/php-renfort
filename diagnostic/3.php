<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Diagnostic</title>
</head>
<body>

    <form method="POST" action="">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
        <button type="submit">Send</button>
    </form>
    <?php
    if(isset($_POST["name"])){
        $name = $_POST["name"];
        echo "Hello $name";
    }
    ?>
</body>
</html>
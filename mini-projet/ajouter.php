<?php 
    require_once __DIR__ . "/db.php";
    require_once __DIR__ . "/fonctions.php";
    $pdo = db();
    $errs = [];
    $vilos = [
        'nom' => '',
        'stock' => '',
        'prix_jour' => ''
    ];
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $vilos['nom'] = $_POST['nom'];
        $vilos['stock'] = $_POST['stock'];
        $vilos['prix_jour'] = $_POST['prix_jour'];
        $errs = validerAccessoire($vilos);
        if(empty($errs)){
            $st = $pdo->prepare("INSERT INTO accessoires(nom, stock, prix_jour) VALUES(?,?,?)");
            $st->execute([$vilos['nom'], $vilos['stock'], $vilos['prix_jour']]);
            redirect('index.php');
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add an accessory</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <main class="max-w-lg mx-auto p-6">

        <h1 class="text-2xl font-bold mb-6">Add an accessory</h1>
        <?php foreach($errs as $err): ?>
            <p class="text-red-600 mb-2"><?= e($err) ?></p>
        <?php endforeach; ?>
        <form method="post" class="bg-white rounded shadow p-6 space-y-4">
            <div>
                <label for="nom" class="block font-medium mb-1">Name</label>
                <input type="text" id="nom" name="nom" value="<?= e($vilos['nom']) ?>" class="w-full border border-gray-300 rounded px-3 py-2"required >
            </div>
            <div>
                <label for="prix_jour" class="block font-medium mb-1">Price per day (in centimes)</label>
                <input type="number" id="prix_jour" name="prix_jour" value="<?= e($vilos['prix_jour']) ?>" class="w-full border border-gray-300 rounded px-3 py-2"required >
            </div>
            <div>
                <label for="stock" class="block font-medium mb-1">Stock</label>
                <input type="number" id="stock" name="stock" value="<?= e($vilos['stock']) ?>" class="w-full border border-gray-300 rounded px-3 py-2" required >
            </div>
            <div class="flex items-center gap-4">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 cursor-pointer">Save</button>
                <a href="index.php" class="text-gray-600 hover:underline">Back to the list</a>
            </div>
        </form>

    </main>
</body>
</html>
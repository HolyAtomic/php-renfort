<?php
    require_once __DIR__ . "/db.php";
    require_once __DIR__ . "/fonctions.php";

    $pdo = db();
    $st = $pdo->prepare("SELECT * FROM accessoires");
    $st->execute();
    $accessoires = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accessories</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <main class="max-w-4xl mx-auto p-6">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Accessories</h1>
            <a href="ajouter.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add an accessory</a>
        </div>

        <form method="get" action="index.php" class="flex gap-2 mb-6">
            <input type="text" name="q" placeholder="Search by name" value="" class="flex-1 bg-white border border-gray-300 rounded px-3 py-2">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700">Search</button>
        </form>

        <table class="w-full bg-white rounded shadow text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">Name</th>
                    <th class="p-3">Price</th>
                    <th class="p-3">Stock</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($accessoires as $v): ?>
                <tr class="border-t border-gray-200">
                    <td class="p-3"><?= e($v['nom']) ?></td>
                    <td class="p-3"><?= e(formatPrix($v['prix_jour'])) ?></td>
                    <td class="p-3">
                        <?php if ($v['stock'] == 0): ?>
                            <span class="text-red-600 font-medium">Out of stock</span>
                        <?php else: ?>
                            <?= e($v['stock']) ?>
                        <?php endif; ?>
                    </td>
                    <td class="p-3">
                        <div class="flex items-center gap-4">
                            <a href="modifier.php?id=<?= e($v['id']) ?>" class="text-blue-600 hover:underline">Edit</a>
                            <form method="post" action="supprimer.php">
                                <input type="hidden" name="id" value="<?= e($v['id']) ?>">
                                <button type="submit" class="text-red-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </main>
</body>
</html>
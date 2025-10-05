<?php
require "../includes/product-class.php";

$product = new Product();
$producten = $product->getAllProducts();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Producten Overzicht</title>
</head>
<body>
    <h2>Producten Overzicht</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Omschrijving</th>
            <th>Prijs per stuk</th>
            <th>Foto</th>
            <th>Acties</th>
        </tr>

        <?php foreach ($producten as $prod): ?>
            <tr>
                <td><?= $prod['productenID'] ?></td>
                <td><?= $prod['omschrijving'] ?></td>
                <td><?= $prod['prijs_per_stuk'] ?></td>
                <td><img src="../uploads/<?= $prod['foto'] ?>" alt="<?= $prod['omschrijving'] ?>" width="100"></td>
                <td>
                    <a href="./edit-product.php?id=<?= $prod['productenID'] ?>">Bewerken</a> |
                    <a href="./delete-product.php?id=<?= $prod['productenID'] ?>">Verwijderen</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="insert-product.php">Nieuw product toevoegen</a>
</body>
</html>

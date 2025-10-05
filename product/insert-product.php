<?php
require "../includes/product-class.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $product = new Product();

    $omschrijving = htmlspecialchars($_POST['omschrijving']);
    $prijsPerStuk = htmlspecialchars($_POST['prijs_per_stuk']);

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $foto = $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/" . $foto);
    } else {
        $foto = "";
    }

    $inserted = $product->insertProduct($omschrijving, $foto, $prijsPerStuk);
    if($inserted) {
        echo "Product added succesfully.";
    } else {
        echo "Failed to add product.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Insert Product</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="text" name="omschrijving" placeholder="Product beschrijving" required><br>
        <input type="number" name="prijs_per_stuk" placeholder="Prijs per Stuk" required><br>
        <input type="file" name="foto" accept="image/*" required><br>
        <input type="submit" name="submit" value="Voeg Product" required><br>
    </form>

    <a href="view-product.php">Bekijk Bijgevoegd Producten</a>
</body>
</html> 

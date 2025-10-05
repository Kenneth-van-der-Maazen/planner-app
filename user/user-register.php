<?php
require "../includes/user-class.php";


try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $sql = new User();

        // XSS protection
        // $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);

        $sql->registerUser($email, $password);
        echo "<br>Registratie is gelukt!";
        header("refresh:2, url = user-login.php");
        exit();
    } 
}catch (Exception $e) {
    echo "An error has occurred: " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <title>Account maken</title>
</head>
<body class="container mt-5">
    <h2>Account registratie</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="E-mail" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button type="submit" class="btn btn-primary">Registreren</button>
        
        <!-- <input type="submit"> -->
    </form>
    <p class="mt-3"><a href="user-login.php">Inloggen met een bestaand account?</a></p>
</body>
</html>
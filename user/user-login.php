<?php
require '../includes/user-class.php';
session_start();

try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $user = new User();

        // XSS protection
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);

        // Haalt de gebruikers account op via e-mail
        $userData = $user->loginUser($email);

        if ($userData && password_verify($password, $userData['password_hash'])) {
            $_SESSION['login_status'] = true;
            $_SESSION['user_id'] = $userData['user_id'];
            $_SESSION['email'] = $userData['email'];
            $_SESSION['role'] = $userData['role'];

            // Haal de gekoppelde werknemer op (indien aanwezig)
            if (!empty($userData['employee_id'])) {
                $employeeData = $user->getEmployeeById((int)$userData['employee_id']);
                if ($employeeData) {
                    $_SESSION['employee'] = $employeeData;
                    $_SESSION['user_name'] = $employeeData['first_name'];
                    $_SESSION['user_fullname'] = $employeeData['first_name'] . ' ' . $employeeData['last_name'];
                }
            }

            // Doorsturen
            echo "<br>Welkom, " . htmlspecialchars($employeeData['first_name']) . "👋";
            header("refresh:2, url = ../index.php");
            exit;
        } else {
            $error = "Ongeldig e-mailadres of wachtwoord.";
        }
    }
} catch (Exception $e) {
    echo "Er is een fout opgetreden: " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <title>Login | Test</title>
</head>
<body class="container mt-5">
    <h2>Inloggen</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="mt-3">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="E-mailadres" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Wachtwoord" required>
        </div>
        <button type="submit" class="btn btn-primary">Inloggen</button>
    </form>

    <p class="mt-3"><a href="user-register.php">Nog geen account?</a></p>

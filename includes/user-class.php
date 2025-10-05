<?php
require 'db.php';

class User {
    private $pdo;

    public function __construct(){
        $this->pdo = new Database();
    }

    // Functie om nieuwe gebruikers te registreren
    public function registerUser(String $email, String $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->pdo->execute(
            "INSERT INTO users (email, password_hash)
             VALUES (:email, :password)",
            [
                "email"=>$email, 
                "password"=>$hash
            ]
        );        
    }

    // Inloggen op basis van e-mailadres
    public function loginUser(string $email) {
        $stmt = $this->pdo->execute(
            "SELECT * FROM users WHERE email = :email LIMIT 1", 
            ["email"=>$email]
        );

        // Retourneer de rij als associatieve array
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Haalt de gekoppelde werknemer gegevens op via employee_id
    public function getEmployeeById(int $employee_id) {
        $stmt = $this->pdo->execute(
            "SELECT * FROM employees WHERE employee_id = :employee_id",
            ["employee_id" => $employee_id]
        );
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

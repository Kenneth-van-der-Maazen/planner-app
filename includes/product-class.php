<?php
require "db.php";

class Product{
    private $pdo;

    public function __construct(){
        $this->pdo = new DB();
    }

    public function insertProduct(string $omschrijving, string $foto, float $prijsPerStuk): PDOStatement|false {
        return $this->pdo->run("INSERT INTO producten (omschrijving, foto, prijs_per_stuk) VALUES (:omschrijving, :foto, :prijs_per_stuk)",[":omschrijving" => $omschrijving, ":foto" => $foto, ":prijs_per_stuk" => $prijsPerStuk]);
    }

    public function getAllProducts(): array{
        return $this->pdo->run("SELECT * FROM producten")->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

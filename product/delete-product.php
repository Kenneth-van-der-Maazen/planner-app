<?php
require '../includes/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Geen product ID meegegeven.");
}

echo "<h2>Product Verwijderen</h2>";
echo "<p>Hier kun je later product met ID: " . htmlspecialchars($id) . " verwijderen.</p>";

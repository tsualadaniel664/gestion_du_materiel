<?php
// paramettre de connexion ala base
$host = 'localhost';
$dbname = 'gestion_du_materiel';
$username = 'root';
$password = '';

// Créer une connexion à la base de données en utilisant PDO
try {
    $connexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
    exit();
}
?>
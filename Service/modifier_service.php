<?php
session_start();
include('../dbconnexion.php');
$id = $_GET['id'];

// Vérification si les données sont envoyées via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_service = $_POST['nom_service'];
    $description = $_POST['description'];

    $sql = "UPDATE service SET nom_service = :nom_service, description = :description WHERE id_service = :id";
    $stmt = $connexion->prepare($sql);

    // Liaison des paramètres
    $stmt->bindParam(':nom_service', $nom_service);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    // Exécution de la requête
    $stmt->execute();

    $msg= "Modification éffectuée avec success ✅";
    $url="Service/service.php";    
    header("location:../message.PHP?msg=$msg&color=y&url=$url");

}
?>
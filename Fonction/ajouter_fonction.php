<?php
include('../dbconnexion.php');
session_start();



$id_service = $_POST['id_service'];
$nom_fonction = $_POST['nom_fonction'];
$description = $_POST['description'];
  

    // Préparation de la requête SQL avec des paramètres pour éviter les injections SQL
    $sql = "INSERT INTO fonction (id_service, nom_fonction, description)
    VALUES (:id_service, :nom_fonction, :description)";
    $stmt = $connexion->prepare($sql);

    // Liaison des paramètres
    $stmt->bindParam(':id_service', $id_service);
    $stmt->bindParam(':nom_fonction', $nom_fonction);
    $stmt->bindParam(':description', $description);
    // Exécution de la requête SQL
    $stmt->execute();
    header('Location: fonction.php');
    $msg= "Ajout éffectuée avec success ✅";
    $url="Fonction/fonction.php";    
    header("location:../message.PHP?msg=$msg&color=v&url=$url");
    // echo "Ajout éffectuée avec success ✅";
// Fermeture de la connexion
$connexion = null;
?>

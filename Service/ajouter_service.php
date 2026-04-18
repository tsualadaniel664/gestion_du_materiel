<?php
include('../dbconnexion.php');
session_start();

    $nom_service = $_POST['nom_service'];
    $description = $_POST['description'];
  

    // Préparation de la requête SQL avec des paramètres pour éviter les injections SQL
    $sql = "INSERT INTO service (nom_service, description)
            VALUES (:nom_service, :description)";
    $stmt = $connexion->prepare($sql);

    // Liaison des paramètres
    $stmt->bindParam(':nom_service', $nom_service);
    $stmt->bindParam(':description', $description);
    // Exécution de la requête SQL
    $stmt->execute();
    // header('Location: service.php');
    echo "Enregistrement créé avec succès";
    $msg= "Ajout éffectué avec success ✅";
    $url="Service/service.php";    
    header("location:../message.PHP?msg=$msg&color=v&url=$url");

// Fermeture de la connexion
$connexion = null;
?>

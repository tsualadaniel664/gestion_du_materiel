<?php
include('../dbconnexion.php');
session_start();
    $nom_materiel = $_POST['nom_materiel'];
    $date_entre = $_POST['date_entre'];
    $quantite = $_POST['quantite'];
    $categorie = $_POST['categorie'];
    $description= $_POST['description'];
    
  
    $sql = "INSERT INTO enregistrer_le_stock (nom_materiel, date_entre, quantite, categorie, description )
            VALUES (:nom_materiel, :date_entre, :quantite, :categorie, :description )";
    $stmt = $connexion->prepare($sql);

    $stmt->bindParam(':nom_materiel', $nom_materiel);
    $stmt->bindParam(':date_entre', $date_entre);
    $stmt->bindParam(':quantite', $quantite);
    $stmt->bindParam(':categorie', $categorie);
    $stmt->bindParam(':description', $description);

    $stmt->execute();
    $msg= "Ajout éffectuée avec success ✅";
    $url="Gerant/gerant.php";    
    header("location:../message.PHP?msg=$msg&color=v&url=$url");
    // echo "success";


// Fermeture de la connexion
$connexion = null;
?>

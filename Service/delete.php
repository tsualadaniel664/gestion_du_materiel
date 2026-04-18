<?php
    include("../dbconnexion.php");

try{
    // Vérifier si une opération de suppression a été demandée
    if (isset($_GET['sup'])) {
        $stock = (int)$_GET['sup']; // Convertir en entier pour éviter les injections SQL
        $sql = "DELETE FROM service WHERE id_service = :id_service"; // Corriger la syntaxe SQL
        $deleteuser = $connexion->prepare($sql);
        $deleteuser->bindParam(':id_service', $stock, PDO::PARAM_INT); // Lier le paramètre
        $deleteuser->execute();

        // Rediriger après la suppression
        header('Location: service.php');
        exit(); // Ajouter exit pour arrêter l'exécution du script après la redirection
    }

    echo "Enregistrement supprimé avec succès"; // Message de succès après la suppression
}catch(Exception $e){
    echo "".$e->getMessage()."";
}
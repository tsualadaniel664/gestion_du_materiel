<?php
session_start();
include('../dbconnexion.php');

if (!isset($_GET['id_fonction'])) { // Vérifier si l'ID est présent
    die("ID de fonction manquant."); // Message d'erreur clair
}

$id_fonction = $_GET['id_fonction']; // Utiliser un nom de variable plus clair

// Vérification si les données sont envoyées via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_fonction = $_POST['nom_fonction'];
    $id_service = $_POST['id_service'];
    $description = $_POST['description'];

    $sql = "UPDATE fonction SET nom_fonction = :nom_fonction, id_service = :id_service, description = :description WHERE id_fonction = :id_fonction";
    $stmt = $connexion->prepare($sql);

    // Liaison des paramètres (avec types)
    $stmt->bindParam(':nom_fonction', $nom_fonction, PDO::PARAM_STR);
    $stmt->bindParam(':id_service', $id_service, PDO::PARAM_INT);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->bindParam(':id_fonction', $id_fonction, PDO::PARAM_INT); // Utiliser $id_fonction

    // Exécution de la requête et gestion des erreurs
    try {
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            // echo "Mise à jour réussie !";
            $msg= "Modification éffectuée avec success ✅";
    $url="Fonction/fonction.php";    
    header("location:../message.PHP?msg=$msg&color=y&url=$url");

        } else {
            echo "Aucune modification effectuée.";
        }
    } catch (PDOException $e) {
        echo "Erreur lors de la mise à jour : " . $e->getMessage();
        // Enregistrer l'erreur dans un fichier de logs
        exit;
    }

}
?>
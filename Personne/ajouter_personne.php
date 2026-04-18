<?php
include('../dbconnexion.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Vérification des champs obligatoires
        if (empty($_POST['nom']) || empty($_POST['matricule']) || empty($_POST['telephone']) || empty($_POST['email']) || empty($_POST['id_fonction']) || empty($_POST['id_service'])) {
            throw new Exception("Veuillez remplir tous les champs.");
        }
        

        $nom = htmlspecialchars($_POST['nom']);
        $matricule = htmlspecialchars($_POST['matricule']);
        $telephone = htmlspecialchars($_POST['telephone']);
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        $id_fonction = (int) $_POST['id_fonction'];
        $id_service = (int) $_POST['id_service'];

        if (!$email) {
            throw new Exception("Adresse email invalide.");
        }

        // Gestion de l'upload de la photo
        $nomPhoto = null;
        if (!empty($_FILES['photo']['name'])) {
            $imageTemp = $_FILES['photo']['tmp_name'];
            $imageType = $_FILES['photo']['type'];
            $imageSize = $_FILES['photo']['size'];

            // Vérifie le type de fichier autorisé
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($imageType, $allowedTypes)) {
                throw new Exception("Type de fichier non autorisé. Formats acceptés : JPEG, PNG, GIF.");
            }

            // Vérifie la taille du fichier (max 2 Mo)
            if ($imageSize > 2 * 1024 * 1024) {
                throw new Exception("Fichier trop volumineux (max 2 Mo).");
            }

            // Génère un nom unique pour éviter les conflits
            $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $nomPhoto = uniqid('photo_', true) . '.' . $extension;
            $cheminPhoto = "../images/" . $nomPhoto;

            if (!move_uploaded_file($imageTemp, $cheminPhoto)) {
                throw new Exception("Échec du téléchargement de l'image.");
            }
        }

        // Préparation de la requête SQL
        $sql = "INSERT INTO personne (nom, matricule, telephone, email, photo, id_fonction, id_service)
                VALUES (:nom, :matricule, :telephone, :email, :photo, :id_fonction, :id_service)";
        $stmt = $connexion->prepare($sql);

        // Liaison des paramètres
        $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindParam(':matricule', $matricule, PDO::PARAM_STR);
        $stmt->bindParam(':telephone', $telephone, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':id_fonction', $id_fonction, PDO::PARAM_INT);
        $stmt->bindParam(':id_service', $id_service, PDO::PARAM_INT);
        $stmt->bindParam(':photo', $nomPhoto, PDO::PARAM_STR);

        // Exécution de la requête SQL
        if ($stmt->execute()) {
            header('Location: ../Admin.php');
            $msg= "Ajout éffectuée avec success ✅";
            $url="Admin.php";    
            header("location:../message.PHP?msg=$msg&color=v&url=$url");
        
            exit();
        } else {
            throw new Exception("Erreur lors de l'enregistrement.");
        }
    } catch (Exception $e) {
        echo "Erreur : " . $e->getMessage();
    }

    // Fermeture de la connexion
    $connexion = null;
} else {
    echo "Aucune donnée reçue.";
}
?>

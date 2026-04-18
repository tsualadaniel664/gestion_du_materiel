<?php
include('../dbconnexion.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Vérification des champs obligatoires (comme pour l'insertion)
        if (empty($_POST['nom']) || empty($_POST['matricule']) || empty($_POST['telephone']) || empty($_POST['email']) || empty($_POST['id_fonction']) || empty($_POST['id_service']) || empty($_POST['id_personne'])) {
            // throw new Exception("Veuillez remplir tous les champs.");
            $msg = "Veuillez remplir tous les champs";
            $url = "Admin.php";
            header("location:../message.PHP?msg=$msg&color=r&url=$url");
        }

        $id_personne = (int) $_POST['id_personne']; // Récupérer l'ID de la personne à modifier
        $nom = htmlspecialchars($_POST['nom']);
        $matricule = htmlspecialchars($_POST['matricule']);
        $telephone = htmlspecialchars($_POST['telephone']);
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        $id_fonction = (int) $_POST['id_fonction'];
        $id_service = (int) $_POST['id_service'];

        if (!$email) {
            throw new Exception("Adresse email invalide.");
        }

        // Gestion de l'upload de la photo (similaire à l'insertion)
        $nomPhoto = null;
        if (!empty($_FILES['photo']['name'])) {
            $imageTemp = $_FILES['photo']['tmp_name'];
            $imageType = $_FILES['photo']['type'];
            $imageSize = $_FILES['photo']['size'];

            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($imageType, $allowedTypes)) {
                throw new Exception("Type de fichier non autorisé. Formats acceptés : JPEG, PNG, GIF.");
            }

            if ($imageSize > 2 * 1024 * 1024) {
                throw new Exception("Fichier trop volumineux (max 2 Mo).");
            }

            $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $nomPhoto = uniqid('photo_', true) . '.' . $extension;
            $cheminPhoto = "../images/" . $nomPhoto;

            if (!move_uploaded_file($imageTemp, $cheminPhoto)) {
                throw new Exception("Échec du téléchargement de l'image.");
            }
        }

        // Requête SQL UPDATE (Utilisation de paramètres nommés)
        $sql = "UPDATE personne SET 
                    nom = :nom, 
                    matricule = :matricule, 
                    telephone = :telephone, 
                    email = :email, 
                    photo = :photo, 
                    id_fonction = :id_fonction, 
                    id_service = :id_service
                WHERE id_personne = :id_personne"; // Utiliser id_personne pour la clause WHERE

        $stmt = $connexion->prepare($sql);

        // Liaison des paramètres (y compris l'ID)
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':matricule', $matricule, PDO::PARAM_STR);
        $stmt->bindValue(':telephone', $telephone, PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':id_fonction', $id_fonction, PDO::PARAM_INT);
        $stmt->bindValue(':id_service', $id_service, PDO::PARAM_INT);
        $stmt->bindValue(':photo', $nomPhoto, PDO::PARAM_STR);
        $stmt->bindValue(':id_personne', $id_personne, PDO::PARAM_INT);

        // Exécution de la requête SQL
        if ($stmt->execute()) {
            $msg = "Modification éffectuée avec success ✅";
            $url = "Admin.php";
            header("location:../message.PHP?msg=$msg&color=y&url=$url");
            exit();
        } else {
            throw new Exception("Erreur lors de la modification.");
        }
    } catch (Exception $e) {
        echo "Erreur : " . $e->getMessage();
    }

    $connexion = null;
} else {
    echo "Aucune donnée reçue.";
}
?>
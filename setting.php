<?php
session_start();

// Connexion à la base de données avec PDO
$host = 'localhost';
$dbname = 'gestion_du_materiel';
$username = 'root';
$password = '';

try {
    $connexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Vérifier si la requête est POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier si l'ID est bien transmis
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        die("ID utilisateur manquant.");
    }

    // Récupération des données du formulaire
    $id = $_POST['id'];
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $old_photo = $_POST['old_photo']; // Photo actuelle dans la base

    // Gestion du mot de passe : ne modifier que si un nouveau est fourni
    if (!empty($_POST['mot_de_passe'])) {
        $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    } else {
        // Récupérer l'ancien mot de passe
        $stmt = $connexion->prepare("SELECT mot_de_passe FROM inscription WHERE id = ?");
        $stmt->execute([$id]);
        $mot_de_passe = $stmt->fetchColumn();
    }

    // Gestion de la photo
    $photo = $old_photo; // Garder l'ancienne photo par défaut

    if (!empty($_FILES['photo']['name'])) { // Vérifier si une nouvelle photo est téléchargée
        $target_dir = "images/";
        $photo_name = time() . "_" . basename($_FILES["photo"]["name"]); // Renommer l'image
        $target_file = $target_dir . $photo_name;
        
        // Vérification du format du fichier
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $extensions_autorisees = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $extensions_autorisees)) {
            die("Seuls les fichiers JPG, JPEG, PNG et GIF sont autorisés.");
        }

        // Déplacer le fichier uploadé
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $photo = $photo_name; // Met à jour avec la nouvelle photo

            // Supprimer l'ancienne photo du serveur si elle existe
            if (!empty($old_photo) && file_exists($target_dir . $old_photo)) {
                unlink($target_dir . $old_photo);
            }
        } else {
            die("Erreur lors de l'upload de l'image.");
        }
    }

    // Mise à jour des données avec requête sécurisée
    $sql = "UPDATE inscription SET 
            matricule = ?, 
            nom = ?, 
            prenom = ?, 
            email = ?, 
            telephone = ?, 
            mot_de_passe = ?, 
            photo = ? 
            WHERE id = ?";

    $stmt = $connexion->prepare($sql);
    $result = $stmt->execute([$matricule, $nom, $prenom, $email, $telephone, $mot_de_passe, $photo, $id]);

    // Vérifier si la mise à jour a réussi
    if ($result) {
        echo "<script>alert('Mise à jour réussie !');</script>";
    } else {
        echo "<script>alert('Erreur lors de la mise à jour');</script>";
    }
}
?>

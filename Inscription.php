
<?php
session_start();

// Paramètres de connexion à la base de données
$host = 'localhost';
$dbname = 'gestion_du_materiel';
$username = 'root';
$password = '';

try {
    $connexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
    exit();
}

$matricule = $_POST['matricule'] ?? "";
$mot_de_passe = $_POST['mot_de_passe'] ?? "";
$nom = $_POST['nom'] ?? "";
$telephone = $_POST['telephone'] ?? "";
$prenom = $_POST['prenom'] ?? "";
$email = $_POST['email'] ?? "";
$statut = $_POST['statut'] ?? "F";

$nomPhoto = $_FILES['photo']['name'] ?? "";
$imageTemp = $_FILES['photo']['tmp_name'] ?? "";
$imageType = $_FILES['photo']['type'] ?? "";

// Vérifie le type de fichier
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
if (in_array($imageType, $allowedTypes)) {
    move_uploaded_file($imageTemp, "images/" . basename($nomPhoto));

    // Hachage du mot de passe
    $hashedMotDePasse = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    $requete = "INSERT INTO inscription (matricule, mot_de_passe, nom, prenom, telephone, email, statut, photo) VALUES (?, ?, ?, ?, ?, ?,?,?)";
    $params = array($matricule, $hashedMotDePasse, $nom, $prenom, $telephone, $email, $statut, $nomPhoto);
    
    $resultat = $connexion->prepare($requete);
    $resultat->execute($params);

    header('Location: Connexion.php');
    exit();
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="Inscription.css">
    <link rel="shortcut icon" href="images/logo2-removebg-preview.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<br>

<div class="conteneur">
        <div class="title">INSCRIPTION</div>
        <form method="post" class="row g-3" enctype="multipart/form-data">
            <div class="details-utilisateur">
                <div class="boite-de-saisie">
                    <span class="details">Matricule</span>
                    <input type="text" name="matricule" class="form-control" id="inputEmail4" placeholder="Veuillez entrer votre matricule" required>

                </div>
                <div class="boite-de-saisie">
                    <span class="details">Mot de passe</span>
                    <input type="password" name="mot_de_passe" class="form-control" id="inputPassword4" placeholder="Veuillez entrer votre mot de passe" required>

                </div>
                <div class="boite-de-saisie">
                    <span class="details">Nom</span>
                    <input type="text" name="nom" class="form-control" id="inputAddress" placeholder="Veuillez entrer votre nom " required>
                </div>

                <div class="boite-de-saisie">
                    <span class="details">Tel</span>
                    <input type="number" name="telephone" class="form-control" id="inputAddress" placeholder="Veuillez entrer votre numero de téléphone" required>
                </div>

                <div class="boite-de-saisie">
                    <span class="details">Prenom</span>
                    <input type="text" name="prenom" class="form-control" id="inputAddress" placeholder="Veuillez entrer votre prenom" required>
                </div>

                <div class="boite-de-saisie">
                    <span class="details">Email</span>
                    <input type="email" name="email" class="form-control" id="inputAddress" placeholder="Veuillez entrer votre adresse email" required>
                </div>
                <div class="boite-de-saisie">
                    <span class="details">Statut</span>
                    <div class="input-group mb-3" id="statut">
                        <label class="input-group-text" for="inputGroupSelect01">Statut</label>
                        <select class="form-select" id="inputGroupSelect01" name="statut" required>
                            <option selected disabled>Choisir...</option>
                            <option value="administrateur">Administrateur</option>
                            <option value="gerant_de_stock">Gérant de stock</option>
                        </select>
                    </div>
                </div>
                <div class="boite-de-saisie">
                    <span class="details">Inserer une image</span>
                    <div class="mb-3">
                        <input class="form-control" name="photo" type="file" id="formFile" accept="image/*" required>
                    </div>
                </div>

                <a href="Connexion.php" class="conn"><p>Se connecter</p></a>

               
            </div>
            <div class="bouton">
                <button type="submit">S'inscrire</button>
            </div>
        </form>
    </div>

</body>
</html>
```


<?php
// Démarrer la session
session_start();

// Connexion à la base de données
$host = "localhost";  
$user = "root";       
$password = "";       
$dbname = "gestion_du_materiel"; 

$conn = new mysqli($host, $user, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $statut = htmlspecialchars($_POST['statut']);

    // Requête préparée pour éviter les injections SQL
    $sql = "SELECT mot_de_passe FROM inscription WHERE nom = ? AND statut = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("ss", $nom, $statut);
        $stmt->execute();
        $stmt->store_result();

        // Vérifier si un utilisateur correspond
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hash_mot_de_passe);
            $stmt->fetch();

            // Vérification du mot de passe
            if (password_verify($mot_de_passe, $hash_mot_de_passe)) {
                // Stocker les informations de l'utilisateur en session
                $_SESSION['nom'] = $nom;
                $_SESSION['statut'] = $statut;

                // Rediriger en fonction du statut
                if ($statut === "administrateur") {
                    header("Location: Admin.php");
                    exit();
                } elseif ($statut === "gerant_de_stock") {
                    header("Location: Gerant/gerant.php");
                    exit();
                } else {
                    // echo "Statut non reconnu.";
                    // header("Location: Erreur.php");
                    $msg= "Identifiant incorrect ❌🚫";
            $url="Connexion.php";    
            header("location:message.PHP?msg=$msg&color=r&url=$url");

                }
            } else {
                // echo "Mot de passe incorrect.";
                // header("Location: Erreur.php");
                $msg= "identifiant incorrect ❌🚫";
                $url="Connexion.php";    
                header("location:message.php?msg=$msg&color=r&url=$url");
            }
        } else {
            // echo "Aucun utilisateur trouvé avec ces informations.";
            // header("Location: Erreur.php");
            $msg= " identifiant incorrect ❌🚫";
            $url="Connexion.php";    
            header("location:message.php?msg=$msg&color=r&url=$url");
        }

        $stmt->close();
    } else {
        echo "Erreur dans la requête.";
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="Connexion.css">
    <link rel="shortcut icon" href="images/logo2-removebg-preview.png">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="container">
        <div class="form-box login">
            <form method="post">
                <h1>Connexion</h1>
                <div class="input-box">
                    <input type="text" name="nom" class="form-control" id="inputAddress" placeholder=" Entrez votre nom" required>
                    <i class="bx bxs-user"></i>
                </div>
                <div class="input-box">
                    <input type="password" name="mot_de_passe" class="form-control" id="inputPassword4" placeholder="Entrez votre mot de passe" required>
                    <i class="bx bxs-lock-alt"></i>
                </div>

                <div class="input-group mb-3">
                    <label class="input-group-text" for="inputGroupSelect01">Statut</label>
                    <select class="form-select" id="inputGroupSelect01" name="statut">
                        <option selected>Choisir...</option>
                        <option value="administrateur">Administrateur</option>
                        <option value="gerant_de_stock">Gérant de stock</option>
                    </select>
                </div>
<br>
                <div class="forgot-link">
                    <a href="#">Mot de passe oublié ?</a>
                </div>
                <button type="submit" class="btn1">Se connecter</button>
                <!-- <a href="inscription.php"><p>S'inscrire</p></a> -->
                 <br>
                 <br>
                <div class="social-icons">
                    <a href="#"><i class="bx bxl-google"></i></a>
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-github"></i></a>
                    <a href="#"><i class="bx bxl-linkedin"></i></a>
                </div>
            </form>

        </div>


        <div class="toggle-box">
            <div class="images">
                <!-- <img src="images/img.png" alt=""> -->
            </div>
            <div class="toggle-panel toggle-left">
                <!-- <h1>Hello, Welcome to you</h1> -->
                <!-- <p>Systeme de gestion du materiel</p> -->
                <!-- <button class="btn register-btn">Basculer</button> -->
                 <!-- <p>ISH</p> -->
                  <div class="division">
                 <img src="images/ISH 2.png" alt="" class="picture">
                 </div>
            </div>
            <div class="toggle-panel toggle-right">
            <h1>Hello, Welcome to you</h1>
            <p>Systeme de gestion du materiel</p>
                <button class="btn login-btn">Basculer</button>
            </div>
        </div>
    </div>
</div>

<script src="Connexion.js"></script>
</body>
</html>

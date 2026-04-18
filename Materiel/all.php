<?php

// Informations de connexion à la base de données
$servername = "localhost"; // Remplacez par votre serveur
$username = "root"; // Remplacez par votre nom d'utilisateur
$password = ""; // Remplacez par votre mot de passe
$dbname = "gestion_du_materiel";

// Créer une connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("La connexion a échoué : " . $conn->connect_error);
}

// Récupérer les données du formulaire (ou d'une autre source)
$id_materiel = $_POST['id']; // Assurez-vous que votre formulaire a un champ 'id_materiel'
$id_personne = $_POST['id_personne']; // Assurez-vous que votre formulaire a un champ 'id_personne'
$date_affectation = $_POST['date_affectation']; // Assurez-vous que votre formulaire a un champ 'date_affectation'
$duree = $_POST['duree']; // Assurez-vous que votre formulaire a un champ 'duree'
$quantite_affectee = $_POST['quantite']; // Assurez-vous que votre formulaire a un champ 'quantite_affectee'

// Vérifier la quantité disponible
$sql_check_stock = "SELECT quantite FROM enregistrer_le_stock WHERE id = ?";
$stmt_check_stock = $conn->prepare($sql_check_stock);
$stmt_check_stock->bind_param("i", $id_materiel);
$stmt_check_stock->execute();
$result_check_stock = $stmt_check_stock->get_result();

if ($result_check_stock->num_rows > 0) {
    $row_stock = $result_check_stock->fetch_assoc();
    $stock_disponible = $row_stock['quantite'];

    if ($stock_disponible >= $quantite_affectee) {
        // Mettre à jour la quantité dans enregistrer_le_stock
        $sql_update_stock = "UPDATE enregistrer_le_stock SET quantite = quantite - ? WHERE id = ?";
        $stmt_update_stock = $conn->prepare($sql_update_stock);
        $stmt_update_stock->bind_param("ii", $quantite_affectee, $id_materiel);
        $stmt_update_stock->execute();

        // Insérer l'affectation dans la table affecter
        $sql_insert_affectation = "INSERT INTO affecter (id, id_personne, date_affectation, duree, quantite) VALUES (?, ?, ?, ?, ?)";
        $stmt_insert_affectation = $conn->prepare($sql_insert_affectation);
        $stmt_insert_affectation->bind_param("iiisi", $id_materiel, $id_personne, $date_affectation, $duree, $quantite_affectee);
        $stmt_insert_affectation->execute();

      


        // echo "Matériel affecté avec succès.";
        $msg= "Nouvel affectation éffectué avec success ✅";
$url="Materiel/affecter.php";    
header("location:../message.PHP?msg=$msg&color=v&url=$url");
    } else {
        // echo "Quantité insuffisante en stock.";
        $msg= "Quantité insuffisante en stock ❌🚫";
$url="Materiel/affecter.php";    
header("location:../message.PHP?msg=$msg&color=r&url=$url");
    }
} else {
    // echo "Matériel non trouvé.";
    $msg= "Matériel non trouvé ❌🚫";
$url="Materiel/affecter.php";    
header("location:../message.PHP?msg=$msg&color=r&url=$url");
}

// Fermer les déclarations et la connexion
$stmt_check_stock->close();
$stmt_update_stock->close();
$stmt_insert_affectation->close();
$conn->close();

?>

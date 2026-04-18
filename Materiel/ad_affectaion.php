<?php

// Informations de connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gestion_du_materiel";

// Créer une connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("La connexion a échoué : " . $conn->connect_error);
}

// Vérifier si les données sont bien envoyées
if (
    isset($_POST['id']) && isset($_POST['id_personne']) &&
    isset($_POST['date_affectation']) && isset($_POST['duree']) &&
    isset($_POST['quantite'])
) {
    $id_materiel = $_POST['id'];
    $id_personne = $_POST['id_personne'];
    $date_affectation = $_POST['date_affectation'];
    $duree = $_POST['duree'];
    $quantite_affectee = $_POST['quantite'];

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
            // Début de la transaction
            $conn->begin_transaction();

            try {
                // Mettre à jour la quantité dans enregistrer_le_stock
                $sql_update_stock = "UPDATE enregistrer_le_stock SET quantite = quantite - ? WHERE id = ?";
                $stmt_update_stock = $conn->prepare($sql_update_stock);
                $stmt_update_stock->bind_param("ii", $quantite_affectee, $id_materiel);
                $stmt_update_stock->execute();

                // Vérifier si la quantité restante est 0 et mettre à jour le statut
                $sql_check_new_stock = "SELECT quantite FROM enregistrer_le_stock WHERE id = ?";
                $stmt_check_new_stock = $conn->prepare($sql_check_new_stock);
                $stmt_check_new_stock->bind_param("i", $id_materiel);
                $stmt_check_new_stock->execute();
                $result_check_new_stock = $stmt_check_new_stock->get_result();
                $row_new_stock = $result_check_new_stock->fetch_assoc();

                if ($row_new_stock['quantite'] == 0) {
                    $sql_update_status = "UPDATE enregistrer_le_stock SET statut = 'Stock Ecoulé' WHERE id = ?";
                    $stmt_update_status = $conn->prepare($sql_update_status);
                    $stmt_update_status->bind_param("i", $id_materiel);
                    $stmt_update_status->execute();
                }

                // Insérer l'affectation dans la table affecter
                $sql_insert_affectation = "INSERT INTO affecter (id, id_personne, date_affectation, duree, quantite) VALUES (?, ?, ?, ?, ?)";
                $stmt_insert_affectation = $conn->prepare($sql_insert_affectation);
                $stmt_insert_affectation->bind_param("iiisi", $id_materiel, $id_personne, $date_affectation, $duree, $quantite_affectee);
                $stmt_insert_affectation->execute();

                // Valider la transaction
                $conn->commit();

                $msg = "Nouvelle affectation effectuée avec succès ✅";
                $url = "Materiel/affecter.php";
                header("location:../message.php?msg=$msg&color=v&url=$url");
            } catch (Exception $e) {
                $conn->rollback();
                $msg = "Erreur lors de l'affectation ❌🚫";
                $url = "Materiel/affecter.php";
                header("location:../message.php?msg=$msg&color=r&url=$url");
            }
        } else {
            $msg = "Quantité insuffisante en stock ❌🚫";
            $url = "Materiel/affecter.php";
            header("location:../message.php?msg=$msg&color=r&url=$url");
        }
    } else {
        $msg = "Matériel non trouvé ❌🚫";
        $url = "Materiel/affecter.php";
        header("location:../message.php?msg=$msg&color=r&url=$url");
    }

    // Fermer les déclarations
    $stmt_check_stock->close();
    $stmt_update_stock->close();
    $stmt_insert_affectation->close();
    if (isset($stmt_update_status)) {
        $stmt_update_status->close();
    }
} else {
    $msg = "Données invalides ❌🚫";
    $url = "Materiel/affecter.php";
    header("location:../message.php?msg=$msg&color=r&url=$url");
}

// Fermer la connexion
$conn->close();

?>

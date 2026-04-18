<?php
session_start();

// --- 1. Inclusion de la connexion à la base de données ---
include('dbconnexion.php');

// --- 2. Récupération et Sécurisation de l'ID Personne ---
$cpt = (int)$_GET['cpt'];

// --- 3. Vérification de la Session ---
if (empty($_SESSION['statut'])) {
    header('location: Connexion.php');
    exit();
}

// --- 4. Requête SQL pour l'Agrégation ---
$equipement = "SELECT
    P.nom,
    E.nom_materiel,
    MAX(A.date_affectation) AS Date_Derniere_Affectation,
    SUM(A.quantite) AS Quantite_Totale
FROM
    personne P
JOIN
    affecter A ON P.id_personne = A.id_personne
JOIN
    enregistrer_le_stock E ON A.id = E.id
WHERE
    P.id_personne = $cpt
GROUP BY
    E.nom_materiel, P.nom";

$reult_equipement = $connexion->query($equipement);

// Optionnel : Récupérer le nom et la photo de la personne pour l'affichage du titre
$personne_info = $connexion->query("SELECT nom, photo FROM personne WHERE id_personne = $cpt")->fetch(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Équipement Affecté</title>
    <link rel="stylesheet" href="equipement.css"> 
    <link rel="shortcut icon" href="images/logo2-removebg-preview.png">
    
    <link href="DataTables/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fa; /* Arrière-plan clair */
            padding-top: 20px;
        }
        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); /* Ombre légère */
        }
        .header-profil {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
        }
        .header-profil img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #0d6efd; /* Bordure bleue pour l'image */
            margin-right: 20px;
        }
        .header-profil h3 {
            margin: 0;
            color: #343a40;
            font-weight: 600;
        }
        h4 {
            color: #0d6efd; /* Couleur Bootstrap primaire */
            font-weight: 500;
            margin-top: 20px;
            margin-bottom: 15px;
            border-left: 5px solid #0d6efd;
            padding-left: 10px;
        }
        /* Style spécifique pour la table DataTable */
        #data th {
            background-color: #0d6efd; /* Fond bleu pour les en-têtes */
            color: white;
            font-weight: 700;
        }
        #data tbody tr:hover {
            background-color: #e2f0ff; /* Survol des lignes */
            cursor: pointer;
        }

        .container-custom a i {
            text-decoration: none;
            color: green;
            font-size: 25px;
        }
    </style>
</head>
<body>

<div class="container-custom">
    
        <a href="admin.php"><i class="bi bi-arrow-left-circle"></i></a><br>


    <div class="header-profil">
        <br>
        <?php if ($personne_info) { ?>
            <img src="images/<?php echo htmlspecialchars($personne_info['photo'])?>" alt="Photo de l'utilisateur">
            <h3>Nom : <?php echo htmlspecialchars($personne_info['nom']) ?></h3>
        <?php } else { ?>
            <i class="bi bi-person-circle fs-1 text-danger"></i>
            <h3>Personne introuvable</h3>
        <?php } ?>
    </div>
        
    <h4><i class="bi bi-list-check"></i> Visualisation du Matériel Affecté (Quantités Agrégées)</h4>

    <div class="table-responsive">
        <table class="table table-striped table-bordered" id="data">
            <thead>
                <tr>
                    <th>Matériels</th>
                    <th class="text-center">Quantités Totales Affectées</th>
                    <th>Date de Dernière Affectation</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($reult_equipement && $reult_equipement->rowCount() > 0) {
                    while ($stockage = $reult_equipement->fetch(PDO::FETCH_ASSOC)) { 
                        ?>
                        <tr>
                            <td><i class="bi bi-cpu"></i> <?php echo htmlspecialchars($stockage['nom_materiel']) ?></td>
                            <td class="text-center"><span class="badge bg-success"><?php echo htmlspecialchars($stockage['Quantite_Totale']) ?></span></td>
                            <td><?php echo htmlspecialchars($stockage['Date_Derniere_Affectation']) ?></td>
                        </tr>
                    <?php 
                    } 
                } else {
                    ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            <i class="bi bi-box-seam fs-4 d-block mb-2"></i>
                            Aucun matériel n'est actuellement affecté à cette personne.
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

</div> <script src="DataTables/datatables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
   <script src="DataTables/datatables.min.js"></script>
    <script>
        let table = new DataTable('#data', {
             // Options de DataTables (ex: désactiver le tri par défaut)
            "paging": true,
            "searching": true,
            "ordering": true,
            "info": true
        });
    </script>
</body>
</html>
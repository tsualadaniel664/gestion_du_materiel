<?php
 session_start();
 include('../dbconnexion.php');
 if ((empty($_SESSION['statut']) )) {
 header('location: ../Connexion.php');
 }

 $requp_photo = "SELECT photo, nom FROM  inscription WHERE statut = 'administrateur' ";
 $resul_photo = $connexion->query($requp_photo);
 

 $requ_quantite = "SELECT COUNT(*) AS quantite FROM  enregistrer_le_stock";
$quantite = $connexion->query($requ_quantite);

$requ_personne = "SELECT p.id_personne, p.nom, s.nom_service, f.nom_fonction, p.matricule, p.telephone, p.email, p.photo
FROM personne P, service s, fonction f 
WHERE p.id_service = s.id_service
AND p.id_fonction = f.id_fonction";
$resul_personne = $connexion->query($requ_personne);

// $req_affecter = " SELECT p.id_personne, p.nom, p.photo, e.id, e.nom_materiel, a.date_affectation, a.duree, a.quantite, a.id_materiel_affecte
//    FROM personne p, enregistrer_le_stock e, affecter a 
//    WHERE a.id_personne = p.id_personne
//    AND a.id = e.id 
//    AND a.id_materiel_affecte = a.id_materiel_affecte";
// $result_affecter = $connexion->query($req_affecter)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affecter</title>
    <link rel="stylesheet" href="affecter.css">
    <link rel="shortcut icon" href="../images/logo2-removebg-preview.png">
    <link href="../DataTables/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        .modal-content {
            border-radius: 15px;
        }
        .modal-header {
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
        .profile-container {
            position: relative;
            display: inline-block;
        }
        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
        }
        .edit-icon {
            position: absolute;
            bottom: 0;
            right: 0;
            background: purple;
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid white;
        }
        .form-label {
            color: purple;
            font-weight: bold;
        }
        #file-input {
            display: none;
        }
    </style>

</head>
<body>

<div class="sidebar">
        <div class="logo">
            <ul class="menu">
                    <a href="#" class="pop">
                        <img src="../images/ISH 2.png" alt="">
                        <!-- <span>ISH</span> -->
                    </a>
                <li  class="active">
                    <a href="../Admin.php">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="materiel.php">
                        <i class="bi bi-tools"></i>
                        <span>Materiels</span>
                    </a>
                </li>
                <li>
                    <a href="../Admin.php">
                        <i class="bi bi-people-fill"></i>
                        <span>Personnes</span>
                    </a>
                </li>
                <li>
                    <a href="../Service/service.php">
                        <i class="bi bi-stack"></i>
                        <span>Services</span>
                    </a>
                </li>
                <li>
                    <a href="../Fonction/fonction.php">
                        <i class="bi bi-diagram-3-fill"></i>
                        <span>Fonctions</span>
                    </a>
                </li>
                <li class="affecter">
                    <a href="affecter.php">
                    <i class="bi bi-book-half"></i>
                        <span>Affecter</span>
                    </a>
                </li>
                <li>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#editUserModal">
                        <i class="bi bi-gear-fill"></i>
                        <span>Setting</span>
                    </a>
                </li>
                <li class="logout">
                    <a href="../Deconnexion.php" onclick="return confirm('Vous déconnecter ?') ">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>


<!-- pour la full modal de setting debut -->
<?php
$requp_setting= "SELECT * FROM  inscription WHERE statut = 'administrateur' ";
$resul_setting = $connexion->query($requp_setting);
?>


<?php while ($stockage=$resul_setting->fetch()) { ?>
    
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header text-center position-relative">
                <h3 class="modal-title w-100">
                    Bienvenue à vous &nbsp;<?php echo htmlspecialchars($stockage['nom']) ?> &nbsp;<?php echo htmlspecialchars($stockage['prenom']) ?>
                </h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="post" action="../setting.php" class="row g-3" enctype="multipart/form-data">
            <div class="modal-body">
                <div class="container">
                    <div class="text-center">
                        <!-- Conteneur Image de Profil -->
                        <div class="profile-container">
                            <img id="profileImage" src="../images/<?php echo htmlspecialchars($stockage['photo']) ?>" alt="Profile Picture" class="profile-img">
                            <label for="file-input" class="edit-icon">
                                <i class="bi bi-pencil-fill"></i>
                            </label>
                            <input type="file" id="file-input" name="photo" accept="image/*" onchange="previewImage(event)">
                        </div>
                        <p class="mt-4">Mettez à jour votre photo et vos informations personnelles.</p>
                    </div>

                    <input type="hidden" name="id" value="<?php echo $stockage['id']; ?>">
                    <input type="hidden" name="old_photo" value="<?php echo $stockage['photo']; ?>"> <!-- Pour conserver l'ancienne photo -->

                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Matricule</label>
                                <input type="text" name="matricule" class="form-control border-primary" value="<?php echo htmlspecialchars($stockage['matricule']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nom</label>
                                <input type="text" name="nom" class="form-control border-primary" value="<?php echo htmlspecialchars($stockage['nom']) ?>">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label">Prénom</label>
                                <input type="text" name="prenom" class="form-control border-primary" value="<?php echo htmlspecialchars($stockage['prenom']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mot de passe (laisser vide pour ne pas modifier)</label>
                                <input type="password" name="mot_de_passe" class="form-control border-primary">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label">Téléphone</label>
                                <input type="number" name="telephone" class="form-control border-primary" value="<?php echo htmlspecialchars($stockage['telephone']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control border-primary" value="<?php echo htmlspecialchars($stockage['email']) ?>">
                            </div>
                        </div>
                        <div class="mt-4 text-center">
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuler</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

    <?php } ?>
<!-- pour la full modal de setting fin -->

    <div class="main-content">
        <div class="header-wrapper">
<div class="header-title">
<div class="toggle">
        <i class="bi bi-list"></i>
        </div>
    <span>Dashboard</span>
    <h2>Affecter</h2>

</div>
<div class="user-info">
    <i class="bi bi-toggle-off" id="theme"></i>    <!-- bouton pour chaanger le theme-->
    <div class="search-box">
        <i class="bi bi-search"></i>
        <form action="">
    <input type="search" placeholder="Search...">
</form>
    </div>
    <?php while ($stockage=$resul_photo->fetch()) { ?>
    <img src="../images/<?php echo $stockage['photo']?>" title="<?php echo $stockage['nom'] ?>" alt="">
    <?php } ?>
</div>
        </div>
<div class="table-data">
    <div class="order">
        <div class="head">
            <h3>Info affectation</h3>
             <!--************************ Debut modal ajouter affectation ******************************** -->

             <i class="bi bi-plus-lg"  data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo"> Nouvel affectation</i>
    
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h1 class="modal-title fs-5" id="exampleModalLabel">Affecter un materiel</h1>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
           <form method="post" action="ad_affectaion.php">
             <div class="mb-3">

 

                <div class="input-group mb-3">
                    <label class="input-group-text" for="inputGroupSelect01">Nom</label>
                    <select class="form-select" id="inputGroupSelect01" name="id_personne">
                        <option selected>Choose...</option>
                        <?php while ($stockage=$resul_personne->fetch(PDO::FETCH_ASSOC)) { ?>
<?php 
    $req_affecter = " SELECT p.id_personne, p.nom, p.photo, e.id, e.nom_materiel, a.date_affectation, a.duree, a.quantite, a.id_materiel_affecte
    FROM personne p, enregistrer_le_stock e, affecter a 
    WHERE a.id_personne = p.id_personne
    AND a.id = e.id 
    AND a.id_materiel_affecte = a.id_materiel_affecte";
 $result_affecter = $connexion->query($req_affecter)
    ?>
                        <option value="<?php echo $stockage['id_personne'] ?>"><?php echo $stockage['nom'] ?></option>
                        <?php } ?>
                    </select>
                </div>
           

               <?php
                 $requete = "SELECT * FROM enregistrer_le_stock WHERE  quantite > 0";
                 $resultat = $connexion->query($requete);
                 ?>
                    <div class="input-group mb-3">
                    <label class="input-group-text" for="inputGroupSelect01">Materiel</label>
                    <select class="form-select" id="inputGroupSelect01" name="id">
                        <option selected>Choose...</option>
                        <?php while ($stockage=$resultat->fetch()) { ?>
                        <option value="<?php echo $stockage['id'] ?>"><?php echo $stockage['nom_materiel'] ?></option>
                        <?php } ?>

                    </select>
                </div>
                
               <label for="recipient-name" class="col-form-label">Date D'affectation </label>
               <input type="datetime-local" class="form-control" id="recipient-name" name="date_affectation" required>

               <label for="recipient-name" class="col-form-label">Durée </label>
               <input type="number" class="form-control" id="recipient-name" name="duree" required>

               <label for="recipient-name" class="col-form-label">Quantité</label>
               <input type="number" class="form-control" id="recipient-name" name="quantite" required>
             </div>

             <div class="modal-footer">
           <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
           <button type="submit" name="submit" class="btn btn-primary">Valider</button>
         </div>
           </form>
         </div>
       </div>
     </div>
   </div>
<!--************************ fin modal ajouter ***************** -->

          
        </div>
    <?php
// --- CORRECTION CLÉ: Définition du fuseau horaire pour éviter les décalages ---
// Changez 'Africa/Douala' si votre serveur utilise un autre fuseau (ex: 'Europe/Paris')
date_default_timezone_set('Africa/Douala'); 
// --------------------------------------------------------------------------

$query = $connexion->query("SELECT a.id_materiel_affecte, m.nom_materiel, p.nom, a.date_affectation, a.duree, p.photo, a.quantite
                            FROM affecter a
                            JOIN enregistrer_le_stock m ON a.id = m.id
                            JOIN personne p ON a.id_personne = p.id_personne");
$affectations = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table table-bordered" id="data">
    <thead>
        <tr>
            <th>Images</th>
            <th>Bénéficiaire</th>
            <th>Matériel</th>
            <th>Quantite</th>
            <th>Date d'affectation</th>
            <th>Durée (jours)</th>
            <th>Progression</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($affectations as $affectation): ?>
            <?php
            // Création de l'objet DateTime
            $dateAffectation = new DateTime($affectation['date_affectation']);
            
            // Calcul de la date d'expiration
            $dateExpiration = clone $dateAffectation;
            $dateExpiration->modify("+{$affectation['duree']} days");
            
            // --- CORRECTION : Formatage pour inclure l'heure (HH:MM) ---
            // Format français : Jour/Mois/Année Heure:Minutes
            $dateAffectationStr = $dateAffectation->format('d/m/Y H:i'); 
            
            // Format Y-m-d conservé pour le traitement JavaScript/CSS de la progression
            $dateExpirationStr = $dateExpiration->format('Y-m-d');
            ?>
            <tr>
                <td><img src="../images/<?php echo $affectation['photo'] ?>" alt=""></td>
                <td><?= htmlspecialchars($affectation['nom']) ?></td>
                <td><?= htmlspecialchars($affectation['nom_materiel']) ?></td>
                <td><?= htmlspecialchars($affectation['quantite']) ?></td>
                
                <td><?= $dateAffectationStr ?></td>
                
                <td><?= $affectation['duree'] ?></td>
                <td>
                    <div class="progress">
                        <div class="progress-bar" 
                             role="progressbar" 
                             data-date-affectation="<?= $dateAffectation->format('Y-m-d') ?>" 
                             data-date-expiration="<?= $dateExpirationStr ?>" 
                             style="width: 0%;" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                        </div>
                    </div>
                </td>
                <td>
                   <a href="delete_affectation.php?sup=<?php echo $affectation['id_materiel_affecte'] ?>" id="suprime" onclick="return confirm('Voulez-vous vraiment suprimer ces informations ?') ">
                   <i class="bi bi-trash3-fill" style="color: red"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
    </div>

    <script src="../DataTables/datatables.min.js"></script>
    <script>
        let table = new DataTable('#data', {
            });
    </script>
    <script src="../script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function(){
                var output = document.getElementById('profileImage');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    function updateProgressBars() {
        $(".progress-bar").each(function () {
            var $bar = $(this);
            var dateAffectation = new Date($bar.data("date-affectation"));
            var dateExpiration = new Date($bar.data("date-expiration"));
            var now = new Date();

            var totalDuration = dateExpiration - dateAffectation;
            var elapsed = now - dateAffectation;

            var percentage = (elapsed / totalDuration) * 100;
            if (percentage > 100) {
                percentage = 100;
                $bar.addClass("bg-danger");  // Rouge si expiré
                $bar.css("animation", "blink 1s infinite"); // Clignotement
            }

            $bar.css("width", percentage + "%");
        });
    }

    setInterval(updateProgressBars, 1000); // Met à jour chaque seconde
    updateProgressBars(); // Exécute au chargement
});
</script>

<style>
@keyframes blink {
    50% { opacity: 0.3; }
}
</style>


</body>
</html>



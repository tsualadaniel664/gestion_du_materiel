<?php
 session_start();
 include('../dbconnexion.php');
 if ((empty($_SESSION['statut']) )) {
 header('location: ../Connexion.php');
 }

 $requp_photo = "SELECT photo, nom FROM  inscription WHERE statut = 'administrateur' ";
 $resul_photo = $connexion->query($requp_photo);
 
 $requete = "SELECT * FROM  enregistrer_le_stock";
 $resultat = $connexion->query($requete);


 $requ_quantite = "SELECT COUNT(*) AS quantite FROM  enregistrer_le_stock";
$quantite = $connexion->query($requ_quantite);


// pour le stock 

$requ_en_stock = "SELECT SUM(es.quantite) AS quantite FROM enregistrer_le_stock es;";
$resul_en_stock = $connexion->query($requ_en_stock);

$requ_total ="SELECT
    (SELECT SUM(quantite) FROM enregistrer_le_stock) + (SELECT SUM(quantite) FROM affecter) AS quantite_totale;";
$result_total = $connexion->query($requ_total);

$requ_stock_affecte = "SELECT SUM(quantite) AS quantite FROM affecter";
$resul_stock_affecte = $connexion->query($requ_stock_affecte);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materiel</title>
    <link rel="stylesheet" href="materiel.css">
    <link rel="shortcut icon" href="../images/logo2-removebg-preview.png">
    <link href="../DataTables/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script src="https://cdn.plot.ly/plotly-latest.min.js"></script>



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
                <li class="materiel">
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
                <li>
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
    <h2>Materiel</h2>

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


        <div class="card-container">
    <h3 class="main-title">Stock</h3>
    <div class="card-wrapper">
        <!-- cadre-->
        <div class="payement-card ligth-blue"> 
            <div class="card-hearder">
                <div class="ammount">
                    <span class="title">
                        Materiel en stock
                    </span>
                    <span class="amount-value">
                    <?php while ($stockage=$resul_en_stock->fetch()) { ?>
                         <?php echo $stockage['quantite']?>
            
                    </span>
                </div>
                <!-- <i class="bi bi-people dark-purple"></i> -->
            </div>
            <div class="progress" role="progressbar" aria-label="primary example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar text-bg-primary" style="width: <?php echo $stockage['quantite']?>%"><?php echo $stockage['quantite']?></div>
</div>
        </div>
        <?php } ?>
        <!-- fin du cadre -->
        <!-- cadre-->
        <div class="payement-card ligth-green"> 
            <div class="card-hearder">
                <div class="ammount">
                    <?php while ($stockage=$result_total->fetch()){ ?>
                    <span class="title">
                        Stock total 
                    </span>
                    <span class="amount-value">
                    <?php echo $stockage['quantite_totale']?>
                    </span>
                </div>
               
                <!-- <i class="bi bi-stack dark-green" id="service"></i> -->
            </div>
            <div class="progress" role="progressbar" aria-label="Warning example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="1000">
  <div class="progress-bar text-bg-success" style="width: <?php echo $stockage['quantite_totale']?>%"><?php echo $stockage['quantite_totale']?></div>
</div>
        </div>
        <?php } ?>
        <!-- fin du cadre -->
        <!-- cadre-->
        <div class="payement-card ligth-red"> 
            <div class="card-hearder">
                <div class="ammount">
                    <?php while($stockage =$resul_stock_affecte->fetch()) { ?>
                    <span class="title">
                        Total materiel affecté
                    </span>
                    <span class="amount-value">
                        <?php echo $stockage['quantite']?>
                    </span>
                </div>
                
                <!-- <i class="bi bi-diagram-3 dark-red"></i> -->
            </div> 
            <div class="progress" role="progressbar" aria-label="Warning example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar text-bg-danger" style="width: <?php echo $stockage['quantite']?>%"><?php echo $stockage['quantite']?></div>
</div>
        </div>
        <?php } ?>
        <!-- fin du cadre -->
    </div><br>
    <!-- pour les canvas debut  -->
    <div class="card-hearder">
        
    <canvas id="myChart" type="doughnut" style="width:100%;max-width:500px"></canvas>

    <div id="myPlot" style="width:100%;max-width:700px"></div>
    </div>
    <!-- pour les canvas fin  -->
</div>
<!-- pour le segong bloc qui presente les statistiaque fin -->

<div class="table-data">
    <div class="order">
        <!--*********************************** pour les differente options -->

<nav>
  <div class="nav nav-tabs" id="nav-tab" role="tablist">
    <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Home</button>
    <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Liste du Materiel</button>
    <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-contact" type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Contact</button>
    <button class="nav-link" id="nav-disabled-tab" data-bs-toggle="tab" data-bs-target="#nav-disabled" type="button" role="tab" aria-controls="nav-disabled" aria-selected="false" disabled>Disabled</button>
  </div>
</nav>
<div class="tab-content" id="nav-tabContent">
  <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab" tabindex="0">...

 <!-- ****************pour affecter ****************************  -->
 <div class="head">
            <h3>Liste du Materiel</h3>
             <!--************************ Debut modal ajouterModal ******************************** -->
             <?php while ($stockage=$quantite->fetch()) { ?>
             <button type="button" class="btn btn-warning" style="color:blueviolet"><i class="bi bi-cart4"></i> <?php echo $stockage['quantite']?></button> 
              <?php } ?>

             <i class="bi bi-plus-lg"  data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo"> Ajouter</i>
    
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h1 class="modal-title fs-5" id="exampleModalLabel">Ajouter un materiel</h1>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
           <form method="post" action="ajouter_materiel.php">
             <div class="mb-3">
               <label for="recipient-name" class="col-form-label">Nom</label>
               <input type="text" class="form-control" id="recipient-name" name="nom_materiel" required>

               <label for="recipient-name" class="col-form-label">Date d'entré </label>
               <input type="datetime-local" class="form-control" id="recipient-name" name="date_entre" required>

               <label for="recipient-name" class="col-form-label">Quantité</label>
               <input type="number" class="form-control" id="recipient-name" name="quantite" required>
             </div>
             <div class="mb-3">
               <label for="message-text" class="col-form-label">Cathégorie</label>
               <textarea class="form-control" id="message-text" name="categorie" required></textarea>
             </div>
             <div class="mb-3">
               <label for="message-text" class="col-form-label">Description</label>
               <textarea class="form-control" id="message-text" name="description" required></textarea>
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
        <table class="table table-hover zone-imprimable" id="data">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Date d'entrée</th>
                    <th>Quantité</th>
                    <th>Cathegorie</th>
                    <th>Statut</th>
                    <th>Description</th>
                    <th class="action">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($stockage=$resultat->fetch()) { ?>
                <tr>
                    <td><?php echo $stockage['nom_materiel']?></td>
                    <td><?php echo $stockage['date_entre']?></td>
                    <td><?php echo $stockage['quantite']?></td>
                    <td><?php echo $stockage['categorie']?></td>
                    <td><?php echo $stockage['statut']?></td>
                    <td><?php echo $stockage['description']?></td>
                    <td>
                        <!-- <i class="bi bi-pencil-square" style="color: green;" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"></i>   &nbsp;&nbsp; -->
         <a href="Delete.php?sup=<?php echo $stockage['id'] ?>" id="suprime" onclick="return confirm('Voulez-vous vraiment suprimer ces informations ?') ">
         <i class="bi bi-trash3-fill" style="color: red"></i></a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
  <!-- **************************pour affecter FIN********************** -->

  </div>
  <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab" tabindex="0">
  <!-- ****************pour la liste du stock ****************************  -->
  <div class="head">
           
    </div>
  <!-- **************************pour la liste du stock FIN********************** -->
  </div>
  <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab" tabindex="0"> home...</div>
  <div class="tab-pane fade" id="nav-disabled" role="tabpanel" aria-labelledby="nav-disabled-tab" tabindex="0">...</div>
</div>

<!--*********************************** FIN pour les differente options -->


    
    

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
        // pour canvas en cercle
        var xValues = ["Italy", "France", "Spain", "USA", "Argentina"];
var yValues = [55, 49, 44, 24, 15];
var barColors = [
  "#b91d47",
  "#00aba9",
  "#2b5797",
  "#e8c3b9",
  "#1e7145"
];

new Chart("myChart", {
  type: "doughnut",
  data: {
    labels: xValues,
    datasets: [{
      backgroundColor: barColors,
      data: yValues
    }]
  },
  options: {
    title: {
      display: true,
      text: "World Wide Wine Production 2018"
    }
  }
});
// pour les canvas en diagramme en bande 
const xArray = ["Italy", "France", "Spain", "USA", "Argentina"];
const yArray = [55, 49, 44, 24, 15];

const data = [{
  x:xArray,
  y:yArray,
  type:"bar"
}];

const layout = {title:"World Wide Wine Production"};

Plotly.newPlot("myPlot", data, layout);

    </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
</body>
</html>



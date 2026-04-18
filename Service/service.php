<?php

session_start();
include('../dbconnexion.php');
if ((empty($_SESSION['statut']) )) {
header('location: ../Connexion.php');
}
$requp_service = "SELECT * FROM  service  nom_service";
$result_service = $connexion->query($requp_service);

$requp_photo = "SELECT photo, nom FROM  inscription WHERE statut = 'administrateur' ";
$resul_photo = $connexion->query($requp_photo);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service</title>
    <link rel="stylesheet" href="service.css">
    <link href="../DataTables/datatables.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../images/logo2-removebg-preview.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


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
                    <a href="../Materiel/materiel.php">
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
                <li class="service">
                    <a href="service.php">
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
                    <a href="../Materiel/affecter.php">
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
                    <a href="../Deconnexion.php"  onclick="return confirm('Vous déconnecter ?') ">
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
    <h2>Service</h2>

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


<div class="table-data" id="tableau">
    <div class="order">
        <div class="head">
            <h3>Liste des services</h3>
            <!--************************Debut Modal pour ajouter ******************************** -->

            

           <i class="bi bi-plus-lg"  data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo">Ajouter</i>
    
           <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="exampleModalLabel">Ajouter un service</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form method="post" action="ajouter_service.php">
                    <div class="mb-3">
                      <label for="recipient-name" class="col-form-label">Nom </label>
                      <input type="text" class="form-control" id="recipient-name" name="nom_service" required >

                    </div>
                    <div class="mb-3">
                      <label for="message-text" class="col-form-label">Description</label>
                      <textarea class="form-control" id="message-text" name="description" required ></textarea>
                    </div>

                    <div class="modal-footer">
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Valider</button>
                </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
    <!--************************ Fin modal pour ajouter les informations  ***************** -->



        </div>
        <table class="table table-hover" id="data">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($stockage = $result_service->fetch(PDO::FETCH_ASSOC)) { ?>
                            <tr>
                                <td><?php echo $stockage['nom_service'] ?></td>
                                <td><?php echo $stockage['description'] ?></td>
                                <td>
                                    <i class="bi bi-pencil-square" style="color: green;" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight<?php echo $stockage['id_service']; ?>" aria-controls="offcanvasRight<?php echo $stockage['id_service']; ?>">
                                        <a href="modifier_service.php?id=<?php echo $stockage['id_service'] ?>"></a>  </i>&nbsp;&nbsp;
                                    <a href="Delete.php?sup=<?php echo $stockage['id_service'] ?>" id="suprime" onclick="return confirm('Voulez-vous vraiment suprimer ces informations ?') ">
                                        <i class="bi bi-trash3-fill" style="color: red"></i>
                                    </a>
                                </td>
                            </tr>
<!-- ******************************************* Debut modal pour modifier***************************************** -->
                            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight<?php echo $stockage['id_service']; ?>" aria-labelledby="offcanvasRightLabel">
                                <div class="offcanvas-header">
                                    <h5 class="offcanvas-title" id="offcanvasRightLabel">Modifier un service</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                                </div>
                                <div class="offcanvas-body">
                                    <form method="post" action="modifier_service.php?id=<?php echo $stockage['id_service'] ?>">  <input type="hidden" name="id_service" value="<?php echo $stockage['id_service'] ?>">  <div class="mb-3">
                                            <label for="nom_service" class="col-form-label">Nom </label>
                                            <input type="text" class="form-control" id="nom_service" name="nom_service" value="<?php echo $stockage['nom_service'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="description" class="col-form-label">Description</label>
                                            <textarea class="form-control" id="description" name="description" required><?php echo $stockage['description'] ?></textarea>
                                        </div>
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="offcanvas" aria-label="Close">Close</button>
                                        <button type="submit" class="btn btn-primary">Valider</button>
                                    </form>
                                </div>
                            </div>
                                <!--***************************** fin modal du formulaire de modification ***************  -->
                            <?php } ?>
                    </tbody>
                </table>
    </div>
   
<!-- puour le tableau fin -->

    </div>
    <script src="../script.js"></script>
    <script src="../DataTables/datatables.min.js"></script>
    <script>
        let table = new DataTable('#data', {
            });
    </script>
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
</body>
</html>
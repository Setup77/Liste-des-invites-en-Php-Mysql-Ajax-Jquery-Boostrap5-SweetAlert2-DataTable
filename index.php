<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="author" content="NOKEWI">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <title>CRUD PHP POO</title>
        <link rel="stylesheet" href="bootstrap-5.3.3-dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="font-awesome/css/all.min.css">  
        <link rel="stylesheet" href="css/datatables.min.css">  
        <link rel="stylesheet" href="css/sweetalert2.min.css"> 
        <link rel="stylesheet" href="css/toastr.min.css"> 
            <script src="js/jquery-3.7.1.min.js"></script>  
    </head>
    <body>

        <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="liste-des-invites.html"><i class="fab fa-wolf-pack-battalion"></i>&nbsp; Invités</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavbar">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#">VIP</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Appropos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>  
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="text-center text-danger font-weight-normal my-3">LA LISTE DES INVITES  </h4> 
                </div> 
            </div> 

            <div class="row">
                <div class="col-lg-6"> 
                    <h4 class="mt-2 text-primary"> Tous les invités enregistrés </h4>
                </div>

                <div class="col-lg-6"> 
                    <button type="button" class="btn btn-primary m-1 float-end" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-user-plus fa-lg"></i>&nbsp;&nbsp; Ajouter un nouveau invité  </button>
                    <a href="action.php?export=excel" class="btn btn-success m-1 float-right"><i class="fas fa-table fa-lg"></i>&nbsp;&nbsp; Exporté en Excel </a>
                </div>

            </div>
            <hr class="my-1">
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive" id="showUser">
<h3 class="text-center text-success" style="margin-top:150px;">Chargement... </h3>
                    </div>
                </div>
            </div>

        </div>  

        <!-- Add user -->
        <div class="modal fade" id="addModal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    
                   <?php
       
        if (isset($_GET['sortie']))
             echo ToastMail(1, "Attention access interdit.");
        ?>

                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Ajouter un nouveau invité</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body px-4">
                        <form action="" method="post" id="form-data"  enctype="multipart/form-data">
                            <div class="form-group">
                                <input type="text" placeholder="Prénom : entre 3 et 25 caractères" required class="form-control my-4" name="fname" id="">
                            </div>
                            <div class="form-group">
                                <input type="text" placeholder="Nom : entre 5 et 50 caractères" required class="form-control my-4" name="lname" id="">
                            </div>
                            <div class="form-group">
                                <input type="email" placeholder="E-Mail" required class="form-control my-4" name="email" id="">
                            </div>
                            <div class="form-group">
                                <input type="tel" placeholder="Téléphone" required class="form-control my-4" name="phone" id="">
                            </div>
                            
                                   <div id="previewphoto" class="col-md-6 col-sm-6 col-xs-6 clearfix mx-auto"> </div>
                                   
                                       <div class="input-group ">
              <input type="file" class="form-control"  id="photo" name="photo" onchange="getAvatar(event)" >
            <label class="input-group-text text-bg-primary" for="photo">
               <i class="fa fa-image"></i>&nbsp;&nbsp; Photo
            </label>
        </div>
                            
                            <div class="form-group d-grid gap-3">
                                <input type="submit" name="insert"  class="btn btn-danger my-4"  id="insert" value="Ajouter Invité">
                            </div>
                        </form>
                    </div>

                    <!-- Modal footer
                    <div class="modal-footer">
                      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
                    </div>
                    -->
                </div>
            </div>
        </div>



        <!-- Edit user -->
        <div class="modal fade" id="editModal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Editer invité</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body px-4">
                        <form action="" method="post" id="edit-form-data">
                            <input type="hidden" id="id"  name="id" >
                            <input type="hidden" id="ancienphoto"  name="ancienphoto" >
                            <div class="form-group">
                                <input type="text" id="fname" required class="form-control my-4" name="mfname" >
                            </div>
                            <div class="form-group">
                                <input type="text" id="lname" required class="form-control my-4" name="mlname" >
                            </div>
                            <div class="form-group">
                                <input type="email" id="email" required class="form-control my-4" name="memail" >
                            </div>
                            <div class="form-group">
                                <input type="tel"  required class="form-control my-4" name="mphone" id="phone">
                            </div>
                            
                <div id="Blockmodifyphoto" class="col-md-6 col-sm-6 col-xs-6 clearfix mx-auto"> </div>
                                   
                                       <div class="input-group ">
              <input type="file" class="form-control"  id="modifyphoto" name="photo" onchange="getmodifyAvatar(event)" >
            <label class="input-group-text text-bg-primary" for="modifyphoto">
               <i class="fa fa-image"></i>&nbsp;&nbsp; Photo
            </label>
                                       </div>  <!-- comment -->
                            <div class="form-group d-grid gap-3">
                                <input type="submit" name="update"  class="btn btn-primary my-4"  id="update" value="Mise à jour invité">
                            </div>
                        </form>
                    </div>

                    <!-- Modal footer
                    <div class="modal-footer">
                      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                    -->
                </div>
            </div>
        </div>
        

</body>

    
        <script src="js/popper.js"></script> 
        <script src="bootstrap-5.3.3-dist/js/bootstrap.min.js"></script>
        <script src="font-awesome/js/all.min.js"></script> 
        <script src="js/datatables.min.js"></script> 
        <script src="js/sweetalert2@11.js"></script> 
        <script src="js/core.js"></script> 
        <script src="js/toastr.min.js"></script>
         <script src="js/user.js"></script> 

        

    </body>
</html>

<?php

require_once 'db.php';
require_once 'fonctions.php';
$db = new Database();
define('MAX_TAILLE_IMAGE', 20000000); // 20 Mo  1000000
$max = MAX_TAILLE_IMAGE / 1000000;
$extensions_valides = array('jpg', 'jpeg', 'gif', 'png', 'bmp');
$extensions = "'jpg', 'jpeg', 'gif', 'png'";

$aListeErrors = NULL;
$aListeErreurs = array();

if (isset($_POST['action']) && $_POST['action'] == "view") {
    $output = '';
    $data = $db->read();
    //  print_r($data); 
    if ($db->totalRowCount() > 0) {
        $output .= '<table class="table table-striped table-sm table-bordered">
        <thead>
          <tr class="text-center">
            <th>ID</th>
            <th>Prénom</th>
            <th>Nom</th>
            <th>E-Mail</th>
            <th>Téléphone</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>';

        foreach ($data as $row) {
            if ($row['dateAjout'] > 0)
                $output .= '  <tr class="text-center text-secondary" title="' . gettext("Ajouter le ") . date('d M, Y à H\hi', $row['dateAjout']) . '">';
            else
                $output .= '  <tr class="text-center text-secondary">';
            $output .= '<td>' . $row['id'] . '</td> 
                 <td>' . $row['first_name'] . '</td> 
                 <td>' . $row['last_name'] . '</td>
                  <td>' . $row['email'] . '</td>
                  <td>' . $row['phone'] . '</td>
                
                    <td>
              <a href="#" id="' . $row['id'] . '" title="Voir Details" class="text-suceess infoBtn"><i class="fas fa-info-circle fa-lg"></i></a>&nbsp;&nbsp;
              <a href="#" id="' . $row['id'] . '" title="Modifer?" class="text-primary editBtn" data-bs-toggle="modal" data-bs-target="#editModal"><i class="fas fa-edit fa-lg"></i></a>&nbsp;&nbsp;
              <a href="#" id="' . $row['id'] . '" title="Supprimer?" class="text-danger delBtn"><i class="fas fa-trash-alt fa-lg"></i></a>&nbsp;&nbsp;
            </td> </tr>';
        }
        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<h3 class="text-center text-secondary mt-5">:(Aucun invité préssent dans  la base de données!</h3>';
    }
}

if (isset($_POST['action']) && $_POST['action'] == "insert") {
    $fname = SuppressionBaliseTnr($_POST['fname']);
    $lname = SuppressionBaliseTnr($_POST['lname']);
    $email = $_POST['email'];
    $phone = SuppressionBaliseTnr($_POST['phone']);

    $i = 0;

    if (strlen($lname) < 5 or strlen($lname) > 50) {
        $aListeErrors .= "|" . gettext("Le nombre de caractère du <strong>nom</strong> est compris  entre 5 et 50 ");
        $i++;
    }

    if (strlen($fname) < 3 or strlen($fname) > 25) {
        $aListeErrors .= "|" . gettext("Le nombre de caractère du <strong>prénnom</strong> est compris  entre 3 et 25 ");
        $i++;
    }

    if (!preg_match("#^[\+0-9]?([0-9]{1,3})?([-. ]?[0-9]{1,4}){6}$#", $phone)) {
        $aListeErrors .= "|" . gettext("Formats du <strong>téléphone</strong> valides : ") . " <br /> 01-53-78-99-99 <br />
+237670473529<br />
670.47.35.29<br />
237 698 58 96 87<br />
670473529 <br />
+237 670473529<br />
+237 670 47 35 29";
        $i++;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $aListeErrors .= "|" . gettext(" Format de l'adresse <strong>e-mil</strong> : jojo@gmail.com, yoyo@yahoo.fr,...");
        $i++;
    }

    if (isset($_FILES['photo'])) {
        if (!empty($_FILES['photo']['size'])) {
            $tt = $i;
            $i = $i + Controle_file_compteur(-1, $_FILES['photo'], $i, MAX_TAILLE_IMAGE, $extensions_valides);
            if ($i == $tt) {
                $image_info = getimagesize($_FILES["photo"]["tmp_name"]);
                $image_width = $image_info[0];
                $image_height = $image_info[1];

                if ($image_width < 200 || $image_height < 200) {
                    $aListeErrors .= "|" . gettext("Les dimensions de votre <strong>photo</strong> ") . $image_width . " * " . $image_height . " " . gettext(" sont inférieur au minimum requis 200 * 200 pixels");
                    $i++;
                }
            }
        }
    }
    //--- pas controle
    //  die(var_dump($_POST['fname'],$_POST['action'], $_FILES['photo']));
    if ($i == 0) {
        if (isset($_FILES['photo'])) {
            $nbre = 0;
            $nom = $fname;
            $dossier = "images/";
            $title = $lname;
            $image = Move_Media(-1, $_FILES['photo'], $title, $dossier, $nbre, $nom);
        } else {
            $image = "photoDefaut.jpg";
        }

        $db->insert($fname, $lname, $email, $phone, $image);

        echo "success||||||||L'invité " . ucfirst($fname) . '|||||||| <strong class="text-primary"> a été bien enregistré </strong>';
    } else {
        if (isset($_FILES['photo'])) {
            if (!empty($_FILES['photo']['size'])) {
                $nbre = " de la photo ";
                $aListeErrors .= Controle_file_erreur(-1, $_FILES['photo'], MAX_TAILLE_IMAGE, $nbre, $max, $extensions_valides, $extensions);
            }
        }
        $aListeErreurs = explode("|", $aListeErrors);
        $MessageListeErrors = NULL;
        if (sizeof($aListeErreurs) > 0) {
            foreach ($aListeErreurs as $sErreur) {
                if (!empty($sErreur)) {
                    $MessageListeErrors .= '<i class="fa fa-times text-danger"></i> ' . $sErreur . '<br />';
                }
            }
            echo "error||||||||" . gettext(" Des erreurs se sont produites : ") . "||||||||" . $MessageListeErrors;
        }
    }
}

// -- recupère l'user
if (isset($_POST['edit_id'])) {
    $id = $_POST['edit_id'];
//---utiliser fetch pour du json et non fetchAll
    $row = $db->getUserById($id);
    echo json_encode($row);
}

//---mise ajour
if (isset($_POST['action']) && $_POST['action'] == "update") {
    $id = $_POST['id'];
    $fname = SuppressionBaliseTnr($_POST['fname']);
    $lname = SuppressionBaliseTnr($_POST['lname']);
    $email = $_POST['email'];
    $phone = SuppressionBaliseTnr($_POST['phone']);

    $i = 0;

    // die(var_dump($fname,$lname,$email, $phone));

    if (strlen($lname) < 5 or strlen($lname) > 50) {
        $aListeErrors .= "|" . gettext("Le nombre de caractère du <strong>nom</strong> est compris  entre 5 et 50 ");
        $i++;
    }

    if (strlen($fname) < 3 or strlen($fname) > 25) {
        $aListeErrors .= "|" . gettext("Le nombre de caractère du <strong>prénnom</strong> est compris  entre 3 et 25 ");
        $i++;
    }

    if (!preg_match("#^[\+0-9]?([0-9]{1,3})?([-. ]?[0-9]{1,4}){6}$#", $phone)) {
        $aListeErrors .= "|" . gettext("Formats du <strong>téléphone</strong> valides : ") . " <br /> 01-53-78-99-99 <br />
+237670473529<br />
670.47.35.29<br />
237 698 58 96 87<br />
670473529 <br />
+237 670473529<br />
+237 670 47 35 29";
        $i++;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $aListeErrors .= "|" . gettext(" Format de l'adresse <strong>e-mil</strong> : jojo@gmail.com, yoyo@yahoo.fr,...");
        $i++;
    }

    if (isset($_FILES['photo'])) {
        if (!empty($_FILES['photo']['size'])) {
            $tt = $i;
            $i = $i + Controle_file_compteur(-1, $_FILES['photo'], $i, MAX_TAILLE_IMAGE, $extensions_valides);
            if ($i == $tt) {
                $image_info = getimagesize($_FILES["photo"]["tmp_name"]);
                $image_width = $image_info[0];
                $image_height = $image_info[1];

                if ($image_width < 200 || $image_height < 200) {
                    $aListeErrors .= "|" . gettext("Les dimensions de votre <strong>photo</strong> ") . $image_width . " * " . $image_height . " " . gettext(" sont inférieur au minimum requis 200 * 200 pixels");
                    $i++;
                }
            }
        }
    }

    if ($i == 0) {
        if (isset($_FILES['photo'])) {
            if (!empty($_FILES['photo']) and $_POST['ancienphoto'] != "photoDefaut.jpg") {
                DeleteFile($_POST['ancienphoto'], "./images/");
            }

            $nbre = 0;
            $nom = $fname;
            $dossier = "images/";
            $title = $lname;
            $image = Move_Media(-1, $_FILES['photo'], $title, $dossier, $nbre, $nom);
        } else {
            $image = $_POST['ancienphoto'];
        }

        $db->update($id, $fname, $lname, $email, $phone, $image);

        echo "success||||||||L'invité " . ucfirst($fname) . '|||||||| <strong class="text-primary"> a été bien modifié </strong>';
    } else {
        if (isset($_FILES['photo'])) {
            if (!empty($_FILES['photo']['size'])) {
                $nbre = " de la photo ";
                $aListeErrors .= Controle_file_erreur(-1, $_FILES['photo'], MAX_TAILLE_IMAGE, $nbre, $max, $extensions_valides, $extensions);
            }
        }
        $aListeErreurs = explode("|", $aListeErrors);
        $MessageListeErrors = NULL;
        if (sizeof($aListeErreurs) > 0) {
            foreach ($aListeErreurs as $sErreur) {
                if (!empty($sErreur)) {
                    $MessageListeErrors .= '<i class="fa fa-times text-danger"></i> ' . $sErreur . '<br />';
                }
            }
            echo "error||||||||" . gettext(" Des erreurs se sont produites : ") . "||||||||" . $MessageListeErrors;
        }
    }
}

//--suppression
// -- recupère l'user
if (isset($_POST['del_id'])) {
    $id = $_POST['del_id'];
    $row = $db->getUserById($id);
    if ($row['image'] != "photoDefaut.jpg") {
        DeleteFile($row['image'], "./images/");
    }
    $db->delete($id);

    echo "success||||||||L'invité " . ucfirst($row['last_name']) . '|||||||| <strong class="text-primary"> a été bien supprimé de la liste </strong>';
}

if (isset($_POST['info_id'])) {
    $id = $_POST['info_id'];
    $row = $db->getUserById($id);
    echo json_encode($row);
}

if (isset($_GET['export']) and $_GET['export'] == "excel") {

    header("Content-Type: application/xls");
    header("Content-Disposition: attachment; filename=users.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $data = $db->read();
    echo ' <table border="2">';
    echo '  <tr>
            <th>ID</th>
            <th>Prenom</th>
            <th>Nom</th>
            <th>E-Mail</th>
            <th>Telephone</th>
          </tr>';

    foreach ($data as $row) {
        echo '  <tr>
                  <td>' . $row['id'] . '</td> 
                 <td>' . $row['first_name'] . '</td> 
                 <td>' . $row['last_name'] . '</td>
                  <td>' . $row['email'] . '</td>
                  <td>' . $row['phone'] . '</td>
 </tr>';
    }
    echo ' </table>';
}
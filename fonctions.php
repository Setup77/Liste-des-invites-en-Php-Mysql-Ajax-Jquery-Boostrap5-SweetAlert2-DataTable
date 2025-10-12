<?php
function ToastMail($status_mail, $message) {
    if ($status_mail == 0) {
        ?>
        <script type="text/javascript">
            Command: toastr["error"]("<?php echo $message; ?>")

            toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": false,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "4000",
                "timeOut": "4000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            }
        </script>
        <?php
    } else {
        ?>
        <script type="text/javascript">
            Command: toastr["success"]("<?php echo $message; ?>")

            toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": false,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "4000",
                "timeOut": "4000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            }
        </script>
        <?php
    }
}


function DeleteFile($file, $directory) {
    if (!empty($file)) {
        if (file_exists("$directory" . $file . "")) {
            unlink("$directory" . $file . "");
        }
    }
}


function Controle_file_erreur($offset, $file, $taille, $nbre, $max, $extensions_valides, $extensions) {
    $aListeErrors = "";
    if ($offset < 0) {
        if ($file['error'] > 0) {
            $aListeErrors .="| Erreur lors du tranfsert <b>" . $nbre . "</b>";
        }
        if ($file['size'] > $taille) {
            $podsfile = $file['size'] / 1000000;
            $aListeErrors .="| La  taille "  . $nbre . ' est trop grande : (<strong style="color:black">' . $podsfile . ' MO </strong> contre <strong style="color:black">' . $max . ' MO</strong>)';
        }
        $extension_upload = strtolower(substr(strrchr($file['name'], '.'), 1));
    } else {
        if ($file['error'][$offset] > 0) {
            $aListeErrors .="| Erreur lors du tranfsert <b>" . $nbre . "</b>";
        }
        if ($file['size'][$offset] > $taille) {
            $podsfile = $file['size'][$offset] / 1000000;
            $aListeErrors .="| La  taille ". $nbre . ' est trop grande : (<strong style="color:black">' . $podsfile . ' MO </strong> contre <strong style="color:black">' . $max . ' MO</strong>)';
        }
        $extension_upload = strtolower(substr(strrchr($file['name'][$offset], '.'), 1));
    }
    if (!in_array($extension_upload, $extensions_valides)) {
        $aListeErrors .="| Extension " . $nbre . " incorrecte. Format valide " . $extensions;
    }
    return $aListeErrors;
}

function UrlFile($res) {
    $res = trim("$res");
    $res = str_replace(" ", "_", "$res");
    $res = str_replace("nbsp", "_", "$res");
    $res = str_replace("39", "_", "$res");
    $res = str_replace("eacute", "-", "$res");
    $res = str_replace("à", "a", "$res");
    $res = str_replace("ä", "a", "$res");
    $res = str_replace("â", "a", "$res");
    $res = str_replace("ê", "e", "$res");
    $res = str_replace("é", "e", "$res");
    $res = str_replace("è", "e", "$res");
    $res = str_replace("ë", "e", "$res");
    $res = str_replace("ù", "u", "$res");
    $res = str_replace("ü", "u", "$res");
    $res = str_replace("ö", "o", "$res");
    $res = str_replace("ô", "o", "$res");
    $res = str_replace("ï", "i", "$res");
    $res = str_replace("î", "i", "$res");
    $res = str_replace("ç", "c", "$res");
    $res = str_replace("'", "_", "$res");
    $res = str_replace("’", "_", "$res");
    $res = str_replace("/", "_", "$res");
    $res = str_replace("\\", "_", "$res");
    $res = str_replace("?", "_", "$res");
    $res = str_replace("!", "_", "$res");
    $res = str_replace(".", "_", "$res");
    $res = str_replace(";", "_", "$res");
    $res = str_replace(",", "_", "$res");
    $res = str_replace(":", "_", "$res");
    $res = str_replace("\"", "_", "$res");
    $res = str_replace("\)", "_", "$res");
    $res = str_replace("\(", "_", "$res");
    $res = str_replace("|", "_", "$res");
    $res = str_replace("«", "_", "$res");
    $res = str_replace("»", "_", "$res");
    $res = str_replace("@", "_", "$res");
    $res = str_replace("&", "_", "$res");
    $res = str_replace("[", "_", "$res");
    $res = str_replace("]", "_", "$res");
    $res = str_replace("}", "_", "$res");
    $res = str_replace("{", "_", "$res");
    $res = str_replace("#", "_", "$res");
    $res = str_replace("~", "_", "$res");
    $res = str_replace("=", "_", "$res");
    $res = str_replace("<", "_", "$res");
    $res = str_replace(">", "_", "$res");
    $res = str_replace("$", "_", "$res");
    $res = str_replace("*", "_", "$res");
    $res = str_replace("+", "_", "$res");

    return $res;
}

function Controle_file_compteur($offset, $file, $i, $taille, $extensions_valides) {
       // die(var_dump($file['size'][$offset])); 
    if ($offset < 0) {
        if ($file['error'] > 0) {
            $i++;
        }
        if ($file['size'] > $taille) {
            $i++;
        }
        $extension_upload = strtolower(substr(strrchr($file['name'], '.'), 1));
    } else {
      
        if ($file['error'][$offset] > 0) {
          //  $i++; //problème wamp à vérifier en ligne   die(var_dump($file['size'][$offset]));  == 0 d'ou le problème
        }
        if ($file['size'][$offset] > $taille) {
            $i++;
        }
        $extension_upload = strtolower(substr(strrchr($file['name'][$offset], '.'), 1));
    }
               
    if (!in_array($extension_upload, $extensions_valides)) {
        $i++;
    }


    return $i;
}

function SuppressionBaliseTnr($message) {
    //--- supprime les balises et les retour à la ligne et espace
    $message = strip_tags(trim($message)); 
    $message = str_replace("\r", " ", "$message");
    $message = str_replace("\n", " ", "$message");
    $message = str_replace("\t", " ", "$message");
    return $message;
}


function Move_Media($offset, $media, $title, $dossier, $nbre, $nom) {
     $nom = UrlFile(SuppressionBaliseTnr($nom));

        $nom .=date("d");
    
    if ($offset < 0) {
        $extension_upload = strtolower(substr(strrchr($media['name'], '.'), 1));
    } else {
        $extension_upload = strtolower(substr(strrchr($media['name'][$offset], '.'), 1));
    }
    $heure = date("d") . '_' . date("m") . '_' . date("Y");
    $res = UrlFile(SuppressionBaliseTnr($title));
    if (strlen($res) <= 30) {
        $contenu = $res;
        $name =  $nom . '_' . $heure . '_' . $contenu . '_inviter_';
    } else {
        $debut = substr($res, 0, 30);
        $name =  $nom . '_' . $heure . '_' . $debut . '_inviter_';
    }
    if ($offset > 0) {
        $name .= time() + $offset;
    } else {
        $name .= time() + $nbre;
    }
    $nomavatar = str_replace(' ', '', $name) . "." . $extension_upload;
    $name = $dossier . str_replace('', '', $name) . "." . $extension_upload;
    if ($offset < 0) {
        move_uploaded_file($media['tmp_name'], $name);
    } else {
        move_uploaded_file($media['tmp_name'][$offset], $name);
    }

    return $nomavatar;
}


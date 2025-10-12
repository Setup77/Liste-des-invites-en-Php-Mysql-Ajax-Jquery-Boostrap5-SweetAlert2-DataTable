$(document).ready(function () {
    showAllUsers();

    function showAllUsers() {

        $.ajax({
            url: "action.php",
            type: "POST",
            data: {action: "view"},
            success: function (response) {
                // console.log(response);
                $("#showUser").html(response);
                $("table").DataTable({
                    order: [0, 'desc']
                });
            }
        });
    }


    // insert ajax reques
    $("#insert").click(function (e) {
        var mediadiv = document.getElementById('previewphoto');
        var MediaFile = document.getElementById('photo');
        // console.log(MediaFile.files[0]);
        const form_data = new FormData();
        if (MediaFile.files.length == 1) {
            form_data.append("photo", MediaFile.files[0]);
        }

        form_data.append("fname", $('input[name=fname]').val());
        form_data.append("lname", $('input[name=lname]').val());
        form_data.append("email", $('input[name=email]').val());
        form_data.append("phone", $('input[name=phone]').val());
        form_data.append("action", "insert");

        if ($("#form-data")[0].checkValidity()) {
            e.preventDefault();

            $.ajax({
                url: "action.php",
                method: "POST",
                data: form_data,
                contentType: false,
                cache: false,
                processData: false,
                success: function (data) {

                    delete form_data; //--- vider le form_data en javascript cool
                    dataresult = data.split('||||||||');
                    // console.log(dataresult[0].trim());
                    if (dataresult[0].trim() == "success")
                    {
                        Swal.fire({
                            title: dataresult[1],
                            html: dataresult[2],
                            icon: 'success'
                        });

                        $("#addModal").modal('hide');
                        $("#form-data")[0].reset();
                        mediadiv.innerHTML = '';
                        showAllUsers();

                    } else {
                        Swal.fire({
                            title: dataresult[1],
                            html: dataresult[2],
                            icon: 'warning'
                        });

                        $("#addModal").modal('hide');
                        return false;
                    }
                }

            });
        }
    });


    // update ajax reques
    $("#update").click(function (e) {

        var mediadiv = document.getElementById('Blockmodifyphoto');
        var MediaFile = document.getElementById('modifyphoto');
        console.log(MediaFile.files[0]);
        const form_data = new FormData();

        if (MediaFile.files.length == 1) {
            form_data.append("photo", MediaFile.files[0]);
        }

        form_data.append("fname", $('input[name=mfname]').val());
        form_data.append("lname", $('input[name=mlname]').val());
        form_data.append("email", $('input[name=memail]').val());
        form_data.append("phone", $('input[name=mphone]').val());
        form_data.append("id", $('input[name=id]').val());
        form_data.append("ancienphoto", $('input[name=ancienphoto]').val());
        form_data.append("action", "update");

        if ($("#edit-form-data")[0].checkValidity()) {
            e.preventDefault();

            $.ajax({
                url: "action.php",
                method: "POST",
                data: form_data,
                contentType: false,
                cache: false,
                processData: false,
                success: function (data) {
                    // console.log(response);

                    delete form_data; //--- vider le form_data en javascript cool
                    dataresult = data.split('||||||||');
                    // console.log(dataresult[0].trim());
                    if (dataresult[0].trim() == "success")
                    {
                        Swal.fire({
                            title: dataresult[1],
                            html: dataresult[2],
                            icon: 'success'
                        });


                        $("#editModal").modal('hide');
                        $("#edit-form-data")[0].reset();
                        mediadiv.innerHTML = '';
                        showAllUsers();

                    } else {
                        Swal.fire({
                            title: dataresult[1],
                            html: dataresult[2],
                            icon: 'warning'
                        });

                        $("#addModal").modal('hide');
                        return false;
                    }
                }
            });
        }
    });

    //---delete ajax request

    $("body").on("click", ".delBtn", function (e) {
        // console.log("Working");
        e.preventDefault();
        var tr = $(this).closest('tr');
        del_id = $(this).attr('id');

        Swal.fire({
            title: 'êtes-vous sûre?',
            text: "Vous ne pourrez pas revenir en arrière!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, supprime-le !'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: "action.php",
                    type: "POST",
                    data: {del_id: del_id},
                    success: function (data) {
                        tr.css('background-color', '#ff6666');
                        delete form_data; //--- vider le form_data en javascript cool
                        dataresult = data.split('||||||||');
                        // console.log(dataresult[0].trim());
                        if (dataresult[0].trim() == "success")
                        {
                            Swal.fire({
                                title: dataresult[1],
                                html: dataresult[2],
                                icon: 'success'
                            });
                            showAllUsers();
                        }

                    }
                });
            }
        });
    });

    // Récupération de l'utisateur
    $("body").on("click", ".editBtn", function (e) {
        // console.log("Working");
        e.preventDefault();
        edit_id = $(this).attr('id');
        //  console.log(edit_id);
        $.ajax({
            url: "action.php",
            type: "POST",
            data: {edit_id: edit_id},
            success: function (response) {
                // console.log(response);
                data = JSON.parse(response);
                // on modifie le champ du formulaire
                // console.log(response.id);
                $("#id").val(data.id);
                $("#ancienphoto").val(data.image);
                $("#Blockmodifyphoto").html('<img src="./images/' + data.image + '" class="img-responsive" style="width:80%">');
                $("#fname").val(data.first_name);
                $("#lname").val(data.last_name);
                $("#email").val(data.email);
                $("#phone").val(data.phone);

            }
        });
    });

    //--- Show User
    $("body").on("click", ".infoBtn", function (e) {
        e.preventDefault();
        info_id = $(this).attr('id');
        $.ajax({
            url: "action.php",
            type: "POST",
            data: {info_id: info_id},
            success: function (response) {
                //console.log(response);
                data = JSON.parse(response);
                var image = '';
                //console.log(data.image);
                if (data.image == null)
                    image = 'photoDefaut.jpg';
                else
                    image = data.image;
                const timestamp = data.dateModify;
                const dateAjout = new Date(timestamp * 1000);
                var month = dateAjout.toLocaleString('default', {month: 'long'});
                if (timestamp > 0)
                    var alldate = '<small>' + dateAjout.getDate() + ' ' + month + ' ' + dateAjout.getFullYear() + ' à ' + dateAjout.getHours() + 'h:' + dateAjout.getMinutes() + ' min </small>';
                else
                    var alldate = '';
//const dateMont = dateAjout.getMonth()+1;

                Swal.fire({
                    title: '<strong>Informations sur l\'invité : ID(' + data.id + ')</strong>',
                    // text: "Delete succefully!!",
                    icon: 'info',
                    html: '<div class="card mx-auto">  \n\
 <img class="card-img-top" src="images/' + image + '" alt="image" style="width:100%"> <div class="card-body">\n\
   <h4 class="card-title text-center my-4">' + data.last_name + ' ' + data.first_name + '</h4> <div class="clearfix"> \n\
  <span class="float-start">' + data.email + '</span>\n\
 <span class="float-end">' + data.phone + '</span> <br />  <hr  class="my-4" />  \n\
<span class="text-center"> <strong> Modifié le </strong> ' + alldate + '</span> \n\
\n\
</div>  </div></div>',
                    showCancelButton: true,
                });

            }
        });

    });
});



function getAvatar(event) {
    var mediadiv = document.getElementById('previewphoto');
    if (event.target.files.length == 1) {
        var media = URL.createObjectURL(event.target.files[0]);
        var nameMedia = event.target.files[0]['name'];
        var typeMedia = nameMedia.split('.').pop();
        var sizeMedia = event.target.files[0]['size'];
        var textInput = nameMedia.replace("." + typeMedia, "");

        if (sizeMedia < 2000000000) {
            if (typeMedia == "jpeg" || typeMedia == "jpg" || typeMedia == "png" || typeMedia == "gif") {
                var newMedia = '<img src="' + media + '" class="img-responsive" style="width:80%">';
                var retour = document.createElement('br');
                mediadiv.innerHTML = '';//---- ce qui permet d'avoir qu'un seul element dans la div
                newMedia.width = "100";
                mediadiv.innerHTML = newMedia;
                mediadiv.append(retour);
                mediadiv.append(textInput);
            } else {
                mediadiv.innerHTML = '<h4>Extension de la photo incorrecte.</h4>';
                ToastMail('Extension de la photo incorrecte.', "error");
            }
        } else {
            ToastMail(sizeMedia + " : La taille du fichier est trop grande ", "error");
        }
    } else {
        ToastMail('Merci de sélectionner une photo', "error");
        mediadiv.innerHTML = '';
    }
}

var _URL = window.URL || window.webkitURL;

$("#photo").change(function (e) {
    var file, img;
    if ((file = this.files[0])) {
        img = new Image();
        var objectUrl = _URL.createObjectURL(file);
        img.onload = function () {
            //alert(this.width + " - hauteur - " + this.height);
            if (this.width < 200 || this.height < 200) {
                ToastMail(' Les dimensions de votre photo  ' + this.width + " * " + this.height + " sont inférieur au minimum requis 200 * 200 pixels  ", "error");
            }

            _URL.revokeObjectURL(objectUrl);
        };
        img.src = objectUrl;
    }
});


function ToastMail(text, statu) {
    Command: toastr[statu](text);
    toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-top-right", //---- top-center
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
}



function getmodifyAvatar(event) {
    var mediadiv = document.getElementById('Blockmodifyphoto');
    if (event.target.files.length == 1) {
        var media = URL.createObjectURL(event.target.files[0]);
        var nameMedia = event.target.files[0]['name'];
        var typeMedia = nameMedia.split('.').pop();
        var sizeMedia = event.target.files[0]['size'];
        var textInput = nameMedia.replace("." + typeMedia, "");

        if (sizeMedia < 2000000000) {
            if (typeMedia == "jpeg" || typeMedia == "jpg" || typeMedia == "png" || typeMedia == "gif") {
                var newMedia = '<img src="' + media + '" class="img-responsive" style="width:80%">';
                var retour = document.createElement('br');
                mediadiv.innerHTML = '';//---- ce qui permet d'avoir qu'un seul element dans la div
                newMedia.width = "100";
                mediadiv.innerHTML = newMedia;
                mediadiv.append(retour);
                mediadiv.append(textInput);
            } else {
                mediadiv.innerHTML = '<h4>Extension de la photo incorrecte.</h4>';
                ToastMail('Extension de la photo incorrecte.', "error");
            }
        } else {
            ToastMail(sizeMedia + " : La taille du fichier est trop grande ", "error");
        }
    } else {
        ToastMail('Merci de sélectionner une photo', "error");
        mediadiv.innerHTML = '';
    }
}

var _URL = window.URL || window.webkitURL;

$("#modifyphoto").change(function (e) {
    var file, img;
    if ((file = this.files[0])) {
        img = new Image();
        var objectUrl = _URL.createObjectURL(file);
        img.onload = function () {
            //alert(this.width + " - hauteur - " + this.height);
            if (this.width < 200 || this.height < 200) {
                ToastMail(' Les dimensions de votre photo  ' + this.width + " * " + this.height + " sont inférieur au minimum requis 200 * 200 pixels  ", "error");
            }

            _URL.revokeObjectURL(objectUrl);
        };
        img.src = objectUrl;
    }
});


         
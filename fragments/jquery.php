<script type="text/javascript">
    new DataTable('#datatable', {
        responsive: true,
        pageLength: 10,
        language: {
            info: 'Affichage de _PAGE_ sur _PAGES_ pages',
            infoEmpty: 'Auncun enregistrement',
            infoFiltered: '(Affichage de _MAX_ lignes)',
            lengthMenu: 'Affichage de _MENU_ enregistrements par page',
            zeroRecords: 'Aucune information - désolé',
            search: 'Recherche',
            scrollX: true
        }
    });

    //Recupération de la lste des villes d'une région
    $("#region").change(function (){
        if($("#region").val()!==''){
            $.post("<?=$app->getLink('ajax','list-villes')?>",
            {
              region: $("#region").val()
            },
            function(data, status){
                if(status === 'success'){
                    var result = JSON.stringify(data);
                    if(JSON.parse(result).length > 0){
                        $("#ville").find('option').remove().end().append('<option value="">--Villes--</option>').val("");
                        $("#quartier").find('option').remove().end().append('<option value="">--Quartiers--</option>').val("");
                        $("#ville").trigger("ville:updated");
                        $("#quartier").trigger("chosen:updated");
                        $.each(JSON.parse(result),function(i,j){
                            content = '<option value="'+j.vil_ident+'" '+(($('#idVille').val()>0 && $('#idVille').val()===j.vil_ident) ? 'selected' : '')+'>'+j.vil_libelle+'</option>';
                            $('#ville').append(content);
                        });
                        $("#ville").trigger("chosen:updated");
                        //on recharge tout ce qui avait été chargé lors de la premiere recherche
                        if($('#idQuartier').val()>0 || $('#idVille').val()>0){
                            $("#ville").trigger("change");
                        }
                    }
                    else {
                        $("#ville").find('option').remove().end().append('<option value="">--Villes--</option>').val("");
                        $("#quartier").find('option').remove().end().append('<option value="">--Quartiers--</option>').val("");
                        $("#ville").trigger("chosen:updated");
                        $("#quartier").trigger("chosen:updated");        
                        console.log('aucune donnees renvoyée');
                    }
                }
                else {
                    $("#ville").find('option').remove().end().append('<option value="">--Villes--</option>').val("");
                    $("#quartier").find('option').remove().end().append('<option value="">--Quartiers--</option>').val("");
                    $("#ville").trigger("chosen:updated");
                    $("#quartier").trigger("chosen:updated");  
                    console.log('aucune erreur est survenue dans le traitement');
                }
            });
        }
        else {
            $("#ville").find('option').remove().end().append('<option value="">--Villes--</option>').val("");
            $("#quartier").find('option').remove().end().append('<option value="">--Quartiers--</option>').val("");
            $("#ville").trigger("chosen:updated");
            $("#quartier").trigger("chosen:updated");
        }
    });
    
    //Récupération de la liste des quartiers d'une villes
    $("#ville").change(function (){
        if($("#ville").val()!==''){
            $.post("<?=$app->getLink('ajax','list-quartiers')?>",
            {
              ville: $("#ville").val()
            },
            function(data, status){
                if(status === "success"){
                    var result = JSON.stringify(data);
                    if(JSON.parse(result).length > 0){
                        $("#quartier").find('option').remove().end().append('<option value="">--Quartiers--</option>').val("");
                        $("#quartier").trigger("chosen:updated");
                        $.each(JSON.parse(result),function(i,j){
                            content = '<option value="'+j.qua_ident+'" '+(($('#idQuartier').val()>0 && $('#idQuartier').val()===j.qua_ident) ? 'selected' : '')+'>'+j.qua_libelle+'</option>';
                            $("#quartier").append(content);
                        });
                        $("#quartier").trigger("chosen:updated");
                    }
                    else {
                        $("#quartier").find('option').remove().end().append('<option value="">--Quartiers--</option>').val("");
                        $("#quartier").trigger("chosen:updated");
                        console.log('aucune donnees renvoyée');
                    }
                }
                else {
                    $("#quartier").find('option').remove().end().append('<option value="">--Quartiers--</option>').val("");
                    $("#quartier").trigger("chosen:updated");
                    console.log('aucune erreur est survenue dans le traitement');
                }
            });
        }
        else {
            $('#quartier').find('option').remove().end().append('<option value="">--Quartiers--</option>').val("");
            $("#quartier").trigger("chosen:updated");
        }
    });
    
    //Réinitialistation de la boite de recharge
    function reloadSearchResults (id) {
        switch (id){
            case 0:
                document.getElementById('immobilier').value = '';
                document.getElementById('region').value = '';
                document.getElementById('ville').value = '';
                document.getElementById('quartier').value = '';
                break;
            case 1:
                document.getElementById('region').value = '';
                document.getElementById('ville').value = '';
                document.getElementById('quartier').value = '';
                break;
            case 2:
                document.getElementById('ville').value = '';
                document.getElementById('quartier').value = '';
                break;
            case 3:
                document.getElementById('quartier').value = '';
                break;
            default:
                break;
        }
        document.getElementById("spoiler_id").submit();
    }
    
    
    //Filtre emplois
    function chargerSecteurs (initiales) {
        if($('#'+initiales+'Domaine').val()!==''){
            $.post("<?=$app->getLink('ajax','emplois-list-secteurs')?>",
            {
              domaine: $('#'+initiales+'Domaine').val()
            },
            function(data, status){
                if(status === 'success'){
                    var result = JSON.stringify(data);
                    if(JSON.parse(result).length > 0){
                        $('#'+initiales+'Secteur').find('option').remove().end().append('<option value="">Secteurs...</option>').val('');
                        $('#'+initiales+'Specialite').find('option').remove().end().append('<option value="">Spécialités...</option>').val('');
                        $.each(JSON.parse(result),function(i,j){
                            content = '<option value="'+j.spe_ident+'">'+j.spe_libelle+'</option>';
                            $('#'+initiales+'Secteur').append(content);
                        });
                    }
                    else {
                        $('#'+initiales+'Secteur').find('option').remove().end().append('<option value="">Secteurs...</option>').val('');
                        $('#'+initiales+'Specialite').find('option').remove().end().append('<option value="">Spécialités...</option>').val('');
                        console.log('aucune donnees renvoyée');
                    }
                }
                else {
                    console.log('aucune erreur est survenue dans le traitement');
                }
            });
        }
        else {
            $('#'+initiales+'Secteur').find('option').remove().end().append('<option value="">Secteurs...</option>').val('');
        }
    }
    //Filtre emplois
    function chargerSpecialites (initiales) {
        if($('#'+initiales+'Secteur').val()!==''){
            $.post("<?=$app->getLink('ajax','emplois-list-specialites')?>",
            {
              specialite: $('#'+initiales+'Secteur').val()
            },
            function(data, status){
                if(status === 'success'){
                    var result = JSON.stringify(data);
                    if(JSON.parse(result).length > 0){
                        $('#'+initiales+'Specialite').find('option').remove().end().append('<option value="">Spécialités...</option>').val('');
                        $.each(JSON.parse(result),function(i,j){
                            content = '<option value="'+j.typ_ident+'">'+j.typ_libelle+'</option>';
                            $('#'+initiales+'Specialite').append(content);
                        });
                    }
                    else {
                        $('#'+initiales+'Specialite').find('option').remove().end().append('<option value="">Spécialités...</option>').val('');
                        console.log('aucune donnees renvoyée');
                    }
                }
                else {
                    console.log('aucune erreur est survenue dans le traitement');
                }
            });
        }
        else {
            $('#'+initiales+'Specialite').find('option').remove().end().append('<option value="">Spécialités...</option>').val('');
        }
    }
    
    //Permet d'ajouter un article aux favoris
    /*$('#addFavorite').click(function (){
        $.post("<?//=$app->getLink('ajax','add-to-favorites')?>",
        {
          cookieName: $('#favoriteName').val(),
          cookieValue: $('#favoriteValue').val(),
          cookieOperation : 'add'
        },
        function(data, status){
            if(status === 'success'){
                var result = JSON.stringify(data);
                console.log(JSON.parse(result));
                $.notify("Ajouté au favoris",{positin:"top right", className:"success"});
            }
            else {
                $.notify("l\'ajout a échoué",{positin:"top right", className:"error"});
            }
        });
    });*/
    //Permet d'afficher le numero de téléhone
    $('#telAnnonceur').click(function (){
        $("#telAnnonceur").notify("<?=$this->FContacts->Mobile?>",{positin:"top right", className:"info"});
    });
    //Permet d'ajouter un article aux favoris
    function addFavorite (kname, kvalue){
        alertify.set('notifier','position', 'top-center');
        $.post("<?=$app->getLink('ajax','add-to-favorites')?>",
        {
          cookieName: kname,
          cookieValue: kvalue,
          cookieOperation : 'add'
        },
        function(data, status){
            if(status === 'success'){
                var result = JSON.stringify(data);
                console.log(JSON.parse(result));
                //$.notify("Ajouté au favoris",{positin:"top center", className:"success"});
                alertify.success('<span class="color:white">Ajouté au favoris</span>');
            }
            else {
                //$.notify("l'ajout a échoué",{positin:"top center", className:"error"});
                alertify.error('<span class="color:white">Ajout non effectué</span>');
            }
        });
    }
    //Permet de suprimer les favoris
    function removeFavorite (kname, kvalue){
        alertify.set('notifier','position', 'top-center');
        $.post("<?=$app->getLink('ajax','add-to-favorites')?>",
        {
          cookieName: kname,
          cookieValue: kvalue,
          cookieOperation : 'del'
        },
        function(data, status){
            if(status === 'success'){
                var result = JSON.stringify(data);
                console.log(JSON.parse(result));
                //$.notify("Supprimé des favoris",{positin:"top center", className:"success"});
                alertify.success('<span class="color:white">Supprimé des favoris</span>');
                window.location.reload();
            }
            else {
                //$.notify("l\'ajout a échoué",{positin:"top center", className:"error"});
                alertify.error('<span class="color:white">Suppression non effectuée</span>');
            }
        });
    }
    //Charger tous les 5s les messages whatsapp
    function updateWhatsappMessages (){
        let ident = 9;
        let routee = 'immobiliers';
        $.post("<?=$app->getLink('ajax','whatsapp-response-messages')?>",
        {
          id: ident,
          route: routee
        },
        function(data, status){
            if(status === 'success'){
                var result = JSON.stringify(data);
                var data = JSON.parse(result);
                if(data['message'] !== undefined){
                    const boxMessages = document.getElementById("messagesList");
                    const reponse = document.createElement("div");
                    reponse.innerHTML = data['message'];
                    reponse.innerHTML += '<span class="metadata"><span class="time"></span></span>';
                    reponse.classList.add("message");
                    reponse.classList.add("received");
                    boxMessages.appendChild(reponse);
                }
            }
        });
    }
    //Selection unique d'image depuis le modal bibliotheque
    function selectedImage (){
        $('#nom_image').val(document.bibliotheque.nomImage.value);
        //$('#nom_image').prop('disabled', true);
        //var modalImg = document.getElementById("formImage");
        //modalImg.src = '../../public/images/'+document.bibliotheque.nomImage.value;
        $('#bibliotheque').modal('toggle');
    }
    
    function terrainCheck (check){
        var thisCheck = $('#'+check);
        if (thisCheck.is (':checked')) {
            if(check==='ter_route_proche_sign'){
                $('#ter_route_proche').removeAttr('disabled');
            }
            if(check==='ter_institution_proche_sign'){
                $('#ter_institution_proche').removeAttr('disabled');
            }
            
        } else {
            if(check==='ter_route_proche_sign'){
                $('#ter_route_proche').val('');
                $('#ter_route_proche').attr('disabled','disabled');
            }
            if(check==='ter_institution_proche_sign'){
                $('#ter_institution_proche').val('');
                $('#ter_institution_proche').attr('disabled','disabled');
            }
        }
    }

    //Search option reload
    $(document).ready(function(){
        //setInterval(updateWhatsappMessages, 30000);
    });
    
    
    
</script>

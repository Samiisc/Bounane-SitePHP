//override defaults
alertify.defaults.transition = "slide";
alertify.defaults.theme.ok = "btn btn-primary";
alertify.defaults.theme.cancel = "btn btn-danger";
alertify.defaults.theme.input = "form-control";
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
$(document).ready(function(){
  $('[data-bs-toggle="tooltip"]').tooltip();
});

//Pages admin, recuperation des infos pour chaque type d'objet
function AdmLoadSingleRecord (ident) {
    $.post("../../../ajax/admin-load-object-by-id",
    {
      application: $('#application').val(),
      objet: $('#objet').val(),
      ident : ident
    },
    function(data, status){
        if(status === 'success'){
            var result = JSON.stringify(data);
            if(JSON.parse(result).length > 0){
                if($('.accordion-button').attr('aria-expanded')==='false'){
                    $('.accordion-button').trigger('click');
                }
                $.each(JSON.parse(result),function(i,j){
                    if($('#objet').val()==='etudes_annees_academiques'){
                        $('#ident').val(j.eaa_ident);
                        $('#eaa_annee_prec').val(j.eaa_annee_prec);
                        $('#eaa_annee_suiv').val(j.eaa_annee_suiv);
                    }
                    if($('#objet').val()==='pays'){
                        $('#ident').val(j.pay_ident);
                        $('#pay_libelle').val(j.pay_libelle);
                    }
                    if($('#objet').val()==='regions'){
                        $('#ident').val(j.reg_ident);
                        $('#reg_libelle').val(j.reg_libelle);
                        $('#reg_pays').val(j.reg_pays);
                    }
                    if($('#objet').val()==='villes'){
                        $('#ident').val(j.vil_ident);
                        $('#vil_libelle').val(j.vil_libelle);
                        $('#vil_region').val(j.vil_region);
                    }
                    if($('#objet').val()==='membres'){
                        $('#ident').val(j.mem_ident);
                        $('#mem_prenom').val(j.mem_prenom);
                        $('#mem_nom').val(j.mem_nom);
                        $('#mem_email').val(j.mem_email);
                    }
                    if($('#objet').val()==='etudes_cycles'){
                        $('#ident').val(j.etc_ident);
                        $('#etc_libelle').val(j.etc_libelle);
                    }
                    if($('#objet').val()==='etudes_niveaux'){
                        $('#ident').val(j.niv_ident);
                        $('#niv_libelle').val(j.niv_libelle);
                        $('#niv_code').val(j.niv_code);
                    }
                });
            }
            else {
                $.notify("Aucun donnée renvoyée",{positin:"top center", className:"error"});
                console.log('aucune donnees renvoyée');
            }
        }
    });
}
function AdmDeleteSingleRecord (ident){
    $('#operation').val('delete');
    alertify.set('notifier','position', 'top-center');
    alertify.confirm(
        'Suppression d\'enregistrement', 
        'La suppression des données de la plateforme est irréversible. Si la donnée à supprimer est utilisée par d\'autres fonctionnalités, cela peut engendrer un dysfonctionnelent de la plateforme. êtes-vous sûr de vouloir supprimer ? ', 
        function(){
            $.post("../../../ajax/admin-delete-object-by-id",
            {
              application: $('#application').val(),
              objet: $('#objet').val(),
              ident : ident
            },
            function(data, status){
                if(status === 'success'){
                    var result = JSON.stringify(data);
                    console.log(JSON.parse(result).length);
                    if(JSON.parse(result).length > 0){
                        alertify.success('<div style="color:white;text-align:center;"> Enregistrement supprimé</div>');
                        location.reload();
                        //location.assign('../../'+$('#application').val()+'/'+$('#objet').val()+'/espace-admin.xhtml');
                    }
                    else {
                        alertify.error('<div style="color:white;text-align:center;"> Mise à jour non effectuée</div>');
                    }
                }
                else {
                    alertify.error('<div style="color:white;text-align:center;"> Erreur de traitement</div>');
                }
            });
        },
        function(){ 
            alertify.error('<div style="color:white;text-align:center;"> Demande annulée</div>');
    });
}
function AdmNewRecord (){
    switch ($('#objet').val()){
        case 'etudes_annees_academiques':
            $('#ident').val(0);
            $('#eaa_annee_prec').val('');
            $('#eaa_annee_suiv').val('');
            break;
        case 'pays':
            $('#ident').val(0);
            $('#pay_libelle').val('');
            break;
        case 'regions':
            $('#ident').val(0);
            $('#reg_libelle').val('');
            break;
        case 'villes':
            $('#ident').val(0);
            $('#vil_libelle').val('');
            break;
        case 'membres':
            $('#ident').val(0);
            $('#mem_prenom').val('');
            $('#mem_nom').val('');
            $('#mem_email').val('');
            $('#mem_password').val('');
            break;
        case 'etudes_cycles':
            $('#ident').val(0);
            $('#etc_libelle').val('');
        case 'etudes_niveaux':
            $('#ident').val(0);
            $('#niv_libelle').val('');
            $('#niv_code').val('');
            break;
        default:
            alertify.error('<div style="color:white;text-align:center;"> Erreur de traitement</div>');
            break;
    }
}
//Permet de lancer l'enregistrement d'un nouvelle elemnt
function AdmSaveNewRecord () {
    $('#operation').val('save');
    var erreur = false;
    alertify.set('notifier','position', 'top-center');
    if($('#objet').val()==='pays'){
        if($('#pay_libelle').val()==='')
            erreur = true;
    } 
    if($('#objet').val()==='regions'){
        if($('#reg_libelle').val()==='' || $('#reg_pays').val()==='' || $('#reg_pays').val()==='0')
            erreur = true;
    } 
    if($('#objet').val()==='villes'){
        if($('#vil_libelle').val()==='' || $('#vil_region').val()==='' || $('#vil_region').val()==='0')
            erreur = true;
    } 
    if($('#objet').val()==='membres'){
        if($('#mem_prenom').val()==='' || $('#mem_nom').val()==='' || $('#mem_email').val()==='' || $('#mem_password').val()==='')
            erreur = true;
    } 
    if($('#objet').val()==='etudes_annees_academiques'){
       if($('#eaa_annee_prec').val()==='' || $('#eaa_annee_suiv').val()==='')
            erreur = true;
    }
    if($('#objet').val()==='etudes_cycles'){
       if($('#etc_libelle').val()==='')
            erreur = true;
    } 
    if($('#objet').val()==='etudes_niveaux'){
       if($('#niv_libelle').val()==='')
            erreur = true;
    } 
    if(erreur){
        alertify.error('<div style="color:white;text-align:center;">Données saisie incorrecte</div>');
    } 
    else {
        $.post("../../../ajax/admin-save-new-object",
        $( "#AdminOperationsForm").serialize(),
        function(data, status){
            if(status === 'success'){
                var result = JSON.stringify(data);
                console.log(JSON.parse(result).length);
                if(JSON.parse(result).length > 0){
                    alertify.success('<div style="color:white;text-align:center;"> Mise à jour effectuée</div>');
                    location.reload();
                    //location.assign('../../'+$('#application').val()+'/'+$('#objet').val()+'/espace-admin.xhtml');
                }
                else {
                    alertify.error('<div style="color:white;text-align:center;"> Erreur de traitement</div>');
                }
            }
            else {
                alertify.error('<div style="color:white;text-align:center;"> Erreur de traitement</div>');
            }
        });
    }
}
//Permet de lancer la mise à jour d'un elemnt
function AdmUpdateRecord () {
    $('#operation').val('update');
    var erreur = false;
    alertify.set('notifier','position', 'top-center');
    if($('#objet').val()==='pays'){
        if($('#pay_libelle').val()==='')
            erreur = true;
    } 
    if($('#objet').val()==='regions'){
        if($('#reg_libelle').val()==='' || $('#reg_pays').val()==='' || $('#reg_pays').val()==='0')
            erreur = true;
    } 
    if($('#objet').val()==='villes'){
        if($('#vil_libelle').val()==='' || $('#vil_region').val()==='' || $('#vil_region').val()==='0')
            erreur = true;
    } 
    if($('#objet').val()==='membres'){
       if($('#mem_prenom').val()==='' || $('#mem_nom').val()==='' || $('#mem_email').val()==='')
            erreur = true;
    } 
    if($('#objet').val()==='etudes_annees_academiques'){
       if($('#eaa_annee_prec').val()==='' || $('#eaa_annee_suiv').val()==='')
            erreur = true;
    } 
    if($('#objet').val()==='etudes_cycles'){
       if($('#etc_libelle').val()==='')
            erreur = true;
    } 
    if($('#objet').val()==='etudes_niveaux'){
       if($('#niv_libelle').val()==='')
            erreur = true;
    } 
    if(erreur){
        alertify.error('<div style="color:white;text-align:center;">Données saisie incorrecte</div>');
    } 
    else {
        $.post("../../../ajax/admin-update-object",
        $( "#AdminOperationsForm").serialize(),
        function(data, status){
            if(status === 'success'){
                var result = JSON.stringify(data);
                console.log(JSON.parse(result).length);
                if(JSON.parse(result).length > 0){
                    alertify.success('<div style="color:white;text-align:center;"> Mise à jour effectuée</div>');
                    location.reload();
                    //location.assign('../../'+$('#application').val()+'/'+$('#objet').val()+'/espace-admin.xhtml');
                }
                else {
                    alertify.error('<div style="color:white;text-align:center;"> Erreur de traitement</div>');
                }
            }
            else {
                alertify.error('<div style="color:white;text-align:center;"> Erreur de traitement</div>');
            }
        });
    }
}
function AdmChangeStatut (ident, champ){
    var statut = $('#statutActif'+ident).is(':checked');
    $('#operation').val('update');
    alertify.set('notifier','position', 'top-center');
    alertify.confirm(
        'Changement de statut', 
        'Le changement d\'un statut peut entrainer le non affichage de certaines informations ou encore le dysfonctionnelent du site, voulez-vous vraiment continuer', 
        function(){
            $.post("../../../ajax/admin-change-statut-object-by-id",
            {
              application: $('#application').val(),
              objet: $('#objet').val(),
              ident : ident,
              champ : champ,
              valeur : statut
            },
            function(data, status){
                if(status === 'success'){
                    var result = JSON.stringify(data);
                    console.log(JSON.parse(result).length);
                    if(JSON.parse(result).length > 0){
                        alertify.success('<div style="color:white;text-align:center;"> Mise à jour effectuée</div>');
                        //location.reload();
                    }
                    else {
                        alertify.error('<div style="color:white;text-align:center;"> Mise à jour non effectuée</div>');
                        location.reload();
                    }
                }
                else {
                    alertify.error('<div style="color:white;text-align:center;"> Erreur de traitement</div>');
                    location.reload();
                }
            });
        },
        function(){ 
            if(statut){
                $('#statutActif').attr('checked','false');
            }else {
                $('#statutActif').attr('checked','true');
            }
            alertify.error('<div style="color:white;text-align:center;"> Demande annulée</div>');
            location.reload();
            //location.assign('../../'+application+'/'+objet+'/espace-admin.xhtml');
    });
}

/*$('#activePays').click('click', function(){
    alertify.set('notifier','position', 'top-center');
    alertify.confirm(
        'Pays', 
        'Vous allez activer/désactiver ce pays pour la partie études, il y a un risque que tous les traitements basés sur ce pays soient impactés, voulez-vous vraiment continuer', 
        function(){ 
            $.post("../../../ajax/type-immobiliers",
            {
                formName : 'ImmobiliersTypeAnnonces',
                ident : $('#ident').val(),
                libelle : $('#libelle').val(),
                commentaires : $('#commentaires').val(),
                statut : $('#statut').is(':checked')
            },
            function(data, status){
                if(status === 'success'){
                    var result = JSON.stringify(data);
                    if(JSON.parse(result).length > 0){
                        alertify.success('Mise à jour effectuée');
                        location.assign('../../'+($('#libelle').val()).toLowerCase()+'/'+$('#idAnnonce').val()+'/traitement-annonces.xhtml');
                    }
                    else {
                        alertify.error('La mise à jour à échouée');
                    }
                }
                else {
                    alertify.error('Erreur de traitement');
                }
            });
        },
        function(){ 
            alertify.error('<div style="color:white;text-align:center;"> Demande annulée</div>');
    });
});*/

function AdmRenvoyerMail(ident) {
    alertify.set('notifier','position', 'top-center');
    $('#ident').val(ident);
    var mail = $('#destinataire').val();
    if(mail==='' || !validateEmail(mail)){
        alertify.error('<div style="color:white;text-align:center;"> Adresse email incorrecte</div>');
    }
    else {
        alertify.confirm(
            'Envoi de mail', 
            'Vous êtes sur le point d\'envoyer le mail de cette opération vers l\'adresse '+$('#destinataire').val()+', voulez-vous vraiment continuer', 
            function(){
                $.post("../../../ajax/admin-process-operation",
                $( "#AdminOperationsForm").serialize(),
                function(data, status){
                    if(status === 'success'){
                        var result = JSON.stringify(data);
                        console.log(JSON.parse(result).length);
                        if(JSON.parse(result).length > 0){
                            alertify.success('<div style="color:white;text-align:center;"> Traitement effectué</div>');
                        }
                        else {
                            alertify.error('<div style="color:white;text-align:center;"> Le traitement à échoué</div>');
                        }
                    }
                    else {
                        alertify.error('<div style="color:white;text-align:center;"> Erreur de traitement</div>');
                    }
                });
            },
            function(){ 
                alertify.error('<div style="color:white;text-align:center;"> Demande annulée</div>');
        });
    }
}

function validateEmail(e) {
  const patt = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
  return patt.test(e);
}
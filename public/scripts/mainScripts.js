// Back to top button
$(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
        $('.back-to-top').fadeIn('slow');
    } else {
        $('.back-to-top').fadeOut('slow');
    }
});

// back to top button
$('.back-to-top').click(function () {
    $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
    return false;
});

// Testimonials carousel
$(".testimonial-carousel").owlCarousel({
    autoplay: true,
    smartSpeed: 1000,
    margin: 24,
    dots: false,
    loop: true,
    nav : true,
    navText : [
        '<i class="bi bi-arrow-left"></i>',
        '<i class="bi bi-arrow-right"></i>'
    ],
    responsive: {
        0:{
            items:1
        },
        992:{
            items:2
        }
    }
});

// Partenaires carousel
$('.vendor-carousel').owlCarousel({
    loop: true,
    margin: 45,
    dots: false,
    autoplay: true,
    smartSpeed: 1000,
    responsive: {
        0:{
            items:2
        },
        576:{
            items:4
        },
        768:{
            items:6
        },
        992:{
            items:8
        }
    }
});

//chosen plugin activation
$(".chosen-select").chosen({no_results_text: "Pas de correspondance !"});
$(".chosen-select").chosen();

//Form validator activation
jQuery(document).ready(function(){
    // binds form submission and fields to the validation engine
    jQuery.noConflict();
    $('#ImmobiliersFormVillas').validationEngine('attach');
});

$('#radioBtn a').on('click', function(){
    var sel = $(this).data('title');
    var tog = $(this).data('toggle');
    $('#'+tog).prop('value', sel);
    
    $('a[data-toggle="'+tog+'"]').not('[data-title="'+sel+'"]').removeClass('active').addClass('notActive');
    $('a[data-toggle="'+tog+'"][data-title="'+sel+'"]').removeClass('notActive').addClass('active');
});

$('#updateTypImmo').on('click', function(){
    alertify.set('notifier','position', 'top-center');
    alertify.confirm(
        'Mise à jour type immobilier', 
        'Si vous avez changé le libellé du bien immobilier, le lien vers cette page sera invalide, voulez-vous vraiment mettre à jour ?', 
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
            alertify.error('Demande annulée');
    });
});

/*function validateChangePays (initValue){
    if(typeof initValue == 'undefined' || initValue==0){
        document.getElementById('SelectPaysForm').submit();
    }
    else {
        if(typeof document.getElementById("payscible").value=='undefined' || document.getElementById("payscible").value==0){
            document.getElementById('SelectPaysForm').submit();
        }
        else {
            alertify.confirm(
                    'Liste des pays', 
                    'Lorsque vous changez de pays, votre formulaire sera réinitialisé \n Ete-vous sûr de vouloir continuer ?', 
                    function(){ document.getElementById('SelectPaysForm').submit(); },
                    function(){ 
                        document.getElementById("payscible").value = initValue;
                        alertify.error('Demande annulée');
                    });
 
            
        }
    }
}*/
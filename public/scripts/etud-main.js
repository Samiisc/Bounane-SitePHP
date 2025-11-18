(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();
    
    
    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.sticky-top').addClass('shadow-sm').css('top', '0px');
        } else {
            $('.sticky-top').removeClass('shadow-sm').css('top', '-150px');
        }
    });
    
    
    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    // Modal Video
    var videoSrc;
    $('.btn-play').click(function () {
        videoSrc = $(this).data("src");
    });
    
    $('#videoModal').on('shown.bs.modal', function (e) {
        $("#video").attr('src', videoSrc + "?autoplay=1&amp;modestbranding=1&amp;showinfo=0");
    });
    $('#videoModal').on('hide.bs.modal', function (e) {
        $("#video").attr('src', videoSrc);
    });


    // Product carousel
    $(".product-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        margin: 25,
        loop: true,
        center: true,
        dots: false,
        nav: true,
        navText : [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ],
        responsive: {
			0:{
                items:1
            },
            576:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:3
            }
        }
    });


    // Testimonial carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        items: 1,
        loop: true,
        dots: true,
        nav: false
    });
    
    //Gestion de popin
    $('#view-alert').click('closed.bs.alert', function () {
        $(".alert").alert('close');
        $('#alert-message').remove();
    });
    
    //activation / desactivation de la date de retour
    $('#typebilletOn').click(function  (){
        $("#dateretour").val('jj/mm/aaaa');
        $("#dateretour").prop('disabled', true);
    });
    $('#typebilletOff').click(function  (){
        $("#dateretour").prop('disabled', false);
    });
    
    //Gestion du slider des articles
    $('#exampleSlider').multislider({
        interval: 4000,
        slideAll: true,
        duration: 1500
    });
})(jQuery);

//override defaults
/*alertify.defaults.transition = "slide";
alertify.defaults.theme.ok = "btn btn-primary";
alertify.defaults.theme.cancel = "btn btn-danger";
alertify.defaults.theme.input = "form-control";*/

function submitPreinscription (){
    $("#preinscriptionForm").submit();
}

function validateChangePays (initValue){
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
}
function controlAntispam (){
    var nbr1 = Number(document.getElementById('nbr1').innerText);
    var nbr2 = Number(document.getElementById('nbr2').innerText);
    var nbr3 = Number(document.getElementById('nbr3').value);// Number($('#nbr3').val());    
    var rs=false;
    var op = document.getElementById('op').innerText; //$('#op').text(); 
    switch (op) {
        case '+':
            if((nbr1 + nbr2) == nbr3) {
                rs = true;
            }
            break;
        case '-':
            if((nbr1 - nbr2) == nbr3) {
                rs = true;
            }
            break;
        case '*':
            if((nbr1 * nbr2) == nbr3) {
                rs = true;
            }
            break;
        default:
            break;
    }
    
    document.getElementById('antispam').value = nbr1 + '' + op + '' + nbr2 + '=' + nbr3;
    
    if(!rs) {
        alertify.set('notifier','position', 'top-center');
        alertify.error('contrôle antispam incorrect, veuillez corriger');
        return false;
    }
    return true;
}

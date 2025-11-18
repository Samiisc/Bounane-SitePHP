<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace uris;

/**
 * Description of includes
 *
 * @author a621267
 */
class Includes {
    /**
     * Chaque script JS devant etre inclue dans une page, le mettre ici en ajoutant les cases
     * @param type $file_name
     * @return array
     */
    static function includeFiles($route, $view) {

        $files = array(
                'styles'=>array(
                    'public/bootstrap-5.3.0-alpha3/css/bootstrap.min.css',
                    //'public/styles/membre/datatables.min.css',
                    'public/bootstrap-icons-1.10.3/bootstrap-icons.css',
                    'public/styles/social-icons.css',
                    'public/styles/pretty-checkbox.min.css',
                    'public/fontawesome-free-6.1.2-web/css/all.min.css',
                    'public/owlcarousel/assets/owl.carousel.min.css',
                    'public/chosen-v1.8.7/chosen.min.css',
                    'public/animate/animate.min.css',
                    /*'public/styles/bootstrap-social.css',*/
                    'public/alertifyjs/css/alertify.min.css',
                    'public/ckeditor5/ckeditor5.css',
                    'public/styles/owaTemplate.min.css',
                    'public/styles/owaSwipper.min.css',
                    'public/styles/mainStyles.css'
                ),
                'scripts'=>array(
                    'public/alertifyjs/alertify.min.js',
                    'public/jquery/jquery-3.7.0.min.js',
                    //'public/scripts/datatables.min.js',
                ),
                'footer'=>array(
                    'public/jquery/jquery-3.4.1.min.js',
                    'public/jquery-ui-1.13.2/external/jquery/jquery.js',
                    'public/bootstrap-5.3.0-alpha3/js/bootstrap.bundle.js',
                    'public/scripts/dataTables.js',
                    'public/scripts/dataTables.bootstrap5.js',
                    'public/scripts/isotope.js',
                    'public/wow/wow.min.js',
                    'public/easing/easing.min.js',
                    'public/waypoints/waypoints.min.js',
                    'public/counterup/counterup.min.js',
                    'public/owlcarousel/owl.carousel.min.js',
                    'public/scripts/tabs.js',
                    'public/scripts/custom.js',
                    'public/scripts/popup.js',
                    'public/chosen-v1.8.7/chosen.jquery.min.js',
                    'public/validation/jquery.validationEngine.js',
                    'public/validation/jquery.validationEngine-fr.js',
                    'public/scripts/mainScripts.js'
                )
            );
        
        if(!is_null($route) && !empty($route) && !is_null($view) && !empty($view)) {
            switch ($route) {
                case 'home':
                    switch ($view) {
                        case 'home':
                            $files['footer'][] = 'public/scripts/home-slider.js';
                            break;
                        case 'notfound':
                        case 'a-propos':
                        case 'partenaires':
                        case 'cookies':
                        case 'aides':
                        case 'faqs':
                        case 'mentions-legales':
                        case 'confidentialites':
                        case 'plan-du-site':
                        case 'nos-conseils':
                        case 'contrat-de-services':
                        //case 'authentification':
                        case 'tableau-de-bord':
                            break;
                        default :
                            break;
                    }
                    break;
                case 'authentification':
                    $files['styles'][] = 'public/alertifyjs/css/alertify.min.css';
                    $files['scripts'][] = 'public/alertifyjs/alertify.min.js';
                    break;
                case 'membre':
                    switch ($view) {
                        case 'espace-membre':
                        case 'mes-demandes-orientation':
                            $files['styles'][]='public/styles/membre/membre-espace.css';
                            /*$files['styles'][]='public/styles/membre/dataTables.bootstrap4.min.css';*/
                            $files['styles'][]='public/DataTables/datatables.min.css';
                            $files['scripts'][] = 'public/DataTables/datatables.min.js';
                            
                            $files['footer'][]='public/scripts/membre/membre-jquery.js';
                            $files['footer'][]='public/scripts/membre/membre-bootstrap.js';
                            /*$files['footer'][]='public/scripts/membre/membre-easing.js';*/
                            
                            $files['footer'][]='public/scripts/membre/membre-espace.js';
                            $files['footer'][]='public/scripts/membre/membre-chartjs.js';
                            
                            //$files['footer'][]='public/scripts/membre/jquery.dataTables.min.js';
                            //$files['footer'][]='public/scripts/membre/dataTables.bootstrap4.min.js';
                            $files['footer'][]='public/scripts/membre/datatables-demo.js';
                            
                            break;
                        default :
                            break;
                    }
                    break;
                case 'immobiliers':
                    $files['styles'][] = 'public/styles/immo-style.css';
                    $files['styles'][] = 'public/styles/search.css';
                    $files['styles'][] = 'public/styles/forms.css';
                    
                    $files['styles'][] = 'public/styles/electro-slick.css';
                    $files['styles'][] = 'public/styles/electro-slick-theme.css';
                    $files['styles'][] = 'public/styles/electro-nouislider.min.css';
                    $files['styles'][] = 'public/styles/electro-style.css';
                    $files['styles'][] = 'public/styles/lightbox.min.css';
                    
                    $files['footer'][] = 'public/scripts/immo-main.js';
                    
                    $files['footer'][] = 'public/scripts/electro-slick.min.js';
                    $files['footer'][] = 'public/scripts/electro-nouislider.min.js';
                    $files['footer'][] = 'public/scripts/electro-jquery.zoom.min.js';
                    $files['footer'][] = 'public/scripts/electro-main.js';
                    $files['footer'][] = 'public/scripts/lightbox.min.js';
                    $files['footer'][] = 'public/scripts/notify.min.js';
                    break;
                case 'emplois':
                    $files['styles'][] = 'public/styles/forms.css';
                    $files['styles'][] = 'public/styles/emplois-styles.css';
                    $files['styles'][] = 'public/styles/empl-style.css';
                    $files['scripts'][] = 'public/scripts/emplois-scripts.js';
                    $files['footer'][] = 'public/scripts/empl-main.js';
                    break;
                case 'etudes':
                    $files['styles'][] = 'public/styles/forms.css';
                    $files['styles'][] = 'public/styles/etud-style.css';
                    $files['styles'][] = 'public/alertifyjs/css/alertify.min.css';
                    $files['styles'][] = 'public/alertifyjs/css/themes/bootstrap.min.css';
                    $files['styles'][] = 'public/styles/multislider.min.css';
                    $files['scripts'][] = 'public/alertifyjs/alertify.min.js';
                    $files['footer'][] = 'public/scripts/multislider.min.js';
                    $files['footer'][] = 'public/scripts/etud-main.js';
                    break;
                case 'voyages':
                    $files['styles'][] = 'public/styles/voya-style.css';
                    $files['footer'][] = 'public/scripts/voya-main.js';
                    break;
                case 'admin':
                    $files['styles'][]='public/styles/membre/membre-espace.css';
                    $files['footer'][]='public/scripts/membre/membre-jquery.js';
                    $files['footer'][]='public/scripts/membre/membre-bootstrap.js';
                    $files['footer'][]='public/scripts/membre/membre-easing.js';
                    $files['footer'][]='public/scripts/membre/membre-chartjs.js';
                    $files['footer'][]='public/scripts/admin.js';
                    break;
                case 'notfound':
                    break;
                default :
                    $files = array();
                    break;
            }
        }
        return $files;
    }
}

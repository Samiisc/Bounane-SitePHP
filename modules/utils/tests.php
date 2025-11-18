<style type="text/css">
    #bloc1{
        
    }
    .bloc1{
        
    }
    .entete{
       border: 1px dashed #26386d;width: 50%;margin-bottom: 2px; 
    }
    a{
        color:green;
    }
    a:active{
        color:red;
    }
    a:visited{
        color:pink;
    }
    
</style>

<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
/*$ident = array('templates'=>array(
            sha1('Adede Tama KEITA')=>array(
                'identity' => array('author'=>'Mathias KEITA', 'Creation'=>'11/10/2020', 'Modified'=>'11/10/2020'),
                'pricing' => array('Price'=>88,'paymentMode'=>'all', 'paymentStatut'=>'Y', 'Facture'=>'http://test.php'),
                'folder' =>'falcon',
                'Structure'=> array(
                    'wiki'=>'falconPresentes',
                    'information'=>'falconInfos',
                )
                
            ),
        
));

$app = array();

echo '<pre/>';
$ident = array(
        'translate'=> array(
            'open'=>'2020-10-22', 
            'id'=>'ddseefdfdfdf77', 
            'module'=>'translate', 
            'history'=>array(
                array('module'=>'translate', 'referee'=>'vue1', 'current'=>'vue2', 'indate'=>'2020-10-22', 'outdate'=>'2020-10-22'),
                array('module'=>'translate', 'referee'=>'vue3', 'current'=>'vue5', 'indate'=>'2020-10-22', 'outdate'=>'2020-10-22')
                ), 
            'close'=>'2020-10-22'
        ),
        'database'=> array(
            'open'=>'2020-10-23', 
            'id'=>'ddseefdfdfdfdf', 
            'module'=>'mutualisation', 
            'history'=>array(
                array('module'=>'database', 'referee'=>'vue8', 'current'=>'vue9', 'indate'=>'2020-10-23', 'outdate'=>'2020-10-23'),
                array('module'=>'conception', 'referee'=>'vue4', 'current'=>'vue6', 'indate'=>'2020-10-23', 'outdate'=>'2020-10-23')
                ), 
            'close'=>'2020-10-23'
        )
    );*/
$route = array('openwebart'=>array(
                    'accueil'=>array(
                        'headers'=>'mainHeader',
                        'templates'=>'home',
                        'squelettes'=>'index',
                        'views'=>'home',
                        'controllers'=>'',
                        'functions'=>"",
                        'interceptors'=>array('before'=>'', 'after'=>''),
                        'services'=>'',
                        'forms'=>array(),
                        'pathParams'=>array('dateDebut'=>'','categorie'=>''),
                        'requestParams'=>array('nom'=>'','prenom'=>''),
                        'protect'=>true
                    ),
                ),
                'page'=>array(
                    'notfound'=>array(
                        'headers'=>'mainHeader',
                        'templates'=>'_404',
                        'squelettes'=>'_404',
                        'views'=>'_404',
                        'controllers'=>'',
                        'functions'=>"",
                        'interceptors'=>array('before'=>'', 'after'=>''),
                        'services'=>'',
                        'forms'=>array(),
                        'pathParams'=>array('dateDebut'=>'','categorie'=>''),
                        'requestParams'=>array('nom'=>'','prenom'=>''),
                        'protect'=>true
                    ),
                ),
    );
var_dump(json_encode($route));

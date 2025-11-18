<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace routes;
/**
 * Description of Routes
 *
 * @author a621267
 */
class Routing{
    
    /**
     * RESPECTER LE FORMALISE (l'ordre n'est pas important sauf pour NAME qui doit etre le premier)
     * name             // Nom de la route
     * controller       // Controleur frontal (principal)
     * validator        // Validateur principal (chaque formulaire peut aussi avoir son validateur cf. formulaires)
     * interceptor      // Intercepteurs s'il y en a
     * isProtected      // Si l'url est protégé ou nom (protection HTTP)
     * services         // Tableau des services affectés à cette route
     * forms            // Tableau des formulaires de la vues liée à cette route
     * view             // Vues liée à la route
     */
    
    static function load ($config, $RParam, $VParam) {
        
        if(!is_null($config->get('directories')) && isset($config->get('directories')['routes'])) {
            $routesContent = file_get_contents($config->get('directories')['routes'].'/routes.json');
            if($routesContent != false) {
                $routesList = json_decode($routesContent, true);
                if($routesList != false){
                    $RObject = 'notfound';
                    $VObject = 'notfound';
                    if(isset($routesList[$RParam]) && isset($routesList[$RParam][$VParam])){
                        $RObject = $RParam;
                        $VObject = $VParam;
                    }
                    //Le fichier vue n'existe pas
                    if(!file_exists($config->get('directories')['views'].'/'.$routesList[$RObject][$VObject]['views'].'.php')){
                        $RObject = 'notfound';
                        $VObject = 'notfound';
                    }

                    $route = new \routes\Route($config, $routesList[$RObject][$VObject], $RObject, $VObject);
                    $route->setRouteList($routesList);
                    
                    //Génération dynamique des liens
                    if($config->get('configs')['updateRoute']) {
                        foreach ($routesList as $rKey=>$rRoute){
                            foreach ($rRoute as $vKey=>$vView){
                                $fileName = 'Link'.md5($rKey.$vKey);
                                $str = '<?php'.chr(10);
                                $str .= 'namespace modules\links;'. chr(10);
                                $str .= 'class '.$fileName.' {'. chr(10);
                                $str .= 'static function getLink () {'. chr(10);
                                $str .= 'return \'';
                                $str .= '/'.$rKey;
                                if(isset($vView['pathParams']) && sizeof($vView['pathParams'])>0){
                                    foreach ($vView['pathParams'] as $rK=>$rV){
                                        if(empty($rV)) {
                                            $str .= '/#';
                                        }
                                        else {
                                            $str .= '/'.$rV;
                                        }
                                    }
                                }
                                $str .= '/'.$vKey.'.xhtml';
                                if(isset($vView['requestParams']) && sizeof($vView['requestParams'])>0){
                                     $str .= '?';
                                     $cpt=0;
                                    foreach ($vView['requestParams'] as $vK=>$vV){
                                        if(empty($vV)) {
                                            $str .= $vK.'=#';
                                        }
                                        else {
                                            $str .= $vK.'='.$vV;
                                        }
                                        if($cpt<sizeof($vView['requestParams'])-1){
                                            $str .= '&';
                                        }
                                        $cpt++;
                                    }
                                }
                                $str .= '\';' . chr(10);
                                $str .= '}'. chr(10);
                                $str .= '}';
                                file_put_contents($config->get('directories')['links'].'/'.$fileName.'.php', $str);
                            }
                        }
                    }
                    
                    return $route ;
                }
            }
        }
        
        //$routing = new \routes\Routing($config);
        //$routing->name('home')->headers('header1')->staticText('bienvenus-a-iwol')->datParam('dateArrivee')->strParam('nomVisiteur');
        //$routing->views(new \templates\conception\installation($config));
        //**********************************************************************
        // APPELS AJAX
        //$routing->name('ajax_pays');
        /*$routing->controller(NULL);
        $routing->validator(NULL);
        $routing->interceptor(NULL);
        $routing->services(NULL);
        $routing->isProtected(false);
        $routing->view(new \ajax\pays($screens));*/
        //$routing->saveRouteList();
        //return $routing;
        throw new \Exception('La route '.$RParam.' et la vue '.$VParam.' ne sont pas bien configurés');
    }
    
}

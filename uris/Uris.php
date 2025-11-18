<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace uris;
/**
 * Description of Uri
 *
 * @author a621267
 */
class Uris {

    // Route and url mapping
    static function getRouteName (\app\App $app) {
        $matches = array();
        $requestUri = $app->InputServers()->getRequestUri();
        $querystring = parse_url($requestUri, PHP_URL_QUERY);
        $routeName = 'notfound';
        $viewName = 'notfound';
        
        $tab = explode('/', $requestUri);
        //Si appel avec parametres url (on recupere la partie pretty url : http://127.0.0.1/edsa-africaleading/service/tests/sd.xhtm?nom=test)
        if(!is_null($querystring)){
            $requestUri = explode('?', $requestUri)[0];
        }
        
        //on supprime le dernier elt du tableau s'il est vide exple: http://127.0.0.1/edsa-africaleading/service/tests/
        if(empty($tab[sizeof($tab)-1])){  
            unset($tab[sizeof($tab)-1]);  
        }
        
        //on transforme le dernier element en .xhtml en http://127.0.0.1/edsa-africaleading/service/tests/ (.xhtml)
        /*if(strpos($tab[sizeof($tab)-1], '.')==false){
            $tab[sizeof($tab)-1] = $tab[sizeof($tab)-1].'.php';
        }*/
        
        unset($tab[0]);
        $tab = array_values($tab);

        //Page d'accueil
        if(sizeof($tab)==0){
            $tab = array();
            $tab[] = 'home';
        }
        
        

        //Page et route principales
        if(sizeof($tab)==1){
            $routeName = 'home';
            $viewName = $tab[0];
            if(strpos($tab[sizeof($tab)-1], '.') != false){
                $routeName = 'home';
                $viewName = substr($tab[sizeof($tab)-1],0,strpos($tab[sizeof($tab)-1], '.'));
            }
            elseif(strpos($tab[sizeof($tab)-1], '?') != false){
                $routeName = 'home';
                $viewName = substr($tab[sizeof($tab)-1],0,strpos($tab[sizeof($tab)-1], '?'));
            }
        }

        //Page quelconque
        if(sizeof($tab)>1){
            $routeName = $tab[0];
            $viewName = $tab[sizeof($tab)-1];
            if(strpos($tab[sizeof($tab)-1], '.') != false){
                $viewName = substr($tab[sizeof($tab)-1],0,strpos($tab[sizeof($tab)-1], '.'));
            }
            elseif(strpos($tab[sizeof($tab)-1], '?') != false){
                $viewName = substr($tab[sizeof($tab)-1],0,strpos($tab[sizeof($tab)-1], '?'));
            }
        }
        
        //var_dump($routeName, $viewName);die;
        
        //var_dump($routeName,$viewName);die;
        
        $route = \routes\Routing::load($app->InputConfigs(), $routeName, $viewName);        
        $missingParams = array();
        
        unset($tab[sizeof($tab)-1]);
        unset($tab[0]);
        
        $tab = array_values($tab);
        $arrayTemp = array_keys($route->getPathParams());

        foreach ($arrayTemp as $key=>$value){
            if(isset($tab[$key]) && is_null($app->InputGets()->get($value))){
                $app->InputGets()->set($value,$tab[$key]);
            }
        }
        foreach ($route->getPathParams() as $key=>$value){
            if(is_null($app->InputGets()->get($key))){
                $app->InputGets()->set($key,$value);
            }
        }
        foreach ($route->getResquestParams() as $key=>$value){
            if(is_null($app->InputGets()->get($key))){
                $app->InputGets()->set($key,$value);
            }
        }
        
        return $route;
    }
}
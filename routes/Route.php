<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace routes;
 /** Description of Routing
 *
 * @author a621267
 */
class Route {
    
    private $headers = '';
    private $squelettes = '';
    private $views = '';
    private $templates = null;
    private $controllers = null;
    private $functions = null;
    private $database = null;
    private $before = null;
    private $after = null;
    private $services = null;
    private $form = null;
    private $forms = null;
    private $protect = true;
    private $routeName = '';
    private $viewName = '';
    private $routesList= '';
    private $pathParams = array();
    private $requestParams= array();
            
    function __construct($configs, $viewParam, $RName, $VName) {
        
        $this->routeName = $RName;
        $this->viewName = $VName;
        
        //Initialisation du header
        if(isset($viewParam['headers']) && !empty(trim($viewParam['headers'])) && isset($configs->get('directories')['headers'])) {
            $this->headers = $configs->get('directories')['headers'].'/'.$viewParam['headers'].'.php';
        }
        //Initialisation du squelette
        if(isset($viewParam['templates']) && isset($configs->get('directories')['templates'])) {
            $this->squelettes = $configs->get('directories')['templates'].'/'.$viewParam['templates'].'.php';
        }
        //Initialisation du frontEnd de la vue
        if(isset($viewParam['views']) && isset($configs->get('directories')['views'])) {
            $this->views = $configs->get('directories')['views'].'/'.$viewParam['views'].'.php';
        }
        //Initialisation du backEnd de la vue
        if(isset($viewParam['screens']) && isset($configs->get('directories')['screens']) && class_exists('\\'.$configs->get('directories')['screens'].'\\'.$viewParam['screens'])) {            
            eval('$this->templates = new \\'.$configs->get('directories')['screens'].'\\'.$viewParam['screens'].'(\''.$this->headers.'\',\''.$this->squelettes.'\',\''.$this->views.'\');');
            if($this->templates instanceof \screens\Ecran){
                $this->templates->pushVar('JsAndCssFiles',\uris\includes::includeFiles($RName, $VName));
            }
        }
        
        //Initialisation des controlleurs
        if(file_exists($configs->get('directories')['controllers'].'/'. $configs->get('configs')['parentClass'].'.php')){
            eval('$this->controllers = new '.$configs->get('directories')['controllers'].'\\'. $configs->get('configs')['parentClass'].'();');
            if(isset($viewParam['controllers']) && isset($configs->get('directories')['controllers']) && !empty($viewParam['controllers'])) {
                eval('$this->controllers = new \\'.$configs->get('directories')['controllers'].'\\'.$viewParam['controllers'].'();');
            }
        }
        
        //Initialisation des fonction utilisateurs
        if(file_exists($configs->get('directories')['functions'].'/'. $configs->get('configs')['parentClass'].'.php')){
            eval('$this->functions = new '.$configs->get('directories')['functions'].'\\'. $configs->get('configs')['parentClass'].'();');
            if(isset($viewParam['functions']) && isset($configs->get('directories')['functions']) && !empty($viewParam['functions'])) {
                eval('$this->functions = new '.$configs->get('directories')['functions'].'\\'.$viewParam['functions'].'();');
            }
        }
        
        //Initialisation des scripts SQL
        if(is_dir($configs->get('database')['DBModule'].'/') && $configs->get('database')['activated'] && file_exists($configs->get('directories')['databases'].'/'. $configs->get('configs')['parentClass'].'.php')) {
            eval('$this->database = new '.$configs->get('directories')['databases'].'\\'. $configs->get('configs')['parentClass'].'();');
            if(class_exists('owaorm\Owadb\Owadb', true) && isset($viewParam['databases']) && isset($configs->get('directories')['databases']) && !empty($viewParam['databases'])){
                eval('$this->database = new '.$configs->get('directories')['databases'].'\\'.$viewParam['databases'].'();');
            }
        }
        
        //Initialisation des services
        if(file_exists($configs->get('directories')['services'].'/'. $configs->get('configs')['parentClass'].'.php')){
            eval('$this->services = new '.$configs->get('directories')['services'].'\\'. $configs->get('configs')['parentClass'].'();');
            if(isset($viewParam['services']) && isset($configs->get('directories')['services']) && !empty($viewParam['services'])) {
                eval('$this->services = new '.$configs->get('directories')['services'].'\\'.$viewParam['services'].'();');
            }
        }
        
        //Page protégée
        if(isset($viewParam['protect'])) {
            $this->protect = $viewParam['protect'];
        }
        
        //Initialisation des formulaires 
        if(isset($viewParam['forms']) && is_array($viewParam['forms']) && isset($configs->get('directories')['forms'])) {
            $this->forms = array('path'=>$configs->get('directories')['forms'],'data'=>$viewParam['forms']);
        }
        
        //Initialisation des intercepteurs
        if(file_exists($configs->get('directories')['interceptors'].'/'. $configs->get('configs')['parentClass'].'.php')){
            eval('$this->before = new '.$configs->get('directories')['interceptors'].'\\'. $configs->get('configs')['parentClass'].'();');
            eval('$this->after = new '.$configs->get('directories')['interceptors'].'\\'. $configs->get('configs')['parentClass'].'();');
            if(isset($viewParam['interceptors']) && is_array($viewParam['interceptors']) && isset($configs->get('directories')['interceptors'])) {            
                if(key_exists('before', $viewParam['interceptors']) && !empty($viewParam['interceptors']['before'])){
                    eval('$this->before = new '.$configs->get('directories')['interceptors'].'\\'.$viewParam['interceptors']['before'].'();');
                }
                if(key_exists('after', $viewParam['interceptors']) && !empty($viewParam['interceptors']['after'])){
                    eval('$this->after = new '.$configs->get('directories')['interceptors'].'\\'.$viewParam['interceptors']['after'].'();');
                }
            }
        }
        //Parametre d'url attendus par la route
        if(isset($viewParam['pathParams']) && !empty($viewParam['pathParams'])) {
            $this->pathParams = $viewParam['pathParams'];
        }
        //Parametre de requete attendus par la route
        if(isset($viewParam['requestParams']) && !empty($viewParam['requestParams'])) {
            $this->requestParams = $viewParam['requestParams'];
        }
    }

    /**
     * Fonction permettant de renvoyer le nom de la route actuelle
     * @param string $name
     * @return $this
     */
    function getRouteName () {
        return $this->routeName;
    }
    /**
     * Fonction permettant de de comparer deux routeName
     * @param string $routeName
     * @return $this
     */
    function isRouteNameEquals ($routeName='') {
        return ($this->routeName==$routeName);
    }
    /**
     * Fonction permettant de comparer deux viewName
     * @param string $viewName
     * @return $this
     */
    function isViewNameEquals ($viewName='') {
        return ($this->viewName==$viewName);
    }
    /**
     * Fonction permettant de renvoyer le nom de la vue actuelle
     * @param string $name
     * @return $this
     */
    function getViewName () {
        return $this->viewName;
    }
    /**
     * Fonction permettant d'initialiser une route
     * @param string $name
     * @return $this
     */
    function isProtected () {
        return $this->protect;
    }
    /**
    * Fonction d'enregistrement de l'intercepteur
    * @param object $interceptor
    */
    function getBeforeInterceptor () {
        return $this->before;
    }
    /**
    * Fonction d'enregistrement de l'intercepteur
    * @param object $interceptor
    */
    function getAfterInterceptor () {
        return $this->after;
    }
    /**
    * Fonction d'enregistrement des services
    * @param object $services
    */
    function getService () {
        return $this->services;
    }
    /**
    * Fonction d'enregistrement des services
    * @param object $services
    */
    function getFunction () {
        return $this->functions;
    }
    /**
    * Fonction d'enregistrement des services
    * @param object $services
    */
    function db_get () {
        return $this->database;
    }
    /**
    * Fonction d'enregistrement des services
    * @param object $services
    */
    function getController () {
        return $this->controllers;
    }
    /**
    * Fonction d'enregistrement des services
    * @param object $services
    */
    function getForms () {
        return $this->forms;
    }
    /**
    * Fonction de recuperation d'un formulaire
    * @param object $formName
    */
    function getForm ($formName) {
        if(is_array($this->forms) && isset($this->forms['path']) && isset($this->forms['data'])) {
            $location = $this->forms['path'];
            $forms = $this->forms['data'];
            foreach ($forms as $key=>$form){
                if($form==$formName){
                    eval('$this->form = new '.$location.'\\'.$formName.'();');
                    return $this->form;
                }
            }
        }
        return $this->form;
    }
    /**
    * Fonction d'enregistrement des services
    * @param object $view
    */
    function getViews () {
        return $this->templates;
    }
    
    function setRouteList($routesList){
        $this->routesList = $routesList;
    }
    function getRouteList(){
        return $this->routesList;
    }
    function getResquestParams(){
        return $this->requestParams;
    }
    function getPathParams(){
        return $this->pathParams;
    }
    /*function setPathParams($value){
        foreach($this->pathParams as $key=>$val){
            if(empty($val)){
                $this->pathParams[$key] = $value;
                break;
            }
        }
    }*/
}

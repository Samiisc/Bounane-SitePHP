<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace screens;

/**
 * Description of Application
 *
 * @author A621267
 */
class Application extends \screens\Ecran {
    
    function __construct($headers, $squellette, $view) {
        parent::__construct($headers, $squellette, $view);
    }
    
    function setFile ($params) {
        $this->name = $params;
    }
    function getFile () {
        return $this->name;
    }
    function setParent ($parent) {
        $this->parent = $parent;
    }
    function getParent () {
        return $this->parent;
    }    
    function getTitle() {
        return $this->title;
    }
    function setTitle($title) {
        $this->title = $title;
    }
    function getHeaders() {
        return $this->headers;
    }
    function setHeaders($headerFile) {
        $this->headers = $headerFile;
    }
    
    function display (\app\App &$app) {
        
        //Chargement du slider de la page, si il existe
        $slider = $this->route->db_get()->get_slider_by_route_and_view($this->route->getRouteName());
        $this->pushVar('Slider', $this->route->getFunction()->map_array_to_object($slider));
                
        //chargement des alertes info
        $infos = $this->route->db_get()->getAlertesInformations($this->route->getRouteName());
        $this->pushVar('AlerteInfos',array());
        foreach ($infos as $key=>$value){
            if($value['inf_date']<=date('Y-m-d')) {
                if($this->route->getFunction()->dateDiff($value['inf_date'],date('Y-m-d'))->days <= $value['inf_duree']){
                    $this->pushVar('AlerteInfos', $infos[$key]);
                    break;
                }
            }
        }
        
        $actived_domaine = $this->route->getRouteName();
        if(!in_array($actived_domaine, array('immobiliers','emplois','etudes','voyages')) && !is_null($app->InputGets()->get('application'))){
            $actived_domaine = $app->InputGets()->get('application');
        }
        $listPays = $this->route->db_get()->get_liste_pays($actived_domaine);
        $this->pushVar('listePays', $this->route->getFunction()->map_array_to_object($listPays));
        
        //Recupéraion des cookies
        if($this->route->getRouteName()=='immobiliers'){ $this->pushVar('listFavoris', $app->InputCookies()->get('bsfav-k-immo')); }
        if($this->route->getRouteName()=='etudes'){ $this->pushVar('listFavoris', $app->InputCookies()->get('bsfav-k-etud')); }
        if($this->route->getRouteName()=='emplois'){ $this->pushVar('listFavoris', $app->InputCookies()->get('bsfav-k-empl')); }
        if($this->route->getRouteName()=='voyage'){ $this->pushVar('listFavoris', $app->InputCookies()->get('bsfav-k-voya')); }
        
        // Traitement des pages (vues)
        if (!empty($this->getFile())) {
            $this->pushVar('includeFile', $this->getFile());
        }
        
        // Traitement des parent (squelette)
        if (!empty($this->getParent())) {
            $this->pushVar('includeFile', $this->getParent());
        }
        
        //Traitement des headers (entetes)
        if (!empty($this->getHeaders())) {
            include_once $this->getHeaders();
        }
    }
    
    
}

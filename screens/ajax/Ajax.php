<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace screens\ajax;

/**
 * Description of Ecran
 *
 * @author a621267
 */
class Ajax {
    // Variables communes a toutes les pages
    // Charger ou faites les calcul et agrégation ici avec affichage
    // Element a initialiser des page
    
    private $name = '';
    private $parent = '';
    private $messages = array('type'=>'', 'message'=>'');
    private $title = '';
    public $attributes = array();
    protected $resultat = array();
    
    function __construct($name) {
        $this->setFile($name);
    }
    
    function setFile ($name, $extension = '.php') {
        $this->name = $name.$extension;
    }
    function setParent ($name, $extension = '.php') {
        $this->parent = $name.$extension;
    }
    function getParent () {
        return $this->parent;
    }    
    function getFile () {
        return $this->name;
    }
    function getMessage() {
        return $this->messages;
    }
    function addMessage ($typee, $message) {
        $this->messages['type'] = $typee;
        $this->messages['message'] = $message;
    }
    function getTitle() {
        return $this->title;
    }

    function setTitle($title) {
        $this->title = $title;
    }
    
    // Fonction d'affichage
    function display (\app\App &$app) {
        header('Content-Type: application/json;charset=utf-8');
        echo json_encode($this->resultat);
    }
    
    // Permet a toute vues fille, d'injecter ses variables à la page mere
    function pushVar($name,$value) {
        $this->attributes[$name] = $value; 
    }
    // Permet au niveau de la vue, de recupérer les variables injectés par les vue filles
    function __get($name) {
        if (!isset($this->attributes[$name])) {
            return null;
        }
        return $this->attributes[$name];
    } 
}

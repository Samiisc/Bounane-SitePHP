<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace screens;

/**
 * Description of Ecran
 *
 * @author A621267
 */
abstract class Ecran {
    
    // Variables communes a toutes les pages
    // Charger ou faites les calcul et agrégation ici avec affichage
    // Element a initialiser des page
    private $name = '';
    private $parent = '';
    private $headers = '';
    private $title = '';
    public $attributes = array();
    public $leftTopLitleWord = 'AFRICALEADING';
    public $leftTopLitleLink = '#';
    protected $SQLGateway ;
    protected $minHeight = '500px';
    protected $alertes = array();
    protected $itemsSlider = array();
    protected $rangsSlider = array();
    protected $listeRegions = array();
    protected $module = '';
    protected \routes\Route $route;
    
    function __construct($headers, $squellette, $view) {
        $this->setHeaders($headers);
        $this->setParent($squellette);
        $this->setFile($view);
    }
    
    abstract function setFile ($params);
    abstract function getFile ();
    abstract function setParent ($parent);
    abstract function getParent ();
    abstract function getTitle();
    abstract function setTitle($title);
    abstract function getHeaders();
    abstract function setHeaders($headerFile);    
    abstract function display (\app\App &$app);
    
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

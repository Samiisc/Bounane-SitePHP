<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace screens;

/**
 * Description of ImmobiliersAnnoncer
 *
 * @author A621267
 */
class ImmobiliersAnnoncer extends \screens\Application {
    
    private $pageTitle = 'immobiliers';

    /**
     * Constructeur
     * un template créé doit correspondre à une page web dans vues
     */
    function __construct($header, $squellette, $view) {
        parent::__construct($header, $squellette, $view);
    }
    
    /**
     * Fonction d'affichage des pages
     * @param mixed $app
     */
    function display (\app\App &$app) {
        parent::setTitle($this->pageTitle);
        $this->route = $app->getRoute();
        $this->pushVar('Application', $this->pageTitle);
        //Parametre d'identification du bien immobilier
        $this->pushVar('typeBien', $app->InputGets()->get('typeBien'));
        //On injecte le nom du fragment de formulaire à charger
        $this->pushVar('formView', 'immobiliers-annoncer-'.$app->InputGets()->get('typeBien'));
        $this->pushVar('Regions', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_liste_regions_by_pays()));
        parent::display($app);
    }
}

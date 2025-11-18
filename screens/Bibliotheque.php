<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace screens;
/**
 * Description of accueil
 *
 * @author a621267
 */
class Bibliotheque extends \screens\Application {
    
    private $pageTitle = '';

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
        $this->pushVar('Application', $this->route->getRouteName());
        //$this->pushVar('top', $this->route->getFunction()->get_temp_datas($app->InputConfigs()->get('directories')['tmp'], $this->route->getRouteName(), 'top_categories'));
        $this->pushVar('viewMsg', $app->getViewMessage());
        parent::display($app);
    }
}

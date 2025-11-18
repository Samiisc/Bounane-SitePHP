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
class Authent extends \screens\Application  {
    // variables spécifiques à cette pages
    // cacules, agregation et initialisation des attributs propres a la pages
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
        $this->pushVar('Application', $this->pageTitle);
        //var_dump($app->InputGets()->get('application'));die;
        if(!is_null($app->InputGets()->get('application'))){
            $this->pushVar('Application', $app->InputGets()->get('application'));
        }
        $this->pushVar('viewMsg', $app->getViewMessage());
        parent::display($app);
    }
}

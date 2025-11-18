<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace screens;

/**
 * Description of _404
 *
 * @author a621267
 */
class _404 extends \screens\Application {
    /**
     * Constructeur
     * un template créé doit correspondre à une page web dans vues
     */
    function __construct($headers, $squellette, $view) {
        parent::__construct($headers, $squellette, $view);
    }
    
    /**
     * Fonction d'affichage des pages
     * @param mixed $app
     */
    function display (\app\App &$app) {
        parent::setTitle('Page introuvable');
        $this->route = $app->getRoute();
        $this->pushVar('viewMsg', $app->getViewMessage());
        parent::display($app);
    }
}

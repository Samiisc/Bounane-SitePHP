<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace screens\ajax;

/**
 * Description of ajaxVilles
 *
 * @author A621267
 */
class Quartiers extends \screens\ajax\Ajax{
    //put your code here
    
    function display (\app\App &$app) {
        $this->resultat = $app->getRoute()->db_get()->get_quartiers_by_ville($app->InputPosts()->get('ville'));
        parent::display($app);
    }
}

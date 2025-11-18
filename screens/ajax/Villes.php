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
class Villes extends \screens\ajax\Ajax{
    //put your code here
    
    function display (\app\App &$app) {
        $route = $app->getRoute();
        $this->resultat = $route->db_get()->get_liste_villes_by_region($app->InputPosts()->get('region'));
        parent::display($app);
    }
}

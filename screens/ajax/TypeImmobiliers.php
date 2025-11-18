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
class TypeImmobiliers extends \screens\ajax\Ajax{
    //put your code here
    
    function display (\app\App &$app) {
        if(!is_null($this->__get('datas'))){
            $this->resultat = $this->__get('datas');
        }
        parent::display($app);
    }
}

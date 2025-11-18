<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace functions;

/**
 * Description of Functions
 *
 * @author A621267
 */
abstract class Functions {
    
    function __construct() {
    }
    
    abstract function dateSimple ();
    abstract function dateComplet ();
    abstract function generateTocken ();
    abstract function getMember(\http\Session $membre);
}

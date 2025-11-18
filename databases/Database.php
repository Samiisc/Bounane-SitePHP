<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace databases;

/**
 * Description of Functions
 *
 * @author Mathias
 */
abstract class Database {
    //DB Access
    protected \owaorm\Owadb\Owadb $db ;
    
    //Constructeur
    function __construct() {
        $this->db = new \owaorm\Owadb\Owadb();
    }
    
    abstract function get_factory_headers ();
    abstract function get_factory_contacts ();
    abstract function getUserBySession ($sessionId);
}

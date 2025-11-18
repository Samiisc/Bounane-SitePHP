<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace http;

/**
 * Description of Files
 *
 * @author a621267
 */
class Files  extends \http\Http {
    
    private $nom ;
    private $type ;
    private $size ;
    private $tmp_name ;
    private $error ;
    
    /**
     * Constructeur de la class
     */
    function __construct($key) {
        parent::__construct();
        $this->nom = $_FILES[$key]['name'];
        $this->type = $_FILES[$key]['type'];
        $this->size = $_FILES[$key]['size'];
        $this->tmp_name = $_FILES[$key]['tmp_name'];
        $this->error = $_FILES[$key]['error'];
    }
    
    function getName () {
        return $this->nom;
    }
    function getType () {
        return $this->type;
    }
    function getSize () {
        return $this->size;
    }
    function getTmpName () {
        return $this->tmp_name;
    }
    function getError () {
        return $this->error;
    }
}

<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace http;

/**
 * Classe de gestion des objet http
 *
 * @author Adédé Tama KEITA
 */
class Http {
    
    // Contenu Http
    protected $content;
    
    /**
     * Constructeur de la classe
     */
    function __construct() {
        $this->content = array();
    }
    
    /**
     * fonction de recupération de la valeur d'un parametre
     * @param type $key
     * @return mixed $content
     */
    function get ($key) {
        return isset($this->content[$key]) ? $this->content[$key] : null;
    }
    
    /**
     * Fonction de sauvegarde de la valeur d'un parametre
     * @param string $key
     * @param string $value
     */
    function set ($key, $value) {
        if (array_key_exists($key, $this->content)) {
            // warning, initial value of key replaced by new value
        } 
        $this->content[$key] = $value;
    }
    
}

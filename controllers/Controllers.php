<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace controllers;

/**
 * Description of Controllers
 *
 * @author A621267
 */
abstract class Controllers {
    
    function __construct() {
    }
    
    abstract function control (\app\App &$app);
    
    static function name(){
        return self::class;
    }
}

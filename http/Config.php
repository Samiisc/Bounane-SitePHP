<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace http;
use constantes\Constantes;
/**
 * Description of Config
 *
 * @author a621267
 */
class Config extends \http\Http {
    function __construct(\logs\Logs &$log) {
        parent::__construct();
        $log->setPage(__FILE__);
        $log->addMessage('Loading init files');
        if(file_exists(Constantes::INIT_FILE) || is_file(Constantes::INIT_FILE)) {
            $this->content = parse_ini_file(Constantes::INIT_FILE, true);
            if($this->content['configs']['confs'] != Constantes::INIT_FILE){
                $this->content = parse_ini_file($this->content['configus']['confs'],true);
            }
        }
        else{
            $log->addMessage('Error loading init file');
        }
    }
}

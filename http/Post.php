<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace http;
use Exception;

/**
 * Description of Post
 *
 * @author a621267
 */
class Post extends \http\Http {
    
    function __construct() {
        parent::__construct();
    }
    
    function setUploadFile ($key, $files) {
        $this->content['uploads'][$key] = $files;
    }
    function getUploadFile ($key) {
        if (isset($this->content['uploads'])) {
            if (!array_key_exists($key, $this->content['uploads'])) {
                return $this->content['uploads'][$key];
            } else {
                throw new Exception('this array key not exist');
            }
        }
        else {
            throw new Exception('no file was uploaded');
        }
    }
}

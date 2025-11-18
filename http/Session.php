<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace http;
use slugs\struct\sessions\mySession;
/**
 * Description of Session
 *
 * @author a621267
 */
class Session extends \http\Http {
    
    function __construct() {
        parent::__construct();
        //$this->set('sessions', null);
    }
    
    /*function open ($module) {
        $session = mySession::get($module);
        $session[$module]['open']=date('Y-m-d H:i:s');
        $session[$module]['id']= session_id();
        $session[$module]['module']=$module;
        $session[$module]['history']=array();
        if(mySession::set($module, $session)){
            $this->set('sessions', mySession::get($module));
            return true;
        }
        return false;
    }
    function close ($sessionId) {
        $session = $this->get('sessions');
        $session['close']=date('Y-m-d H:i:s');
        if(mySession::set($session)){
            unset($_SESSION[$sessionId]);
            $this->set('sessions', null);
            return true;
        }
        return false;
    }*/
}

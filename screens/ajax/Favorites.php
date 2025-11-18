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
class Favorites extends \screens\ajax\Ajax{
    //put your code here
    
    function display (\app\App &$app) {
        
        if(!is_null($app->InputPosts()->get('cookieName')) && !is_null($app->InputPosts()->get('cookieOperation'))) {
            
            $initVal = $app->InputCookies()->get($app->InputPosts()->get('cookieName'));
            
            $arrValues = array();
            if(!is_null($initVal) && !empty($initVal)){
                $arrValues = explode('-', $initVal);
                if(!strpos($initVal, '-')){
                    $arrValues[]=$initVal;
                }
            }
            //Add new or update
            if($app->InputPosts()->get('cookieOperation')=='add' && !is_null($app->InputPosts()->get('cookieValue')) && !in_array($app->InputPosts()->get('cookieValue'), $arrValues)) {
                array_push($arrValues, $app->InputPosts()->get('cookieValue'));
                $app->InputCookies()->set($app->InputPosts()->get('cookieName'), implode('-', $arrValues));
            }
            
            //Remove existing
            if($app->InputPosts()->get('cookieOperation')=='del' && !is_null($app->InputPosts()->get('cookieValue')) && in_array($app->InputPosts()->get('cookieValue'), $arrValues)) {
                if(sizeof($arrValues)==1 && $arrValues[0]==$app->InputPosts()->get('cookieValue')){
                    setcookie($app->InputPosts()->get('cookieName'), null, time() - 3600, '/');
                }
                else{
                    $newTab = array();
                    foreach ($arrValues as $k=>$v){
                        if($v != $app->InputPosts()->get('cookieValue')){
                            array_push($newTab, $v);
                        }
                    }
                    $app->InputCookies()->set($app->InputPosts()->get('cookieName'), implode('-', $newTab));
                }
            }
            
            if(!is_null($app->InputCookies()->get($app->InputPosts()->get('cookieName')))){
                $this->resultat['k-name'] = $app->InputPosts()->get('cookieName');
                $this->resultat['k-values'] = $app->InputCookies()->get($app->InputPosts()->get('cookieName'));
            }
        }
        parent::display($app);
    }
}

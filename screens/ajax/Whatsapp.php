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
class Whatsapp extends \screens\ajax\Ajax{
    //put your code here
    
    function display (\app\App &$app) {
        
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        
        if(
            !is_null($app->InputPosts()->get('id')) && 
            !empty($app->InputPosts()->get('id')) && 
            !is_null($app->InputPosts()->get('route')) && 
            !empty($app->InputPosts()->get('route'))
        ){
            
            $whatsapp = new \forms\Whatsapp();
            $whatsapp->setWha_session_id(session_id());
            $domaine = $app->getRoute()->db_get()->get_domaines_by_route($app->InputPosts()->get('route'));
            if(sizeof($domaine)>0 && isset($domaine[0]['dom_ident'])){
                $whatsapp->setWha_domaine($domaine[0]['dom_ident']);
            }
            //Y a t-il deja un historique
            $whatsappMsg = $app->getRoute()->db_get()->get_whatsapp_messages_by_session_id($whatsapp);
            $lastMsg = array();
            if(sizeof($whatsappMsg)>0){
                $last = $whatsappMsg[sizeof($whatsappMsg)-1];
                if($last['wha_objet_id']==$app->InputPosts()->get('id') && $last['wha_from']=='SRV' && $last['wha_lu']==0 && $last['wha_question']!=0){
                    $lastMsg = $last;
                }
            }
            if(sizeof($lastMsg)){
                $this->resultat['message'] = $lastMsg['wha_message'];
                $whatsapp->setWha_ident($lastMsg['wha_ident']);
                $whatsapp->setWha_from($lastMsg['wha_from']);
                $whatsapp->setWha_objet_id($lastMsg['wha_objet_id']);
                $whatsapp->setWha_date($lastMsg['wha_date']);
                $whatsapp->setWha_message($lastMsg['wha_message']);
                $whatsapp->setWha_question($lastMsg['wha_question']);
                $whatsapp->setWha_lu(1);
                $app->getRoute()->db_get()->update_whatsapp_messages($whatsapp);
            }            
        }
        parent::display($app);
    }
}

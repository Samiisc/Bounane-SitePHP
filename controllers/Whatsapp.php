<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace controllers;

/**
 * Description of Favoris
 *
 * @author A621267
 */
class Whatsapp extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        $favoris = array();
        $whatsapp = new \forms\Whatsapp();
        $whatsapp->setWha_session_id(session_id());
        $domaine = $app->getRoute()->db_get()->get_domaines_by_route($app->getRoute()->getRouteName());
        if(sizeof($domaine)>0 && isset($domaine[0]['dom_ident'])){
            $whatsapp->setWha_domaine($domaine[0]['dom_ident']);
        }
        //Y a t-il deja un historique
        $whatsappMess = $app->getRoute()->db_get()->get_whatsapp_messages_by_session_id($whatsapp);
        $whatsappMsg = $app->getRoute()->getFunction()->map_array_to_object($whatsappMess);
        $cancel = false;
                
        switch ($app->getRoute()->getRouteName()){
            case "immobiliers":
                
                if(!is_null($this->inputGet->get('id'))){
                    $rs = $app->getRoute()->db_get()->get_annonce_by_ids(array($this->inputGet->get('id')));
                    $favoris = $app->getRoute()->getFunction()->map_array_to_object($rs);
                
                    if(sizeof($favoris)>0) {
                        if(is_null($this->inputPost->get('msg')) || empty($this->inputPost->get('msg'))){
                            $whatsapp->setWha_from('SRV');
                            $whatsapp->setWha_message('Nous n\'avons riens recus, votre message est vide');
                        }
                        else {
                            if(
                                    sizeof($whatsappMsg)>0 
                                    && $whatsappMsg[sizeof($whatsappMsg)-1]->wha_from=='CLI' 
                                    && $whatsappMsg[sizeof($whatsappMsg)-1]->wha_session_id==$whatsapp->getWha_session_id() 
                                    && $whatsappMsg[sizeof($whatsappMsg)-1]->wha_objet_id==$this->inputGet->get('id')
                                    && $whatsappMsg[sizeof($whatsappMsg)-1]->wha_message==$this->inputPost->get('msg')
                            ){
                                $cancel = true;
                            }
                            if(!$cancel) {
                                $whatsapp->setWha_objet_id($this->inputGet->get('id'));
                                $params=array(
                                'token' => 'puq2cb9ls19d3s1o',
                                'to' => '+221771023439',
                                'body' => $this->inputPost->get('msg'));
                                $curl = curl_init();
                                curl_setopt_array($curl, array(
                                  CURLOPT_URL => "https://api.ultramsg.com/instance58045/messages/chat",
                                  CURLOPT_RETURNTRANSFER => true,
                                  CURLOPT_ENCODING => "",
                                  CURLOPT_MAXREDIRS => 10,
                                  CURLOPT_TIMEOUT => 30,
                                  CURLOPT_SSL_VERIFYHOST => 0,
                                  CURLOPT_SSL_VERIFYPEER => 0,
                                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                  CURLOPT_CUSTOMREQUEST => "POST",
                                  CURLOPT_POSTFIELDS => http_build_query($params),
                                  CURLOPT_HTTPHEADER => array(
                                    "content-type: application/x-www-form-urlencoded"
                                  ),
                                ));

                                $response = curl_exec($curl);
                                $err = curl_error($curl);

                                curl_close($curl);

                                if ($err) {
                                    $whatsapp->setWha_from('SRV');
                                    $whatsapp->setWha_message('Une erreur est survenue, veuillez nous renvoyer le message plutard');
                                } else {
                                    $whatsapp->setWha_from('CLI');
                                    $whatsapp->setWha_message($this->inputPost->get('msg'));
                                    if(sizeof($whatsappMsg)>0 && $whatsappMsg[sizeof($whatsappMsg)-1]->wha_from=='SRV'){
                                        $whatsapp->setWha_question($whatsappMsg[sizeof($whatsappMsg)-1]->wha_ident);
                                    }
                                }
                            }
                        }
                    }
                    else {
                        $whatsapp->setWha_from('SRV');
                        $whatsapp->setWha_message('la discution doit porter sur une annonce, veuillez sélectionner l\'annonce');
                    }
                }
                else {
                    $whatsapp->setWha_from('SRV');
                    $whatsapp->setWha_message('la discution doit porter sur une annonce, veuillez sélectionner l\'annonce');
                }
                $whatsapp->setWha_date(date('Y-m-d H:i:s'));
                
                if(!$cancel) {
                    $inserted = $app->getRoute()->db_get()->record_whatsapp_messages($whatsapp);
                    if($inserted>0){
                        $Msg = $app->getRoute()->db_get()->get_whatsapp_messages_by_session_id($whatsapp);
                        $whatsappMsg = $app->getRoute()->getFunction()->map_array_to_object($Msg);
                    }
                }
                break;
            case "emplois":
                break;
            case "etudes":
                break;
            case "voyages":
                break;
            default :
                break;
        }
        //var_dump(substr($whatsappMsg[0], 0, 4));die;
        $app->getRoute()->getViews()->pushVar('Resultats', $favoris);
        $app->getRoute()->getViews()->pushVar('Messages', $whatsappMsg);
    }
}

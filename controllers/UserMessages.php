<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace controllers;

/**
 * Description of MessageUser
 *
 * @author A621267
 */
class UserMessages extends \controllers\Application{
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        $domaine = $app->getRoute()->db_get()->get_domaines_by_route($app->getRoute()->getRouteName());
        $obj = (int)$this->inputGet->get('id');
        $cancel = false;
        $whatsappMsg =array();
        $rs = $app->getRoute()->db_get()->get_annonce_by_ids(array($obj));
        $Annonce = $app->getRoute()->getFunction()->map_array_to_object($rs);

        //Appel GET
        if($app->getRoute()->isViewNameEquals('envoyer-message-whatsapp')) {
            if(is_null($this->validatedForm)){
                $this->validatedForm = new \forms\UserMessages();
            }
            $this->validatedForm->setTable('contact_whatsapp');
            $this->validatedForm->setWha_session_id(session_id());
            if(sizeof($domaine)>0 && isset($domaine[0]['dom_ident'])){
                $this->validatedForm->setWha_domaine($domaine[0]['dom_ident']);
            }
        }
        
        //Message whatsapp
        if(!is_null($this->validatedForm) && $this->validatedForm instanceof \forms\UserMessages && $this->validatedForm->getFormId()==1 && sizeof($Annonce)>0){
            
            $whatsappMess = $app->getRoute()->db_get()->get_whatsapp_messages_by_session_id($this->validatedForm);
            $whatsappMsg = $app->getRoute()->getFunction()->map_array_to_object($whatsappMess);
            
            if(is_null($this->inputPost->get('msg')) || empty($this->inputPost->get('msg'))){
                $this->validatedForm->setWha_from('SRV');
                $this->validatedForm->setWha_message('Nous n\'avons riens recus, votre message est vide');
            }
            else {
                if(
                    sizeof($whatsappMsg)>0 
                    && $whatsappMsg[sizeof($whatsappMsg)-1]->wha_from=='CLI' 
                    && $whatsappMsg[sizeof($whatsappMsg)-1]->wha_session_id==$this->validatedForm->getWha_session_id() 
                    && $whatsappMsg[sizeof($whatsappMsg)-1]->wha_objet_id==$obj
                    && $whatsappMsg[sizeof($whatsappMsg)-1]->wha_message==$this->inputPost->get('msg')
                ){
                    $cancel = true;
                }
                if(!$cancel) {
                    $this->validatedForm->setWha_objet_id($obj);
                    $erreur = $app->getRoute()->getFunction()->send_whasapp_messages($app);
                    if ($erreur) {
                        $this->validatedForm->setWha_from('SRV');
                        $this->validatedForm->setWha_message('Une erreur est survenue, veuillez nous renvoyer le message plutard');
                    } else {
                        $this->validatedForm->setWha_from('CLI');
                        $this->validatedForm->setWha_message($this->inputPost->get('msg'));
                        if(sizeof($whatsappMsg)>0 && $whatsappMsg[sizeof($whatsappMsg)-1]->wha_from=='SRV'){
                            $this->validatedForm->setWha_question($whatsappMsg[sizeof($whatsappMsg)-1]->wha_ident);
                        }
                        if(!is_null($app->InputSessions()->get('ident'))){
                            $this->validatedForm->setMembre($app->InputSessions()->get('ident'));
                        }
                    }
                }
                else {
                    $this->validatedForm->setWha_from('SRV');
                    $this->validatedForm->setWha_message('la discution doit porter sur une annonce valide, veuillez sélectionner une autre annonce');
		}
            }
                        
            
        }
        //Message annonceur
        if(!is_null($this->validatedForm) && $this->validatedForm instanceof \forms\UserMessages && $this->validatedForm->getFormId()==2 && sizeof($Annonce)>0){
            if(sizeof($this->validatedForm->getValidator()->getErrors())==0){
                $this->validatedForm->setTable('contact_annonceurs');
                if(sizeof($domaine)>0 && isset($domaine[0]['dom_ident'])){
                    $this->validatedForm->setWha_domaine($domaine[0]['dom_ident']);
                }
                if(!is_null($app->InputSessions()->get('ident'))){
                    $this->validatedForm->setMembre($app->InputSessions()->get('ident'));
                }
                $inserted = $app->getRoute()->db_get()->record_contact_annonceur($this->validatedForm);
                if($inserted>0){
                    $cpt=1;
                    $msg = '<p>Le client ayant :<br/>';
                    if(!empty($this->validatedForm->getMeu_telephoneExp())){
                        $msg .= 'Le numéro '.$this->validatedForm->getMeu_telephoneExp().' <br/>';
                    }
                    if(!empty($this->validatedForm->getEmail())){
                        $msg .= 'L\'adresse email '.$this->validatedForm->getEmail().' <br/>';
                    }
                    $msg .= 'Souhaite :<br/>';
                    if($this->validatedForm->getMeu_infoPhoto()>0){
                        $msg .= $cpt.' - plus de photos concernant votre annonce <br/>';
                        $cpt++;
                    }
                    if($this->validatedForm->getMeu_infoTexte()>0){
                        $msg .= $cpt.' - plus de détails concernant votre annonce <br/>';
                        $cpt++;
                    }
                    if(!empty($this->validatedForm->getMeu_dateRV()) && !empty($this->validatedForm->getMeu_heureRV())){
                        $msg .= $cpt.' - réaliser une visite le ' . $this->validatedForm->getMeu_dateRV(). ' à ' . $this->validatedForm->getMeu_heureRV().'<br/>';
                    }
                    $msg .= '<p>Voici le lien vers l\'annonce : <a href="'. $app->getLink($app->getRoute()->getRouteName(),'details-annonce',array('RParam'=>array($obj))).'">'. $app->getLink($app->getRoute()->getRouteName(),'details-annonce',array('RParam'=>array($obj))).'</a></p>';
                    $app->InputPosts()->set('msg',$msg);
                    
                    //Envois du message à l'administrateur pour activation de l'annonce
                    $confs = $app->InputConfigs()->get('mail');
                    $emailParams['epa_login'] = $confs['EpaLogin'];
                    $emailParams['epa_password'] = $confs['EpaPassword'];
                    $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                    $emailParams['epa_nom_envoi'] = 'Boubane Services';
                    $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                    $emailTemplates['ete_html']= $confs['EpaHtml'];
                    $emailTemplates['ete_objet']= 'Un utilisateur a besoin de vous';
                    $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> un utilisteur à besoin de votre attention concernant une annonce.<p>' . $msg;
                    $confs['DestEmail'] = $confs['EpaDestImmo'];
                    $confs['DestName'] = 'Boubane services';
                    $objMail = '';
                    $msgMail = '';
                    if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                        $SMail = new \forms\Stat_mails();
                        $SMail->setOperation('Immobilier : Besoin d\'informations');
                        $SMail->setEmailExp($this->validatedForm->getEmail());
                        $SMail->setEmailDest($confs['DestEmail']);
                        $SMail->setEmailObjet($objMail);
                        $SMail->setEmailContenu($msgMail);
                        $SMail->setEmailCopie('');
                        $rslt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                        $app->addLogs('Message envoyé à l\'administrateur pour la demande d\'information d\'annonce', \constantes\Constantes::LOG_INFO, __FILE__);
                        $app->setAppMessage('success', 'Le message à été envoyé à l\'annonceur');    
                    } else {
                        $app->addLogs('Erreur d\'envoi du message à l\'administrateur pour la demande d\'information', \constantes\Constantes::LOG_ERROR, __FILE__);
                        $app->setAppMessage('danger', 'Erreur survenue lors de l\'envoi du message à l\'annonceur');
                    }
                    
                    /*$confs = $app->InputConfigs()->get('mail');
                    $confs['DestEmail'] = $confs['EpaDest'];
                    $emailParams = $app->getRoute()->db_get()->get_mail_params('all',$app->InputConfigs()->get('mail')['msgToAdminTpl']);
                    $emailTemplates = $app->getRoute()->db_get()->get_mail_templates('all',$app->InputConfigs()->get('mail')['msgToAdminTpl']);
                    $datas = (array)$app->getRoute()->getViews()->FContacts;
                    $datas['var_image_logo'] = '/'.$app->InputConfigs()->get('directories')['public'].'images/logo.jpg';
                    $datas['nom_user'] = 'Administrateur';
                    $datas['var_message'] = $msg;
                    $datas['var_app'] = $app->getRoute()->getRouteName();
                    $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                    $datas['domaine_name'] = $app->InputConfigs()->get('factory_headers')['Base'];
                    $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['msgToAdminTpl']);
                    $st = $app->getRoute()->getFunction()->sendEmail($confs, $emailParams, $emailTemplates);
                    $app->setViewMessage('error', 'L\'envoi du mail à échoé');
                    if(!$st){
                        $app->setViewMessage('success', 'Le mail à été envoyé avec succès');
                    }*/
                }
            }
        }
        //Message ami
        if(!is_null($this->validatedForm) && $this->validatedForm instanceof \forms\UserMessages && $this->validatedForm->getFormId()==3 && sizeof($Annonce)>0){
            if(sizeof($this->validatedForm->getValidator()->getErrors())==0){
                $this->validatedForm->setTable('contact_amis');
                if(sizeof($domaine)>0 && isset($domaine[0]['dom_ident'])){
                    $this->validatedForm->setWha_domaine($domaine[0]['dom_ident']);
                }
                if(!is_null($app->InputSessions()->get('ident'))){
                    $this->validatedForm->setMembre($app->InputSessions()->get('ident'));
                }
                $inserted = $app->getRoute()->db_get()->record_contact_ami($this->validatedForm);
                if($inserted>0){
                    
                    //Envoi du mail d'annonce à un ami
                    $emailParams = $app->getRoute()->db_get()->get_mail_params($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['envoiAnnonceAmi']);
                    $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['envoiAnnonceAmi']);
                    if(sizeof($emailParams)>0 && sizeof($emailTemplates)>0){
                        $confs = $app->InputConfigs()->get('mail');
                        $annonce = $app->getRoute()->db_get()->get_annonce_by_id($this->inputGet->get('id'));
                        $contacts = (array)$app->getRoute()->getViews()->FContacts;
                        $datas = $datas = array_merge($annonce, $contacts);
                        $confs['DestEmail'] = $this->validatedForm->getMea_emailDest();
                        $datas['expediteur_nom'] = $this->validatedForm->getMea_prenomExp();
                        $datas['expediteur_prenom'] = $this->validatedForm->getMea_nomExp();
                        $datas['expediteur_email'] = $this->validatedForm->getEmail();
                        $datas['nom_user'] = $confs['DestName'] = $this->validatedForm->getMea_prenomExp().' '.$this->validatedForm->getMea_nomExp();
                        $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                        $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                        $datas['domaine_name'] = $app->InputConfigs()->get('factory_headers')['Base'];
                        $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                        
                        $ann = (object)$annonce;
                        if(isset($datas['ann_ident'])){
                            $datas['var_immo_lien_Ann'] = $app->getLink('immobiliers','details-annonce',array('RParam'=>array($ann->ann_ident)));
                        }
                        if(isset($datas['ann_region'])){
                            $datas['var_immo_lien_reg'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('regionId'=>$ann->ann_region)));
                        }
                        if(isset($datas['ann_ville'])){
                            $datas['var_immo_lien_vil'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('villeId'=>$ann->ann_ville)));
                        }
                        if(isset($datas['ann_quartier'])){
                            $datas['var_immo_lien_qua'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('quartierId'=>$ann->ann_quartier)));
                        }
                        $datas['var_immo_image'] = '/'.$app->InputConfigs()->get('directories')['uploads'].'/MEM'.$ann->ann_member.'/'.$ann->ann_image;
                        $datas['var_image_logo'] = '/'.$app->InputConfigs()->get('directories')['public'].'images/logo.jpg';
                        $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['envoiAnnonceAmi']);
                        $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                        $objMail = '';
                        $msgMail = '';
                        if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                            $SMail = new \forms\Stat_mails();
                            $SMail->setOperation('Immobiliers : Envoi d\'annonce à un ami');
                            $SMail->setEmailExp($datas['expediteur_email']);
                            $SMail->setEmailDest($confs['DestEmail']);
                            $SMail->setEmailObjet($objMail);
                            $SMail->setEmailContenu($msgMail);
                            $SMail->setEmailCopie('');
                            $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                            $app->getRoute()->getViews()->pushVar($this->formName, new \forms\UserMessages());
                            $app->addLogs('Envoi d\'une annonce à un ami', \constantes\Constantes::LOG_INFO, __FILE__);
                            $app->setAppMessage('success', 'L\'annonce à bien été envoyé à votre ami');
                        }
                        else {
                            $app->addLogs('Echec de l\'envoi du messag à votre ami', \constantes\Constantes::LOG_ERROR, __FILE__);
                            $app->setAppMessage('danger', 'Echec, l\'annonce n\'a pas été envoyée à votre ami');
                        }
                    }

                    /*$emailParams = $app->getRoute()->db_get()->get_mail_params($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['envoiAnnonceAmi']);
                    $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['envoiAnnonceAmi']);
                    if(sizeof($emailParams)>0 && sizeof($emailTemplates)>0){
                        $confs = $app->InputConfigs()->get('mail');
                        $annonce = $app->getRoute()->db_get()->get_annonce_by_id($this->inputGet->get('id'));
                        $contacts = (array)$app->getRoute()->getViews()->FContacts;
                        $datas = array_merge($annonce, $contacts);
                        $confs['DestEmail'] = $this->validatedForm->getMea_emailDest();
                        $datas['expediteur_nom'] = $this->validatedForm->getMea_prenomExp();
                        $datas['expediteur_prenom'] = $this->validatedForm->getMea_nomExp();
                        $datas['expediteur_email'] = $this->validatedForm->getEmail();
                        $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                        $datas['var_app'] = $app->getRoute()->getRouteName();
                        $datas['domaine_name'] = $app->InputConfigs()->get('factory_headers')['Base'];
                        $ann = (object)$annonce;
                        if(isset($datas['ann_ident'])){
                            $datas['var_immo_lien_Ann'] = $app->getLink('immobiliers','details-annonce',array('RParam'=>array($ann->ann_ident)));
                        }
                        if(isset($datas['ann_region'])){
                            $datas['var_immo_lien_reg'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('regionId'=>$ann->ann_region)));
                        }
                        if(isset($datas['ann_ville'])){
                            $datas['var_immo_lien_vil'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('villeId'=>$ann->ann_ville)));
                        }
                        if(isset($datas['ann_quartier'])){
                            $datas['var_immo_lien_qua'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('quartierId'=>$ann->ann_quartier)));
                        }
                        $datas['var_immo_image'] = '/'.$app->InputConfigs()->get('directories')['uploads'].'/MEM'.$ann->ann_member.'/'.$ann->ann_image;
                        $datas['var_image_logo'] = '/'.$app->InputConfigs()->get('directories')['public'].'images/logo.jpg';
                        $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['envoiAnnonceAmi']);
                        $st = $app->getRoute()->getFunction()->sendEmail($confs, $emailParams, $emailTemplates);
                        $app->setViewMessage('success', 'Le mail à été envoyé avec succès');
                        if(!$st){
                            $app->setViewMessage('error', 'L\'envoi du mail à échoué');
                        }
                    }*/
                    
                }
            }
        }
        
        if(!is_null($this->validatedForm) && $this->validatedForm->getFormId()==1 && !is_null($this->inputPost->get('msg')) && !empty(trim($this->inputPost->get('msg')))){
            if(sizeof($Annonce)==0){
                $this->validatedForm->setWha_from('SRV');
		$this->validatedForm->setWha_message('la discution doit porter sur une annonce valide, veuillez sélectionner une autre annonce');
            }
            $this->validatedForm->setWha_date(date('Y-m-d H:i:s'));
            if(!$cancel) {
                $inserted = $app->getRoute()->db_get()->record_whatsapp_messages($this->validatedForm);
            }
        }
        
        //Annonce inconnue
        if(sizeof($Annonce)==0){
            $Annonce = $app->getRoute()->getFunction()->get_unknown_announce($obj);
            $msg = 'L\'annonce que vous essayez d\'afficher est introuvable dans le système, l\'envoi de messages n\'est pas activé.';
            $app->setViewMessage('warning', $msg);
        }
        
        if($app->getRoute()->isViewNameEquals('envoyer-message-whatsapp')) {
            $this->validatedForm->setWha_objet_id($obj);
            $Msg = $app->getRoute()->db_get()->get_whatsapp_messages_by_session_id($this->validatedForm);
            $whatsappMsg = $app->getRoute()->getFunction()->map_array_to_object($Msg);
            $app->getRoute()->getViews()->pushVar('Messages', $whatsappMsg);
        }
        
        $app->getRoute()->getViews()->pushVar('Annonce', $Annonce);        
    }
}

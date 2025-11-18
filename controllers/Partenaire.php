<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace controllers;

/**
 * Description of inscriptionController
 *
 * @author a621267
 */
class Partenaire extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        if(!is_null($this->validatedForm) && $this->validatedForm instanceof \forms\PartenaireContactForm) {
            if(sizeof($this->validatedForm->getValidator()->getErrors())==0){
                $this->validatedForm->setMessage(addslashes($this->validatedForm->getMessage()));
                $modified = $app->getRoute()->db_get()->insert_partenaire($this->validatedForm);
                if($modified>0){
                    //Envois du message à l'administrateur pour activation de l'annonce
                    $domain = $app->getRoute()->db_get()->get_domaines_by_id($this->validatedForm->getSecteur());
                    $confs = $app->InputConfigs()->get('mail');
                    $emailParams['epa_login'] = $confs['EpaLogin'];
                    $emailParams['epa_password'] = $confs['EpaPassword'];
                    $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                    $emailParams['epa_nom_envoi'] = 'Boubane Services';
                    $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                    $emailTemplates['ete_html']= $confs['EpaHtml'];
                    $emailTemplates['ete_objet']= 'Demande de partenariat';
                    $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> l\'utilisteur <b>'.addslashes($this->validatedForm->getNom()). (strlen($this->validatedForm->getSociete())>0 ? ' ('.addslashes($this->validatedForm->getSociete()).')' : '').'</b> connecté au site vient de vous envoyer une proposition de partenariat. </p><p> connectez-vous à la plateforme pour voir les informations de contact via le lien suivant <a href="'.$app->getLink('admin','partenaires',array('PParam'=>array($domain[0]['dom_route'],$modified))).'">Demandes de partenariat</a>.</p> <p>Cordialement<br/>Boubane Services</p>';
                    $confs['DestEmail'] = $confs['EpaDest'];
                    $confs['DestName'] = 'Boubane services';
                    $objMail = '';
                    $msgMail = '';
                    if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                        $SMail = new \forms\Stat_mails();
                        $SMail->setOperation('Partenaires : Demande de partenariat');
                        $SMail->setEmailExp($this->validatedForm->getEmail());
                        $SMail->setEmailDest($confs['DestEmail']);
                        $SMail->setEmailObjet($objMail);
                        $SMail->setEmailContenu($msgMail);
                        $SMail->setEmailCopie('');
                        $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                        $app->addLogs('Message envoyé à l\'administrateur pour la demande de partenariat', \constantes\Constantes::LOG_INFO, __FILE__);
                        $app->setAppMessage('success', 'Vos données ont été bien envoyées');
                        $app->getRoute()->getViews()->pushVar('PartenaireContactForm', new \forms\PartenaireContactForm());
                    } else {
                        $app->addLogs('Erreur d\'envoi du message à l\'administrateur pour la demande de partenariat', \constantes\Constantes::LOG_ERROR, __FILE__);
                    }
                }
            }
        }
        if($app->getRoute()->isViewNameEquals('partenaires')){
            $record = $this->inputGet->get('record');
            $item = array();
            if((int)$record>0 && $this->inputGet->get('application')==$this->domaine[0]['dom_route']){
                $form = new \forms\PartenaireContactForm();
                $form->setIdent($record);
                $form->setSecteur($this->domaine[0]['dom_ident']);
                $item = $app->getRoute()->db_get()->get_contact_partenaires_by_domaine($form);
                if(sizeof($item)>0){
                    $item = $item[0];
                    $item['cpa_secteur']= ucfirst($this->domaine[0]['dom_route']);
                }
            }
            $app->getRoute()->getViews()->pushVar('MessagePartenaire',(object)$item);
        }
        $secteurs = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_domaines());
        $app->getRoute()->getViews()->pushVar('secteurs',$secteurs);
    }
    
}

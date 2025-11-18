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
class Contact extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        if(!is_null($this->validatedForm)) {
            if($this->validatedForm instanceof \forms\MemberContactForm) {
                if(sizeof($this->validatedForm->getValidator()->getErrors())==0){
                    $this->validatedForm->setMembre((int)$app->InputSessions()->get('ident'));
                    $modified = $app->getRoute()->db_get()->insert_contact($this->validatedForm);
                    if($modified>1){
                        $confs = $app->InputConfigs()->get('mail');
                        $emailParams['epa_login'] = $confs['EpaLogin'];
                        $emailParams['epa_password'] = $confs['EpaPassword'];
                        $emailParams['epa_email_envoi'] = $this->validatedForm->getEmail();
                        $emailParams['epa_nom_envoi'] = $this->validatedForm->getPseudo();
                        $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                        $emailTemplates['ete_html']= $confs['EpaHtml'];
                        $emailTemplates['ete_objet']= $this->validatedForm->getSujet();
                        $emailTemplates['ete_message']= $this->validatedForm->getMessage();
                        $confs['DestEmail'] = $confs['EpaDest'];
                        $confs['DestName'] = 'Boubane services';
                        $objMail = '';
                        $msgMail = '';
                        if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                            $SMail = new \forms\Stat_mails();
                            $SMail->setOperation('Application : Mail de contact');
                            $SMail->setEmailExp($this->validatedForm->getEmail());
                            $SMail->setEmailDest($confs['DestEmail']);
                            $SMail->setEmailObjet($objMail);
                            $SMail->setEmailContenu($msgMail);
                            $SMail->setEmailCopie($emailParams['epa_email_copie']);
                            $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                            $app->getRoute()->getViews()->pushVar($this->formName, new \forms\MemberContactForm());
                            $app->setAppMessage('success', 'Merci pour votre confiance, votre contact nous a été transmit');
                            $app->addLogs('Envoi d\'un formulaire de contact', \constantes\Constantes::LOG_INFO, __FILE__);
                        } else {
                                $app->addLogs('Erreur d\'envoi du formulaire de contact', \constantes\Constantes::LOG_ERROR, __FILE__);
                        }
                    }
                }
            }
        }
    }
    
}

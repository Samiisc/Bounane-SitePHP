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
class Membres extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        $app->getRoute()->getViews()->pushVar('Application', $app->InputGets()->get('application'));
        $titre = $app->getRoute()->db_get()->get_titre_titre($app->getRoute()->getService()->getSessionLogin());
        $bredcrum = array(
            'profil'=>'Mon profil',
            'visas'=>'Demandes de visa',
            'billets'=>'Demandes de billets d\'avion',
            'orientations'=>'Demandes d\'orientation',
            'preinscriptions'=>'Demandes de préinscription',
            'logements'=>'Demande de logement',
            'bourses'=>'Demandes de bourses & aides');
        
        if(!is_null($this->validatedForm)) {
            $validatedForm = $this->validatedForm;
            $validatedForm->setIdent((int)$app->InputPosts()->get('ident'));
            $resultat = array();
            if($validatedForm instanceof \forms\MemberPasswordForm) {
                $validatedForm->cleanErrors();
                $validatedForm->setEmail($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setIdent($app->getRoute()->getService()->getSessionMemberId());
                $validatedForm->validate();
                if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                    $app->getRoute()->getViews()->pushVar('MemberPasswordForm', $validatedForm);
                    $app->setAppMessage('danger', 'Il y a des erreurs dans votre formulaire, veuillez corriger !');
                }
                else {
                    $changeMemberPwd = new \forms\MemberInscriptionForm();
                    $changeMemberPwd->setIdent($validatedForm->getIdent());
                    $changeMemberPwd->setPassword($app->getRoute()->getFunction()->generatePassword($validatedForm->getPasswd1()));
                    $update = $app->getRoute()->db_get()->update_member($changeMemberPwd);
                    
                    if($update>0){
                        if (!is_dir($uploadFolder = $app->InputConfigs()->get('directories')['uploads'].'/MEM'.$changeMemberPwd->getIdent())) {
                            mkdir($uploadFolder = $app->InputConfigs()->get('directories')['uploads'].'MEM'.$changeMemberPwd->getIdent(), 0777, true);
                        }
                        
                        $varEmailParams = 'updatepasswordTpl';
                        $varEmailTemplates = 'updatepasswordTpl';
                        $emailParams = $app->getRoute()->db_get()->get_mail_params('all',$app->InputConfigs()->get('mail')[$varEmailParams]);
                        $emailTemplates = $app->getRoute()->db_get()->get_mail_templates('all',$app->InputConfigs()->get('mail')[$varEmailTemplates]);
                        if(sizeof($emailParams)>0 && sizeof($emailTemplates)>0){
                            $confs = $app->InputConfigs()->get('mail');
                            $contacts = (array)$app->getRoute()->getViews()->FContacts;
                            $datas = $contacts;
                            $confs['DestEmail'] = $validatedForm->getEmail();
                            $datas['nom_user'] = $confs['DestName'] = $app->getRoute()->getService()->getSessionMemberPrenom().' '.$app->getRoute()->getService()->getSessionMemberNom();
                            $datas['var_app'] = ucfirst($app->InputGets()->get('application'));
                            $datas['var_activation'] = $validatedForm->getToken();
                            $datas['var_ident'] = $validatedForm->getIdent();
                            $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                            $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array(strtolower($datas['var_app']))));
                            $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                            $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')[$varEmailTemplates]);
                            $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('');
                                if($varEmailParams == 'updatepasswordTpl'){
                                    $SMail->setOperation('Authentification : Mise à jour du PWD');
                                }
                                if($varEmailParams == 'forgetpasswordTpl'){
                                    $SMail->setOperation('Authentification : Mot de passe oublié');
                                }
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->addLogs('notification de mise à jour du mot de passe envoyé à l\'utilisateur '.$validatedForm->getEmail(), \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Le mot de passe à été mis à jour');
                            }
                            else {
                                $app->setAppMessage('warning', 'Le mot de passe à été mis à jour');
                            }                            
                        }
                    }
                    else {
                        $app->setAppMessage('danger', 'La demande de mise à jour à échouée');
                    }
                }
            }
            if($validatedForm instanceof \forms\MemberProfilForm) {
                $validatedForm->setEmail($app->getRoute()->getService()->getSessionLogin());
                if((int)$validatedForm->getMembre()==0){
                    $validatedForm->setMembre($app->getRoute()->getService()->getSessionMemberId());
                    $TrtProfil = $app->getRoute()->db_get()->insert_member_profil($validatedForm);
                }
                else {
                    $TrtProfil = $app->getRoute()->db_get()->update_member_profil($validatedForm);
                }
                if(isset($TrtProfil)) {
                    if($TrtProfil>0){
                        $app->setAppMessage('success', 'Vos modifications ont été traitées');
                    } else {
                        $app->setAppMessage('danger', 'Aucune modification réalisée');
                    }
                }
            }
            if($validatedForm instanceof \forms\EtudesFormOrientation) {
                if((int)$validatedForm->getIdent()>0) {
                    $data = array('table'=>'etudes_orientations','ident'=>$validatedForm->getIdent(),'email'=>'','telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                    $resultat = $app->getRoute()->db_get()->get_accueil_orientation((object)$data);
                }
                
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profil->setMembre($app->getRoute()->getService()->getSessionMemberId());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_bacannee) && !empty($ProfilRecord->mpr_bacannee)){
                        $validatedForm->setAnneebac($ProfilRecord->mpr_bacannee);
                    }
                    if(!is_null($ProfilRecord->mpr_bacserie) && !empty($ProfilRecord->mpr_bacserie)){
                        $validatedForm->setSeriebac($ProfilRecord->mpr_bacserie);
                    }
                    if(!is_null($ProfilRecord->mpr_bactentatives) && !empty($ProfilRecord->mpr_bactentatives)){
                        $validatedForm->setNombrebac($ProfilRecord->mpr_bactentatives);
                    }
                    if(!is_null($ProfilRecord->mpr_dernierdiplome) && !empty($ProfilRecord->mpr_dernierdiplome)){
                        $validatedForm->setDiplome($ProfilRecord->mpr_dernierdiplome);
                    }
                    if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                        $validatedForm->setNiveau($ProfilRecord->mpr_niveau);
                    }
                    if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){
                        $validatedForm->setSpecialite($ProfilRecord->mpr_specialite);
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $validatedForm->setNom($ProfilRecord->mpr_nom);
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $validatedForm->setTitre($ProfilRecord->mpr_titre);
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                    }
                    if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                        $validatedForm->setEmail($ProfilRecord->mpr_email);
                        $validatedForm->setEmail2($ProfilRecord->mpr_email);
                    }
                }
                
                $validatedForm->setEmail($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setEmail2($validatedForm->getEmail());
                $validatedForm->setCommentaire('Saisie Depuis Espace Membre');
                $validatedForm->cleanErrors();
                $validatedForm->validate();
                //Sauvegarde
                $s_bacannee=$validatedForm->getAnneebac();
                $s_bacserie=$validatedForm->getSeriebac();
                $s_bactentatives=$validatedForm->getNombrebac();
                $s_dernierdiplome=$validatedForm->getDiplome();
                $s_niveau=$validatedForm->getNiveau();
                $s_specialite=$validatedForm->getSpecialite();
                                
                if(sizeof($resultat)>0 && !$resultat[0]['eto_traite']){
                    if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                        $validatedForm->setTraite($resultat[0]['eto_traite']);
                        $app->getRoute()->getViews()->pushVar('EtudesFormOrientation', $validatedForm);
                        $app->setAppMessage('danger', 'Erreurs dans votre votre formulaire, veuillez corriger !');
                    }
                    else {
                        $rs = $app->getRoute()->db_get()->update_membre_orientation($validatedForm, (object)$resultat[0]);
                        if($rs>0) {
                            $app->addLogs('Accueil et orientation, mise à jour de la demande '.$validatedForm->getIdent(), \constantes\Constantes::LOG_INFO, __FILE__);
                            $app->setAppMessage('success', 'Mise à jour effectuée');
                        }
                        else {
                            $validatedForm->setTraite($resultat[0]['eto_traite']);
                            $app->getRoute()->getViews()->pushVar('EtudesFormOrientation', $validatedForm);
                            $app->setAppMessage('danger', 'Aucune mise à jour effectuée');
                        }
                    }
                }
                elseif(sizeof($resultat)==0 && (int)$validatedForm->getIdent()==0) {
                    
                    if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                        $app->getRoute()->getViews()->pushVar('EtudesFormOrientation', $validatedForm);
                        $app->setAppMessage('danger', 'Erreurs dans votre formulaire, veuillez corriger !');
                    }
                    else {
                        //Enregistrement
                        $inserted = $app->getRoute()->db_get()->insert_orientation($validatedForm);
                        if($inserted>0) {
                            //On initialise le profil de l'utilisateur
                            if(sizeof($profilMembre)==0){
                                $profil->setPrenom($validatedForm->getPrenom());
                                $profil->setNom($validatedForm->getNom());
                                $profil->setTitre($validatedForm->getTitre());
                                $profil->setTelephone($validatedForm->getTelephone());
                                $profil->setBacannee($validatedForm->getAnneebac());
                                $profil->setBacserie($validatedForm->getSeriebac());
                                $profil->setBactentatives($validatedForm->getNombrebac());
                                $profil->setDernierdiplome($validatedForm->getDiplome());
                                $profil->setNiveau($validatedForm->getNiveau());
                                $profil->setSpecialite($validatedForm->getSpecialite());
                                $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                            }
                            else {
                                $ProfilRecord = (object)$profilMembre[0];
                                $edit = false;
                                if(!empty($s_bacannee) && empty($ProfilRecord->mpr_bacannee)){
                                    $profil->setBacannee($s_bacannee);
                                    $edit = true;
                                }
                                if(!empty($s_bacserie) && empty($ProfilRecord->mpr_bacserie)){
                                    $profil->setBacserie($s_bacserie);
                                    $edit = true;
                                }
                                if(!empty($s_bactentatives) && empty($ProfilRecord->mpr_bactentatives)){
                                    $profil->setBactentatives($s_bactentatives);
                                    $edit = true;
                                }
                                if(!empty($s_dernierdiplome) && empty($ProfilRecord->mpr_dernierdiplome)){
                                    $profil->setDernierdiplome($s_dernierdiplome);
                                    $edit = true;
                                }
                                if(!empty($s_niveau) && empty($ProfilRecord->mpr_niveau)){
                                    $profil->setNiveau($s_niveau);
                                    $edit = true;
                                }
                                if(!empty($s_specialite) && empty($ProfilRecord->mpr_specialite)){
                                    $profil->setSpecialite($s_specialite);
                                    $edit = true;
                                }
                                
                                if($edit){
                                    $insetedProfilId = $app->getRoute()->db_get()->update_member_profil($profil);
                                }
                            }
                                
                            $files = null;
                            if(isset($_FILES['fileToUpload'])){
                                $files = array_filter($_FILES['fileToUpload']['name']);
                            }
                            $mainfolder = $app->InputConfigs()->get('directories')['tmp'].'Orientations/';
                            $subfolder = $app->InputConfigs()->get('configs')['codeDossier'].'-'.$inserted.'-'.date('Y');

                            $validatedForm->setIdent($inserted);
                            $validatedForm->setDossier($subfolder);
                            $dossier = $app->getRoute()->db_get()->update_dossier_demande($validatedForm);

                            if (!is_dir($mainfolder)) {
                                mkdir($mainfolder, 0777, true);
                                $app->addLogs('Création du répertoire principal', \constantes\Constantes::LOG_INFO, __FILE__);
                            }

                            if(!is_null($files) && !empty($files)){
                                $app->addLogs('Début du téléchargement des pieces jointes', \constantes\Constantes::LOG_INFO, __FILE__);
                                $key = "fileToUpload";
                                for($i=0; $i<sizeof($files); $i++){
                                    $rs = $app->getRoute()->getFunction()->uploadMultiFiles ($app, $validatedForm, $i, $key, $mainfolder, $subfolder);
                                    if($rs==0){
                                        $uploadOK=0;
                                        $app->addLogs('Erreur lors du techargement du fichier'.$files[$i], \constantes\Constantes::LOG_ERROR, __FILE__);
                                    } else {
                                        $formOK++;
                                    }
                                }
                            }
                            
                            //Envoi à l'adminstrateur
                            $confs = $app->InputConfigs()->get('mail');
                            $emailParams['epa_login'] = $confs['EpaLogin'];
                            $emailParams['epa_password'] = $confs['EpaPassword'];
                            $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                            $emailParams['epa_nom_envoi'] = 'Boubane Services';
                            $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                            $emailTemplates['ete_html']= $confs['EpaHtml'];
                            $emailTemplates['ete_objet']= 'Accueil et Orientation';
                            $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> l\'utilisteur <b>'.$validatedForm->getPrenom().' '.$validatedForm->getNom().'</b> vient de déposer son dossier de demande de conseils et orientation dans le site. </p><p> Veuillez vous connecter à la plateforme en cliquant sur : <a href="'.$app->getLink('admin','espace-admin',array('PParam'=>array('etudes','demandes-orientations'),'RParam'=>array('','',$inserted))).'">Traitement du dossier</a> pour réceptionner le dossier et procéder au traitement.</p><p>Cordialement<br/>Boubane Services</p>';
                            $confs['DestEmail'] = $confs['EpaDest'];
                            $confs['DestName'] = 'Boubane services';
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande d\'orientation');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->addLogs('Message envoyé à l\'administrateur pour la demande d\'orientation ', \constantes\Constantes::LOG_INFO, __FILE__);
                            } else {
                                $app->addLogs('Erreur d\'envoi du message à l\'administrateur pour la demande d\'orientation', \constantes\Constantes::LOG_ERROR, __FILE__);
                            }

                            //Envoi à l'utilisateur
                            $emailParams = $app->getRoute()->db_get()->get_mail_params($app->InputGets()->get('application'),$app->InputConfigs()->get('mail')['orientationTpl']);
                            $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->InputGets()->get('application'),$app->InputConfigs()->get('mail')['orientationTpl']);
                            $confs = $app->InputConfigs()->get('mail');
                            $contacts = (array)$app->getRoute()->getViews()->FContacts;
                            $datas = $contacts;
                            $confs['DestEmail'] = $validatedForm->getEmail();                        
                            $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                            $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                            $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                            $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                            $datas['code_dossier'] = $subfolder;
                            $datas['type_dossier'] = 'Demande d\'orientation';
                            $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->InputGets()->get('application'),$app->InputGets()->get('operation'))));
                            $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['orientationTpl']);
                            $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande d\'orientation');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);$SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->getRoute()->getViews()->pushVar($this->formName, new \forms\EtudesFormOrientation());
                                $app->addLogs('Mail de confirmation de réception de la demande d\'orientation envoyé à l\'utilisateur '.$validatedForm->getEmail(), \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Votre demande à été bien recue, un mail de confirmation vous a été envoyé');
                            }
                            else {
                                $app->setAppMessage('warning', 'Votre demande à été bien recue, mais il y a eu erreur lors de la transmission du mail de confirmation');
                            }                            
                        } else {
                            $app->setAppMessage('danger', 'Erreur de traitement');
                        }
                    }
                }
                else {
                    if(sizeof($resultat)>0 && $app->getRoute()->getViews()->__get('EtudesFormOrientation')->getTraite() != $resultat[0]['eto_traite']){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setTraite($resultat[0]['eto_traite']);
                    }
                    $app->setAppMessage('danger', 'Aucune mise à jour effectuée');
                }
            }
            if($validatedForm instanceof \forms\EtudesFormVisa) {
                if((int)$validatedForm->getIdent()>0) {
                    $data = array('table'=>'voyages_visas','ident'=>$validatedForm->getIdent(),'email'=>'','telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                    $resultat = $app->getRoute()->db_get()->get_demande_visa((object)$data);
                }
                
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profil->setMembre($app->getRoute()->getService()->getSessionMemberId());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_passportfin) && !empty($ProfilRecord->mpr_passportfin)){
                        $validatedForm->setPasseport(1);
                        $validatedForm->setExpirationpasseport($ProfilRecord->mpr_passportfin);
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $validatedForm->setNom($ProfilRecord->mpr_nom);
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $validatedForm->setTitre($ProfilRecord->mpr_titre);
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                    }
                }
                
                $validatedForm->setEmail($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setEmail2($validatedForm->getEmail());
                $validatedForm->setCommentaire('Saisie Depuis Espace Membre');
                $validatedForm->cleanErrors();
                $validatedForm->validate();
                
                //Mise à jour
                if(sizeof($resultat)>0 && !$resultat[0]['vov_traite']){
                    if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                        $app->getRoute()->getViews()->pushVar('EtudesFormVisa', $validatedForm);
                        $app->setAppMessage('danger', 'Erreurs dans votre votre formulaire, veuillez corriger !');
                    }
                    else {
                        if($validatedForm->getPasseport() && sizeof($profilMembre)>0){
                            $profil->setPassportfin($validatedForm->getExpirationpasseport());
                            $updateProfil = $app->getRoute()->db_get()->update_member_profil($profil);
                        }
                        $rs = $app->getRoute()->db_get()->update_membre_visa($validatedForm, (object)$resultat[0]);
                        if($rs>0) {
                            $app->addLogs('Visa, mise à jour de la demande '.$validatedForm->getIdent(), \constantes\Constantes::LOG_INFO, __FILE__);
                            $app->setAppMessage('success', 'Mise à jour effectuée');
                        }
                        else {
                            $validatedForm->setTraite($resultat[0]['vov_traite']);
                            $app->getRoute()->getViews()->pushVar('EtudesFormVisa', $validatedForm);
                            $app->setAppMessage('danger', 'Aucune mise à jour effectuée');
                        }
                    }
                }
                elseif(sizeof($resultat)==0 && (int)$validatedForm->getIdent()==0) {
                    if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                        $app->getRoute()->getViews()->pushVar('EtudesFormVisa', $validatedForm);
                        $app->setAppMessage('danger', 'Erreurs dans votre votre formulaire, veuillez corriger !');
                    }
                    else {
                        //Enregistrement
                        $inserted = $app->getRoute()->db_get()->insert_demande_visa($validatedForm);
                        if($inserted>0) {
                            //On initialise le profil de l'utilisateur
                            if(sizeof($profilMembre)==0){
                                $profil->setEmail($validatedForm->getEmail());
                                $profil->setTitre($validatedForm->getTitre());
                                $profil->setPrenom($validatedForm->getPrenom());
                                $profil->setNom($validatedForm->getNom());
                                $profil->setTelephone($validatedForm->getTelephone());
                                if($validatedForm->getPasseport()){
                                    $profil->setPassportfin($validatedForm->getExpirationpasseport());
                                }
                                $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                            }                            
                            $files = null;
                            if(isset($_FILES['fileToUpload'])){
                                $files = array_filter($_FILES['fileToUpload']['name']);
                            }
                            $mainfolder = $app->InputConfigs()->get('directories')['tmp'].'Visas/';
                            $subfolder = $app->InputConfigs()->get('configs')['codeDossier'].'-'.$inserted.'-'.date('Y');

                            $validatedForm->setIdent($inserted);
                            $validatedForm->setDossier($subfolder);
                            $dossier = $app->getRoute()->db_get()->update_dossier_demande($validatedForm);

                            if (!is_dir($mainfolder)) {
                                mkdir($mainfolder, 0777, true);
                                $app->addLogs('Création du répertoire principal', \constantes\Constantes::LOG_INFO, __FILE__);
                            }

                            if(!is_null($files) && !empty($files)){
                                $app->addLogs('Début du téléchargement des pieces jointes', \constantes\Constantes::LOG_INFO, __FILE__);
                                $key = "fileToUpload";
                                for($i=0; $i<sizeof($files); $i++){
                                    $rs = $app->getRoute()->getFunction()->uploadMultiFiles ($app, $validatedForm, $i, $key, $mainfolder, $subfolder);
                                    if($rs==0){
                                        $uploadOK=0;
                                        $app->addLogs('Erreur lors du techargement du fichier'.$files[$i], \constantes\Constantes::LOG_ERROR, __FILE__);
                                    } else {
                                        $formOK++;
                                    }
                                }
                            }
                            
                            //Envoi à l'adminstrateur
                            $confs = $app->InputConfigs()->get('mail');
                            $emailParams['epa_login'] = $confs['EpaLogin'];
                            $emailParams['epa_password'] = $confs['EpaPassword'];
                            $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                            $emailParams['epa_nom_envoi'] = 'Boubane Services';
                            $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                            $emailTemplates['ete_html']= $confs['EpaHtml'];
                            $emailTemplates['ete_objet']= 'Demande de visa';
                            $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> l\'utilisteur <b>'.$validatedForm->getPrenom().' '.$validatedForm->getNom().'</b> vient de déposer son dossier de demande d\'accompgnement pour l\'obtension d\'un visa d\'études dans le site. </p><p> Veuillez vous connecter à la plateforme en cliquant sur : <a href="'.$app->getLink('admin','espace-admin',array('PParam'=>array('etudes','demandes-visas'),'RParam'=>array('','',$inserted))).'">Traitement du dossier</a> pour réceptionner le dossier et procéder au traitement.</p><p>Cordialement<br/>Boubane Services</p>';
                            $confs['DestEmail'] = $confs['EpaDest'];
                            $confs['DestName'] = 'Boubane services';
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande de visa');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->addLogs('Message envoyé à l\'administrateur pour la demande de visa', \constantes\Constantes::LOG_INFO, __FILE__);
                            } else {
                                $app->addLogs('Erreur d\'envoi du message à l\'administrateur pour la demande de visa', \constantes\Constantes::LOG_ERROR, __FILE__);
                            }
                            
                            //Envoi à l'utilisateur
                            $emailParams = $app->getRoute()->db_get()->get_mail_params($app->InputGets()->get('application'),$app->InputConfigs()->get('mail')['demandeVisaEtudeTpl']);
                            $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->InputGets()->get('application'),$app->InputConfigs()->get('mail')['demandeVisaEtudeTpl']);
                            $confs = $app->InputConfigs()->get('mail');
                            $contacts = (array)$app->getRoute()->getViews()->FContacts;
                            $datas = $contacts;
                            $confs['DestEmail'] = $validatedForm->getEmail();
                            $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                            $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                            $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                            $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                            $datas['code_dossier'] = $subfolder;
                            $datas['type_dossier'] = 'Demande de visa';
                            $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->InputGets()->get('application'),$app->InputGets()->get('operation'))));
                            $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['demandeVisaEtudeTpl']);
                            $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande de visa');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->getRoute()->getViews()->pushVar($this->formName, new \forms\EtudesFormVisa());
                                $app->addLogs('Demande de visa, Succès de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Votre demande à été envoyée');
                            }
                            else {
                                $app->addLogs('Demande de visa, Echec de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                                $app->setAppMessage('warning', 'Votre demande à été traitée, erreur de transmission de la confirmation');
                            }
                        } 
                        else {
                            $app->setAppMessage('danger', 'Erreur de traitement');
                        }
                    }
                }
                else {
                    if(sizeof($resultat)>0 && $app->getRoute()->getViews()->__get('EtudesFormVisa')->getTraite() != $resultat[0]['vov_traite']){
                        $app->getRoute()->getViews()->__get('EtudesFormVisa')->setTraite($resultat[0]['vov_traite']);
                    }
                    $app->setAppMessage('danger', 'Aucune mise à jour effectuée');
                }
            }
            if($validatedForm instanceof \forms\EtudesFormLogement) {
                if((int)$validatedForm->getIdent()>0) {
                    $data = array('table'=>'etudes_logements','ident'=>$validatedForm->getIdent(),'email'=>'','telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                    $resultat = $app->getRoute()->db_get()->get_demande_logement((object)$data);
                }
                
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profil->setMembre($app->getRoute()->getService()->getSessionMemberId());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $niv = $validatedForm->getNiveau();
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $validatedForm->setNom($ProfilRecord->mpr_nom);
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $validatedForm->setTitre($ProfilRecord->mpr_titre);
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                    }
                    if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                        $validatedForm->setNiveau($ProfilRecord->mpr_niveau);
                    }
                }
                
                //Deuxieme validation du formulaire
                $validatedForm->setEmail($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setEmail2($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setCommentaire('Saisie Depuis Espace Membre');
                $validatedForm->cleanErrors();
                $validatedForm->validate();
                //Mise à jour
                if(sizeof($resultat)>0 && !$resultat[0]['etl_traite']){
                    if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                        $app->getRoute()->getViews()->pushVar('EtudesFormLogement', $validatedForm);
                        $app->setAppMessage('danger', 'Erreurs dans votre votre formulaire, veuillez corriger !');
                    }
                    else {
                        $rs = $app->getRoute()->db_get()->update_membre_logement($validatedForm, (object)$resultat[0]);
                        if($rs>0) {
                            $app->addLogs('Visa, mise à jour de la demande '.$validatedForm->getIdent(), \constantes\Constantes::LOG_INFO, __FILE__);
                            $app->setAppMessage('success', 'Mise à jour effectuée');
                        }
                        else {
                            $validatedForm->setTraite($resultat[0]['etl_traite']);
                            $app->getRoute()->getViews()->pushVar('EtudesFormLogement', $validatedForm);
                            $app->setAppMessage('danger', 'Aucune mise à jour effectuée');
                        }
                    }
                }
                elseif(sizeof($resultat)==0 && (int)$validatedForm->getIdent()==0) {
                    if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                        $app->getRoute()->getViews()->pushVar('EtudesFormLogement', $validatedForm);
                        $app->setAppMessage('danger', 'Erreurs dans votre votre formulaire, veuillez corriger !');
                    }
                    else {
                        
                        //Enregistrement
                        $inserted = $app->getRoute()->db_get()->insert_demande_logement($validatedForm);
                        if($inserted>0) {
                            //On initialise le profil de l'utilisateur
                            if(sizeof($profilMembre)==0){
                                $profil->setPrenom($validatedForm->getPrenom());
                                $profil->setNom($validatedForm->getNom());
                                $profil->setTitre($validatedForm->getTitre());
                                $profil->setTelephone($validatedForm->getTelephone());
                                $profil->setNiveau($validatedForm->getNiveau());
                                $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                            } 
                            else {
                                $ProfilRecord = (object)$profilMembre[0];
                                $edit = false;
                                if(!empty($niv) && empty($ProfilRecord->mpr_niveau)){
                                    $profil->setNiveau($niv);
                                    $edit = true;
                                }
                                if($edit){
                                    $insetedProfilId = $app->getRoute()->db_get()->update_member_profil($profil);
                                }
                            }
                            //Suite des traitement
                            $files = null;
                            if(isset($_FILES['fileToUpload'])){
                                $files = array_filter($_FILES['fileToUpload']['name']);
                            }
                            $mainfolder = $app->InputConfigs()->get('directories')['tmp'].'Logements/';
                            $subfolder = $app->InputConfigs()->get('configs')['codeDossier'].'-'.$inserted.'-'.date('Y');

                            $validatedForm->setIdent($inserted);
                            $validatedForm->setDossier($subfolder);
                            $dossier = $app->getRoute()->db_get()->update_dossier_demande($validatedForm);

                            if (!is_dir($mainfolder)) {
                                mkdir($mainfolder, 0777, true);
                                $app->addLogs('Création du répertoire principal', \constantes\Constantes::LOG_INFO, __FILE__);
                            }

                            if(!is_null($files) && !empty($files)){
                                $app->addLogs('Début du téléchargement des pieces jointes', \constantes\Constantes::LOG_INFO, __FILE__);
                                $key = "fileToUpload";
                                for($i=0; $i<sizeof($files); $i++){
                                    $rs = $app->getRoute()->getFunction()->uploadMultiFiles ($app, $validatedForm, $i, $key, $mainfolder, $subfolder);
                                    if($rs==0){
                                        $uploadOK=0;
                                        $app->addLogs('Erreur lors du techargement du fichier'.$files[$i], \constantes\Constantes::LOG_ERROR, __FILE__);
                                    } else {
                                        $formOK++;
                                    }
                                }
                            }
                            
                            $confs = $app->InputConfigs()->get('mail');
                            $emailParams['epa_login'] = $confs['EpaLogin'];
                            $emailParams['epa_password'] = $confs['EpaPassword'];
                            $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                            $emailParams['epa_nom_envoi'] = 'Boubane Services';
                            $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                            $emailTemplates['ete_html']= $confs['EpaHtml'];
                            $emailTemplates['ete_objet']= 'Demande de logement';
                            $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> l\'utilisteur <b>'.$validatedForm->getPrenom().' '.$validatedForm->getNom().'</b> vient de déposer son dossier de demande d\'accompgnement pour l\'obtension d\'un logement dans le site. </p><p> Veuillez vous connecter à la plateforme en cliquant sur : <a href="'.$app->getLink('admin','espace-admin',array('PParam'=>array('etudes','demandes-logements'),'RParam'=>array('','',$inserted))).'">Traitement du dossier</a> pour réceptionner le dossier et procéder au traitement.</p><p>Cordialement<br/>Boubane Services</p>';
                            $confs['DestEmail'] = $confs['EpaDest'];
                            $confs['DestName'] = 'Boubane services';
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande de logement');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->addLogs('Message envoyé à l\'administrateur pour la demande de logement', \constantes\Constantes::LOG_INFO, __FILE__);
                            } else {
                                $app->addLogs('Erreur d\'envoi du message à l\'administrateur pour la demande de logement', \constantes\Constantes::LOG_ERROR, __FILE__);
                            }
                            
                            //Envoi à l'utilisateur
                            $emailParams = $app->getRoute()->db_get()->get_mail_params($app->InputGets()->get('application'),$app->InputConfigs()->get('mail')['demandeLogementEtudeTpl']);
                            $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->InputGets()->get('application'),$app->InputConfigs()->get('mail')['demandeLogementEtudeTpl']);
                            $confs = $app->InputConfigs()->get('mail');
                            $contacts = (array)$app->getRoute()->getViews()->FContacts;
                            $datas = $contacts;
                            $confs['DestEmail'] = $validatedForm->getEmail();
                            $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                            $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                            $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                            $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                            $datas['code_dossier'] = $subfolder;
                            $datas['type_dossier'] = 'Demande de logement';
                            $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->InputGets()->get('application'),$app->InputGets()->get('operation'))));
                            $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['demandeLogementEtudeTpl']);
                            $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                    $SMail = new \forms\Stat_mails();
                                    $SMail->setOperation('Etudes : Demande de logement');
                                    $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                    $SMail->setEmailDest($confs['DestEmail']);
                                    $SMail->setEmailObjet($objMail);
                                    $SMail->setEmailContenu($msgMail);
                                    $SMail->setEmailCopie('');
                                    $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                    $app->getRoute()->getViews()->pushVar($this->formName, new \forms\EtudesFormLogement());
                                    $app->addLogs('Demande de logement, Succès de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                                    $app->setAppMessage('success', 'Votre demande à été envoyée');
                            }
                            else {
                                    $app->addLogs('Demande de logement, Echec de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                                    $app->setAppMessage('warning', 'Votre demande à été traitée, erreur de transmission de la confirmation');
                            }
                        } 
                        else {
                            $app->setAppMessage('danger', 'Erreur de traitement');
                        }
                    }
                }
                else {
                    if(sizeof($resultat)>0 && $app->getRoute()->getViews()->__get('EtudesFormLogement')->getTraite() != $resultat[0]['etl_traite']){
                        $app->getRoute()->getViews()->__get('EtudesFormLogement')->setTraite($resultat[0]['etl_traite']);
                    }
                    $app->setAppMessage('danger', 'Aucune mise à jour effectuée');
                }
            }
            if($validatedForm instanceof \forms\EtudesFormBillet) {
                if((int)$validatedForm->getIdent()>0) {
                    $data = array('table'=>'voyages_billets','ident'=>$validatedForm->getIdent(),'email'=>'','telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                    $resultat = $app->getRoute()->db_get()->get_demande_billet((object)$data);
                }
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profil->setMembre($app->getRoute()->getService()->getSessionMemberId());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $validatedForm->setNom($ProfilRecord->mpr_nom);
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $validatedForm->setTitre($ProfilRecord->mpr_titre);
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                    }
                }
                //Deuxieme validation du formulaire
                $validatedForm->setEmail($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setEmail2($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setCommentaire('Saisie Depuis Espace Membre');
                $validatedForm->cleanErrors();
                $validatedForm->validate();
                //Mise à jour
                if(sizeof($resultat)>0 && !$resultat[0]['vob_traite']){
                    if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                        $app->getRoute()->getViews()->pushVar('EtudesFormBillet', $validatedForm);
                        $app->setAppMessage('danger', 'Erreurs dans votre votre formulaire, veuillez corriger !');
                    }
                    else {
                        $rs = $app->getRoute()->db_get()->update_membre_billet($validatedForm, (object)$resultat[0]);
                        if($rs>0) {
                            $app->addLogs('Visa, mise à jour de la demande '.$validatedForm->getIdent(), \constantes\Constantes::LOG_INFO, __FILE__);
                            $app->setAppMessage('success', 'Mise à jour effectuée');
                        }
                        else {
                            $validatedForm->setTraite($resultat[0]['vob_traite']);
                            $app->getRoute()->getViews()->pushVar('EtudesFormLogement', $validatedForm);
                            $app->setAppMessage('danger', 'Aucune mise à jour effectuée');
                        }
                    }
                }
                elseif(sizeof($resultat)==0 && (int)$validatedForm->getIdent()==0) {
                    if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                        $app->getRoute()->getViews()->pushVar('EtudesFormBillet', $validatedForm);
                        $app->setAppMessage('danger', 'Erreurs dans votre votre formulaire, veuillez corriger !');
                    }
                    else {
                        //Enregistrement
                        $inserted = $app->getRoute()->db_get()->insert_demande_billet($validatedForm);
                        if($inserted>0) {
                            //On initialise le profil de l'utilisateur
                            if(sizeof($profilMembre)==0){
                                $profil->setTitre($validatedForm->getTitre());
                                $profil->setPrenom($validatedForm->getPrenom());
                                $profil->setNom($validatedForm->getNom());
                                $profil->setTelephone($validatedForm->getTelephone());
                                $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                            }
                            //Suite des traitements
                            $files = null;
                            if(isset($_FILES['fileToUpload'])){
                                $files = array_filter($_FILES['fileToUpload']['name']);
                            }
                            $mainfolder = $app->InputConfigs()->get('directories')['tmp'].'Billets/';
                            $subfolder = $app->InputConfigs()->get('configs')['codeDossier'].'-'.$inserted.'-'.date('Y');

                            $validatedForm->setIdent($inserted);
                            $validatedForm->setDossier($subfolder);
                            $dossier = $app->getRoute()->db_get()->update_dossier_demande($validatedForm);

                            if (!is_dir($mainfolder)) {
                                mkdir($mainfolder, 0777, true);
                                $app->addLogs('Création du répertoire principal', \constantes\Constantes::LOG_INFO, __FILE__);
                            }

                            if(!is_null($files) && !empty($files)){
                                $app->addLogs('Début du téléchargement des pieces jointes', \constantes\Constantes::LOG_INFO, __FILE__);
                                $key = "fileToUpload";
                                for($i=0; $i<sizeof($files); $i++){
                                    $rs = $app->getRoute()->getFunction()->uploadMultiFiles ($app, $validatedForm, $i, $key, $mainfolder, $subfolder);
                                    if($rs==0){
                                        $uploadOK=0;
                                        $app->addLogs('Erreur lors du techargement du fichier'.$files[$i], \constantes\Constantes::LOG_ERROR, __FILE__);
                                    } else {
                                        $formOK++;
                                    }
                                }
                            }
                            
                            //Envoi à l'adminstrateur
                            $confs = $app->InputConfigs()->get('mail');
                            $emailParams['epa_login'] = $confs['EpaLogin'];
                            $emailParams['epa_password'] = $confs['EpaPassword'];
                            $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                            $emailParams['epa_nom_envoi'] = 'Boubane Services';
                            $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                            $emailTemplates['ete_html']= $confs['EpaHtml'];
                            $emailTemplates['ete_objet']= 'Demande de billet d\'avion';
                            $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> l\'utilisteur <b>'.$validatedForm->getPrenom().' '.$validatedForm->getNom().'</b> vient de déposer son dossier de demande d\'accompgnement pour l\'achat d\'un billet d\'avion dans le site.</p><p> Veuillez vous connecter à la plateforme en cliquant sur : <a href="'.$app->getLink('admin','espace-admin',array('PParam'=>array('etudes','demandes-billets'),'RParam'=>array('','',$inserted))).'">Traitement du dossier</a> pour réceptionner le dossier et procéder au traitement</p><p>Cordialement<br/>Boubane Services</p>';
                            $confs['DestEmail'] = $confs['EpaDest'];
                            $confs['DestName'] = 'Boubane services';
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande de billet');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->addLogs('Message envoyé à l\'administrateur pour la demande de billet', \constantes\Constantes::LOG_INFO, __FILE__);
                            } else {
                                $app->addLogs('Erreur d\'envoi du message à l\'administrateur pour la demande de billet', \constantes\Constantes::LOG_ERROR, __FILE__);
                            }
                            
                            //Envoi à l'utilisateur
                            $emailParams = $app->getRoute()->db_get()->get_mail_params('all',$app->InputConfigs()->get('mail')['demandeBilletTpl']);
                            $emailTemplates = $app->getRoute()->db_get()->get_mail_templates('all',$app->InputConfigs()->get('mail')['demandeBilletTpl']);
                            $confs = $app->InputConfigs()->get('mail');
                            $contacts = (array)$app->getRoute()->getViews()->FContacts;
                            $datas = $contacts;
                            $confs['DestEmail'] = $validatedForm->getEmail();
                            $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                            $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                            $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                            $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                            $datas['code_dossier'] = $subfolder;
                            $datas['type_dossier'] = 'Demande de billet d\'avion';
                            $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->InputGets()->get('application'),$app->InputGets()->get('operation'))));
                            $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['demandeBilletTpl']);
                            $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande de billet');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->getRoute()->getViews()->pushVar($this->formName, new \forms\EtudesFormBillet());
                                $app->addLogs('Demande de billet, Succès de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Votre demande à été envoyée');
                            }
                            else {
                                $app->addLogs('Demande de billet, Echec de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                                $app->setAppMessage('warning', 'Votre demande à été traitée, erreur de transmission de la confirmation');
                            }
                        } 
                        else {
                            $app->setAppMessage('danger', 'Erreur de traitement');
                        }
                    }
                }
                else {
                    if(sizeof($resultat)>0 && $app->getRoute()->getViews()->__get('EtudesFormBillet')->getTraite() != $resultat[0]['vob_traite']){
                        $app->getRoute()->getViews()->__get('EtudesFormBillet')->setTraite($resultat[0]['vob_traite']);
                    }
                    $app->setAppMessage('danger', 'Aucune mise à jour effectuée');
                }
            }
            if($validatedForm instanceof \forms\EtudesFormBourse) {
                if((int)$validatedForm->getIdent()>0) {
                    $data = array('table'=>'etudes_bourses','ident'=>$validatedForm->getIdent(),'email'=>'','telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                    $resultat = $app->getRoute()->db_get()->get_demande_bourse((object)$data);
                }
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profil->setMembre($app->getRoute()->getService()->getSessionMemberId());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $niv = $validatedForm->getNiveau();
                $spec = $validatedForm->getSpecialite();
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $validatedForm->setNom($ProfilRecord->mpr_nom);
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $validatedForm->setTitre($ProfilRecord->mpr_titre);
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                    }
                    if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                        $validatedForm->setNiveau($ProfilRecord->mpr_niveau);
                    }
                    if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){
                        $validatedForm->setSpecialite($ProfilRecord->mpr_specialite);
                    }
                }
                //Deuxieme validation du formulaire
                $validatedForm->setEmail($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setEmail2($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setCommentaire('Saisie Depuis Espace Membre');
                $validatedForm->cleanErrors();
                $validatedForm->validate();
                //Mise à jour
                if(sizeof($resultat)>0 && !$resultat[0]['etb_traite']){
                    if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                        $app->getRoute()->getViews()->pushVar('EtudesFormBourse', $validatedForm);
                        $app->setAppMessage('danger', 'Erreurs dans votre votre formulaire, veuillez corriger !');
                    }
                    else {
                        $rs = $app->getRoute()->db_get()->update_membre_bourse($validatedForm, (object)$resultat[0]);
                        if($rs>0) {
                            $app->addLogs('Visa, mise à jour de la demande '.$validatedForm->getIdent(), \constantes\Constantes::LOG_INFO, __FILE__);
                            $app->setAppMessage('success', 'Mise à jour effectuée');
                        }
                        else {
                            $validatedForm->setTraite($resultat[0]['etb_traite']);
                            $app->getRoute()->getViews()->pushVar('EtudesFormBourse', $validatedForm);
                            $app->setAppMessage('danger', 'Aucune mise à jour effectuée');
                        }
                    }
                }
                elseif(sizeof($resultat)==0 && (int)$validatedForm->getIdent()==0) {
                    if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                        $app->getRoute()->getViews()->pushVar('EtudesFormBourse', $validatedForm);
                        $app->setAppMessage('danger', 'Erreurs dans votre votre formulaire, veuillez corriger !');
                    }
                    else {
                        //Enregistrement
                        $inserted = $app->getRoute()->db_get()->insert_demande_bourse($validatedForm);
                        if($inserted>0) {
                            //On initialise le profil de l'utilisateur
                            if(sizeof($profilMembre)==0){
                                $profil->setEmail($validatedForm->getEmail());
                                $profil->setPrenom($validatedForm->getPrenom());
                                $profil->setNom($validatedForm->getNom());
                                $profil->setTitre($validatedForm->getTitre());
                                $profil->setTelephone($validatedForm->getTelephone());
                                $profil->setNiveau($validatedForm->getNiveau());
                                $profil->setSpecialite($validatedForm->getSpecialite());
                                $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                            } 
                            else {
                                $ProfilRecord = (object)$profilMembre[0];
                                $edit = false;
                                if(!empty($niv) && empty($ProfilRecord->mpr_niveau)){
                                    $profil->setNiveau($niv);
                                    $edit = true;
                                }
                                if(!empty($spec) && empty($ProfilRecord->mpr_specialite)){
                                    $profil->setSpecialite($spec);
                                    $edit = true;
                                }
                                if($edit){
                                    $insetedProfilId = $app->getRoute()->db_get()->update_member_profil($profil);
                                }
                            }
                            $files = null;
                            if(isset($_FILES['fileToUpload'])){
                                $files = array_filter($_FILES['fileToUpload']['name']);
                            }
                            $mainfolder = $app->InputConfigs()->get('directories')['tmp'].'Bourses/';
                            $subfolder = $app->InputConfigs()->get('configs')['codeDossier'].'-'.$inserted.'-'.date('Y');

                            $validatedForm->setIdent($inserted);
                            $validatedForm->setDossier($subfolder);
                            $dossier = $app->getRoute()->db_get()->update_dossier_demande($validatedForm);

                            if (!is_dir($mainfolder)) {
                                mkdir($mainfolder, 0777, true);
                                $app->addLogs('Création du répertoire principal', \constantes\Constantes::LOG_INFO, __FILE__);
                            }

                            if(!is_null($files) && !empty($files)){
                                $app->addLogs('Début du téléchargement des pieces jointes', \constantes\Constantes::LOG_INFO, __FILE__);
                                $key = "fileToUpload";
                                for($i=0; $i<sizeof($files); $i++){
                                    $rs = $app->getRoute()->getFunction()->uploadMultiFiles ($app, $validatedForm, $i, $key, $mainfolder, $subfolder);
                                    if($rs==0){
                                        $uploadOK=0;
                                        $app->addLogs('Erreur lors du techargement du fichier'.$files[$i], \constantes\Constantes::LOG_ERROR, __FILE__);
                                    } else {
                                        $formOK++;
                                    }
                                }
                            }
                            
                            //Envoi à l'adminstrateur
                            $confs = $app->InputConfigs()->get('mail');
                            $emailParams['epa_login'] = $confs['EpaLogin'];
                            $emailParams['epa_password'] = $confs['EpaPassword'];
                            $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                            $emailParams['epa_nom_envoi'] = 'Boubane Services';
                            $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                            $emailTemplates['ete_html']= $confs['EpaHtml'];
                            $emailTemplates['ete_objet']= 'Demande de bourses & aides';
                            $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> l\'utilisteur <b>'.$validatedForm->getPrenom().' '.$validatedForm->getNom().'</b> vient de déposer son dossier de demande d\'accompgnement pour l\'obtension d\'une bourse ou aide dans le site. </p><p> Veuillez vous connecter à la plateforme en cliquant sur : <a href="'.$app->getLink('admin','espace-admin',array('PParam'=>array('etudes','demandes-bourses'),'RParam'=>array('','',$inserted))).'">Traitement du dossier</a> pour réceptionner le dossier et procéder au traitement.</p><p>Cordialement<br/>Boubane Services</p>';
                            $confs['DestEmail'] = $confs['EpaDest'];
                            $confs['DestName'] = 'Boubane services';
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande de bourses & aides');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->addLogs('Message envoyé à l\'administrateur pour la demande de bourses et aides', \constantes\Constantes::LOG_INFO, __FILE__);
                            } else {
                                $app->addLogs('Erreur d\'envoi du message à l\'administrateur pour la demande de bourses et aides', \constantes\Constantes::LOG_ERROR, __FILE__);
                            }
                            
                            //Envoi à l'utilisateur
                            $emailParams = $app->getRoute()->db_get()->get_mail_params($app->InputGets()->get('application'),$app->InputConfigs()->get('mail')['demandeBourseEtudeTpl']);
                            $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->InputGets()->get('application'),$app->InputConfigs()->get('mail')['demandeBourseEtudeTpl']);
                            $confs = $app->InputConfigs()->get('mail');
                            $contacts = (array)$app->getRoute()->getViews()->FContacts;
                            $datas = $contacts;
                            $confs['DestEmail'] = $validatedForm->getEmail();
                            $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                            $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                            $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                            $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                            $datas['code_dossier'] = $subfolder;
                            $datas['type_dossier'] = 'Demande de bourses & aides';
                            $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->InputGets()->get('application'),$app->InputGets()->get('operation'))));
                            $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['demandeBourseEtudeTpl']);
                            $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande de bourses & aides');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->getRoute()->getViews()->pushVar($this->formName, new \forms\EtudesFormBourse());
                                $app->addLogs('Demande de bourses et aides, Succès de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Votre demande à été envoyée');
                            }
                            else {
                                $app->addLogs('Demande de bourses et aides, Echec de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                                $app->setAppMessage('warning', 'Votre demande à été traitée, erreur de transmission de la confirmation');
                            }
                            
                        } 
                        else {
                            $app->setAppMessage('danger', 'Erreur de traitement');
                        }
                    }
                }
                else {
                    if(sizeof($resultat)>0 && $app->getRoute()->getViews()->__get('EtudesFormBourse')->getTraite() != $resultat[0]['etb_traite']){
                        $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTraite($resultat[0]['etb_traite']);
                    }
                    $app->setAppMessage('danger', 'Aucune mise à jour effectuée');
                }
            }
            if($validatedForm instanceof \forms\EtudesFormPreinscription){
                $member = new \forms\MemberUserForm();
                $member->setLogin($app->getRoute()->getService()->getSessionLogin());
                $resultat = array();
                
                if((int)$validatedForm->getIdent()>0) {
                    $data = array('table'=>'etudes_preinscription_civilite','ident'=>$validatedForm->getIdent(),'email'=>'','telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                    $resultat = $app->getRoute()->db_get()->get_single_preinscription((object)$data);
                }
                if(sizeof($titre)>0 && (is_null($validatedForm->getTitre()) || empty($validatedForm->getTitre()))){
                    $validatedForm->setTitre($titre[0]['titre']);
                }
                //Deuxieme validation du formulaire
                $validatedForm->setPrenom($app->getRoute()->getService()->getSessionMemberPrenom());
                $validatedForm->setNom($app->getRoute()->getService()->getSessionMemberNom());
                $validatedForm->setEmail($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setTelephone2($app->getRoute()->getService()->getSessionLogin());
                $validatedForm->setCommentaire('Saisie Depuis Espace Membre');
                $validatedForm->cleanErrors();
                $validatedForm->validate();
                
                if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                    $app->setAppMessage('danger', 'Il y a des erreurs dans votre votre formulaire, veuillez corriger !');
                }
                
                //Mise à jour
                if(sizeof($resultat)>0) {
                    $update = 0;
                    $validatedForm->setOngletActif($app->InputPosts()->get('ongletModif'));
                    if($validatedForm->getOngletActif()=='civilite') {
                        $validatedForm->setTable('etudes_preinscription_civilite');
                        $update = $app->getRoute()->db_get()->update_membre_preinscription_civilite($validatedForm, (object)$resultat[0]);
                    }
                    if($validatedForm->getOngletActif()=='etudes') {
                        $validatedForm->setTable('etudes_preinscription_niveau');
                        $update = $app->getRoute()->db_get()->update_membre_preinscription_niveau($validatedForm, (object)$resultat[0]);
                    }
                    if($validatedForm->getOngletActif()=='destination') {
                        $validatedForm->setTable('etudes_preinscription_destination');
                        $update = $app->getRoute()->db_get()->update_membre_preinscription_destination($validatedForm, (object)$resultat[0]);
                    }
                    if($validatedForm->getOngletActif()=='complements') {
                        $validatedForm->setTable('etudes_preinscription_complements');
                        $update = $app->getRoute()->db_get()->update_membre_preinscription_complement($validatedForm, (object)$resultat[0]);
                        $validatedForm->setTable('etudes_paiements');
                        $update2 = $app->getRoute()->db_get()->update_membre_preinscription_paiement($validatedForm, (object)$resultat[0]);
                        if($update2>0) {
                            $update = $update2;
                        }
                    }
                    if($validatedForm->getOngletActif()=='attachements') {
                        $files = null;
                        $formOK = 0;
                        if(isset($_FILES['fileToUpload'])){
                            $files = array_filter($_FILES['fileToUpload']['name']);
                        }
                        $mainfolder = $app->InputConfigs()->get('directories')['tmp'].'Preinscriptions/';
                        $subfolder = $resultat[0]['epc_dossier'];
                        
                        if (!is_dir($mainfolder) && !is_null($files)) {
                            mkdir($mainfolder, 0777, true);
                            $app->addLogs('Création du répertoire principal', \constantes\Constantes::LOG_INFO, __FILE__);
                        }
                        $validatedForm->setTable('attachements');
                        if(!is_null($files) && !empty($files)){
                            $app->addLogs('Téléchargement des pieces jointes', \constantes\Constantes::LOG_INFO, __FILE__);
                            $key = "fileToUpload";
                            for($i=0; $i<sizeof($files); $i++){
                                $rs = $app->getRoute()->getFunction()->uploadMultiFiles ($app, $validatedForm, $i, $key, $mainfolder, $subfolder);
                                if($rs==0){
                                    $uploadOK=0;
                                    $app->addLogs('Erreur lors du techargement du fichier'.$files[$i], \constantes\Constantes::LOG_ERROR, __FILE__);
                                } else {
                                    $update++;
                                }
                            }
                        }
                    }
                    if($update>0){
                        $app->setAppMessage('success','Mise à jour effectuée');
                    } else {
                        $app->setAppMessage('danger','La mise à jour à échouée');
                    }
                }
                else {
                    $validatedForm->cleanErrors();
                    $validatedForm->setOngletActif($app->InputPosts()->get('ongletModif'));
                    $validatedForm->validate();
                    
                    if(sizeof($validatedForm->getValidator()->getErrors())==0){
                        if ($validatedForm->getOngletActif() == 'etudes') {
                            $app->setAppMessage('success', 'Vos informations de civilité ont été prises en compte, remplissez maintenant la partie études');
                        }
                        if ($validatedForm->getOngletActif() == 'destination') {
                            $app->setAppMessage('success', 'Vos informations de niveau d\\\'études ont été prises en compte, renseignez maintenant votre destination');
                        }
                        if ($validatedForm->getOngletActif() == 'complements') {
                            $app->setAppMessage('success', 'Vos informations de destination ont été prises en compte, passez aux information complémentaires');
                        }
                        if ($validatedForm->getOngletActif() == 'attachements') {
                            $app->setAppMessage('success', 'Vos informations complémentaires ont été prises en compte, veuillez attaché les fichiers de votre dossier');
                        }
                    }
                    if(sizeof($validatedForm->getValidator()->getErrors())==0 && $validatedForm->getOngletActif()=='attachements' && isset($_FILES['fileToUpload']) && sizeof($_FILES['fileToUpload']['name'])>0) {
                        $formOK = 0;
                        $uploadOK = 1;
                        //On détermine le meme genre que la personne avait saisi auparavant
                        $titre = $app->getRoute()->db_get()->get_titre_titre($validatedForm->getEmail());
                        if(sizeof($titre)>0) {
                            $validatedForm->setTitre($titre[0]['titre']);
                        }
                        $candidat = $app->getRoute()->db_get()->insert_civilite_candidat($validatedForm);
                        if($candidat>0) {
                            $app->addLogs('Enregistrement preinscription civlité', \constantes\Constantes::LOG_INFO, __FILE__);
                            $formOK++;
                            $files = null;
                            if(isset($_FILES['fileToUpload'])){
                                $files = array_filter($_FILES['fileToUpload']['name']);
                            }
                            $mainfolder = $app->InputConfigs()->get('directories')['tmp'].'Preinscriptions/';
                            $subfolder = $app->InputConfigs()->get('configs')['codeDossier'].'-'.$candidat.'-'.date('Y');

                            $validatedForm->setIdent($candidat);
                            $validatedForm->setDossier($subfolder);
                            $dossier = $app->getRoute()->db_get()->update_dossier_demande($validatedForm);

                            if (!is_dir($mainfolder)) {
                                mkdir($mainfolder, 0777, true);
                                $app->addLogs('Création du répertoire principal', \constantes\Constantes::LOG_INFO, __FILE__);
                            }

                            $validatedForm->setTable('etudes_preinscription_niveau');
                            $niveau = $app->getRoute()->db_get()->insert_niveau_candidat($validatedForm, $candidat);
                            $app->addLogs('Enregistrement preinscription niveau', \constantes\Constantes::LOG_INFO, __FILE__);
                            if($niveau>0) {
                                $app->addLogs('Enregistrement du niveau d\'étude', \constantes\Constantes::LOG_INFO, __FILE__);
                                $formOK++;
                                $validatedForm->setTable('etudes_preinscription_destination');
                                $destination = $app->getRoute()->db_get()->insert_destination_candidat($validatedForm, $candidat);
                                $app->addLogs('Enregistrement preinscription destination', \constantes\Constantes::LOG_INFO, __FILE__);
                                if($destination>0) {
                                    $app->addLogs('Enregistrement de la destination des etudes', \constantes\Constantes::LOG_INFO, __FILE__);
                                    $formOK++;
                                    $validatedForm->setTable('etudes_preinscription_complements');
                                    $validatedForm->setCommentaires('NULL');
                                    $complements = $app->getRoute()->db_get()->insert_complements_candidat($validatedForm, $candidat);
                                    $app->addLogs('Enregistrement preinscription compléments', \constantes\Constantes::LOG_INFO, __FILE__);
                                    if($complements>0) {
                                        $app->addLogs('Enregistrement des informations complémentaires', \constantes\Constantes::LOG_INFO, __FILE__);
                                        $formOK++;
                                        $validatedForm->setTable('attachements');

                                        if(!is_null($files) && !empty($files)){
                                            $app->addLogs('Téléchargement des pieces jointes', \constantes\Constantes::LOG_INFO, __FILE__);
                                            $key = "fileToUpload";
                                            for($i=0; $i<sizeof($files); $i++){
                                                $rs = $app->getRoute()->getFunction()->uploadMultiFiles ($app, $validatedForm, $i, $key, $mainfolder, $subfolder);
                                                if($rs==0){
                                                    $uploadOK=0;
                                                    $app->addLogs('Erreur lors du techargement du fichier'.$files[$i], \constantes\Constantes::LOG_ERROR, __FILE__);
                                                } else {
                                                    $formOK++;
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }

                        if($formOK<4){ // Tous les formulaires n'ont pas été validés
                            $app->setAppMessage('warnig', 'Votre préinscription à bien été transmise mais quelques erreurs sont survenues lors du traitement de vos données');
                        }
                        if($formOK>=4 && $uploadOK==0){ //Form OK mais probleme d'upload
                            $app->setAppMessage('warning', 'Votre préinscription à bien été transmise avec quelques problemes survenues lors du téléchargement de vos fichiers');
                        }
                        if($formOK>4 && $uploadOK==1){ //Succès dans le traitement du formulaire
                            $app->setAppMessage('success', 'Votre préinscription à bien été transmise, un mail de confirmation vous à été envoyé');
                        }

                        //Au moins un formulaire à été validé (on envoi le mail d'accusé de réception)
                        if($formOK>0){
                            $validatedForm->setTable('etudes_paiements');
                            $codeEdition = $candidat.rand(145825,999999);
                            if($validatedForm->getRepresentant()!='representant'){
                                $validatedForm->setRepresentantnom($validatedForm->getRepresentant());
                            }
                            $paiement = $app->getRoute()->db_get()->insert_paiement_candidat($validatedForm,$candidat,'Preinscriptions',$codeEdition);
                            //On vérifie si l'utilisateur existe
                            $usr = $app->getRoute()->db_get()->get_member($member);
                            $update_pwd_for_new_user=0;
                            if($usr->count()==0){
                                $member->setActif(0);
                                $usr = $app->getRoute()->db_get()->get_member($member);
                            }
                            //L'utilisateur n'existe pas, on crée en meme temps son profil
                            if($usr->count()==0){
                                $member = new \forms\MemberInscriptionForm();
                                $member->setLogin($validatedForm->getEmail());
                                $member->setNom($validatedForm->getNom());
                                $member->setPrenom($validatedForm->getPrenom());
                                $member->setDateops($app->getRoute()->getFunction()->dateSimple());
                                $member->setPassword($app->getRoute()->getFunction()->generatePassword(uniqid()));
                                $member->setActif(1);
                                $insetedId = $app->getRoute()->db_get()->insert_member($member);
                                if($insetedId==0){
                                    $app->addLogs('Besoin de préinscription, la création du compte utilisateur à échoué', \constantes\Constantes::LOG_DEBUG, __FILE__);
                                    $app->setAppMessage('warning', 'Vos données ont été bien envoyées');
                                } else {
                                    //On initialiser le profil de l'utilisateur
                                    $profil = new \forms\MemberProfilForm();
                                    $profil->setMembre($insetedId);
                                    $profil->setEmail($member->setLogin());
                                    $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                                    //Suite des traiements
                                    $editPwdMember = new \forms\MemberPasswordForm();
                                    $editPwdMember->setMember($insetedId);
                                    $editPwdMember->setDateforget(date('Y-m-d H:i:s'));
                                    $editPwdMember->setToken(sha1('MEM'.$insetedId.$editPwdMember->getDateforget()));
                                    $forgetpwdId = $app->getRoute()->db_get()->save_stat_password($editPwdMember);
                                    if($forgetpwdId>0){
                                        $update_pwd_for_new_user = 1;
                                    }
                                    $app->addLogs('Besoin de préinscription, le compte utilisateur correspondant à été créé pour : '.$insetedId, \constantes\Constantes::LOG_INFO, __FILE__);
                                    $app->setAppMessage('success', 'Votre demande a bien été envoyée et un compte utilisaeur vous a été créé');
                                }
                            } else {
                                $insetedId = $usr->first()->getArray()['mem_ident'];
                                $editPwdMember = new \forms\MemberPasswordForm();
                                $editPwdMember->setMember($insetedId);
                                $fpassword = $app->getRoute()->db_get()->get_stat_password($editPwdMember);
                                if($fpassword->count()>0){
                                    $rs = $fpassword->first()->getObject();
                                    $editPwdMember->setToken($rs->tocken);
                                    $update_pwd_for_new_user = 1;
                                }
                                $app->addLogs('Un utilisateur ayant ce login à été identifié pour cette demande d\'orientation : '.$usr->first()->getArray()['mem_ident'], \constantes\Constantes::LOG_INFO, __FILE__);
                            }

                            //Envoi à l'adminstrateur
                            $confs = $app->InputConfigs()->get('mail');
                            $emailParams['epa_login'] = $confs['EpaLogin'];
                            $emailParams['epa_password'] = $confs['EpaPassword'];
                            $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                            $emailParams['epa_nom_envoi'] = 'Boubane Services';
                            $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                            $emailTemplates['ete_html']= $confs['EpaHtml'];
                            $emailTemplates['ete_objet']= 'Demande de préinscription';
                            $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> L\'utilisteur <b>'.$validatedForm->getPrenom().' '.$validatedForm->getNom().'</b> vient de déposer son dossier de demande de préinscription. </p><p> Veuillez vous connecter à la plateforme en cliquant sur : <a href="'.$app->getLink('admin','espace-admin',array('PParam'=>array('etudes','demandes-preinscriptions'),'RParam'=>array('','',$candidat))).'">Traitement du dossier</a> pour réceptionner le dossier et procéder au traitement<br/>Voici le code d\'édition correspondant à ce dossier : '.$codeEdition.'</p><p>Cordialement<br/>Boubane Services</p>';
                            $confs['DestEmail'] = $confs['EpaDest'];
                            $confs['DestName'] = 'Boubane services';
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande de préinscrption');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->addLogs('Message envoyé à l\'administrateur pour la demande de préinscription', \constantes\Constantes::LOG_INFO, __FILE__);
                            } else {
                                $app->addLogs('Erreur d\'envoi du message à l\'administrateur pour la demande de préinscription', \constantes\Constantes::LOG_ERROR, __FILE__);
                            }

                            //Envoi à l'utilisateur
                            $emailParams = $app->getRoute()->db_get()->get_mail_params($app->InputGets()->get('application'),$app->InputConfigs()->get('mail')['demandePreinscriptionTpl']);
                            $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->InputGets()->get('application'),$app->InputConfigs()->get('mail')['demandePreinscriptionTpl']);
                            $confs = $app->InputConfigs()->get('mail');
                            $contacts = (array)$app->getRoute()->getViews()->FContacts;
                            $datas = $contacts;
                            $confs['DestEmail'] = $validatedForm->getEmail();
                            $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                            $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                            $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                            $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                            $datas['code_dossier'] = $subfolder;
                            $datas['type_dossier'] = 'Demande de préinscription';
                            $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->InputGets()->get('application'),$app->InputGets()->get('operation'))));
                            $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['demandePreinscriptionTpl']);
                            $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                            $objMail = '';
                            $msgMail = '';
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Demande de préinscrption');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->getRoute()->getViews()->pushVar($this->formName, new \forms\EtudesFormPreinscription());
                                $app->addLogs('Mail de confirmation de réception de la demande de préinscription envoyé à l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Votre demande à été envoyée');
                            }
                            else {
                                $app->addLogs('Demande de logement, Echec de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                                $app->setAppMessage('warning', 'Votre demande à été traitée, erreur de transmission de la confirmation');
                            }
                        }
                    }
                }
                
            }
        }
        
        if($app->getRoute()->isViewNameEquals('espace-membre')) {
            $application = $app->InputGets()->get('application');
            $operation = $app->InputGets()->get('operation');
            $xid = $app->InputGets()->get('xid');
            $exFields = array();
            if(is_null($operation) || empty($operation)) {
                $orientation = new \forms\EtudesFormOrientation();
                $bourses = new \forms\EtudesFormBourse();
                $visas = new \forms\EtudesFormVisa();
                $billets = new \forms\EtudesFormBillet();
                $logement = new \forms\EtudesFormLogement();
                $preinscriptions = new \forms\EtudesFormPreinscription();

                $orientation->setEmail($app->getRoute()->getService()->getSessionLogin());
                $bourses->setEmail($app->getRoute()->getService()->getSessionLogin());
                $visas->setEmail($app->getRoute()->getService()->getSessionLogin());
                $billets->setEmail($app->getRoute()->getService()->getSessionLogin());
                $logement->setEmail($app->getRoute()->getService()->getSessionLogin());
                $preinscriptions->setEmail($app->getRoute()->getService()->getSessionLogin());

                $nombre = array();
                $nombre['nbrOrientations'] = $app->getRoute()->db_get()->count($orientation);
                $nombre['nbrLogements'] = $app->getRoute()->db_get()->count($logement);
                $nombre['nbrVisas'] = $app->getRoute()->db_get()->count($visas);
                $nombre['nbrBillets'] = $app->getRoute()->db_get()->count($billets);
                $nombre['nbrBourses'] = $app->getRoute()->db_get()->count($bourses);
                $nombre['nbrPreinscriptions'] = $app->getRoute()->db_get()->count($preinscriptions);
                
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $MProfil = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $display = 29;
                if(sizeof($MProfil)>0){
                    $profil->setMembre($MProfil[0]['mpr_membre']);
                    if(!empty($MProfil[0]['mpr_titre'])) {            $profil->setTitre($MProfil[0]['mpr_titre']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_prenom'])) {            $profil->setPrenom($MProfil[0]['mpr_prenom']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_nom'])) {                $profil->setNom($MProfil[0]['mpr_nom']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_paysorigine'])) {      $profil->setPaysorigine($MProfil[0]['mpr_paysorigine']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_paysresidence'])) {    $profil->setPaysresidence($MProfil[0]['mpr_paysresidence']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_ville'])) {            $profil->setVille($MProfil[0]['mpr_ville']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_adresse'])) {          $profil->setAdresse($MProfil[0]['mpr_adresse']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_email'])) {            $profil->setTitre($MProfil[0]['mpr_email']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_telephone'])) {        $profil->setTelephone($MProfil[0]['mpr_telephone']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_datenaissance'])) {    $profil->setDatenaissance($MProfil[0]['mpr_datenaissance']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_lieunaissance'])) {    $profil->setLieunaissance($MProfil[0]['mpr_lieunaissance']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_papiertype'])) {       $profil->setPapiertype($MProfil[0]['mpr_papiertype']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_papiernumero'])) {     $profil->setPapiernumero($MProfil[0]['mpr_papiernumero']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_papierpays'])) {       $profil->setPapierpays($MProfil[0]['mpr_papierpays']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_papierdebut'])) {      $profil->setPapierdebut($MProfil[0]['mpr_papierdebut']);$display--;                   }
                    if(!empty($MProfil[0]['mpr_papierfin'])) {        $profil->setPapierfin($MProfil[0]['mpr_papierfin']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_passportfin'])) {      $profil->setPassportfin($MProfil[0]['mpr_passportfin']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_bacannee'])) {         $profil->setBacannee($MProfil[0]['mpr_bacannee']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_bacserie'])) {         $profil->setBacserie($MProfil[0]['mpr_bacserie']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_bactentatives'])) {    $profil->setBactentatives($MProfil[0]['mpr_bactentatives']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_dernierdiplome'])) {   $profil->setDernierdiplome($MProfil[0]['mpr_dernierdiplome']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_niveau'])) {           $profil->setNiveau($MProfil[0]['mpr_niveau']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_specialite'])) {       $profil->setSpecialite($MProfil[0]['mpr_specialite']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_diplomeannee'])) {     $profil->setDiplomeannee($MProfil[0]['mpr_diplomeannee']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_diplomepays'])) {      $profil->setDiplomepays($MProfil[0]['mpr_diplomepays']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_diplomeville'])) {     $profil->setDiplomeville($MProfil[0]['mpr_diplomeville']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_diplomedomaine'])) {   $profil->setDiplomedomaine($MProfil[0]['mpr_diplomedomaine']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_diplomeetablissement'])) {       $profil->setDiplomeetablissement($MProfil[0]['mpr_diplomeetablissement']);$display--;                    }
                    if(!empty($MProfil[0]['mpr_activiteactuelle'])) {  $profil->setActiviteactuelle($MProfil[0]['mpr_activiteactuelle']);$display--;                    }
                } 
                $pays = $app->getRoute()->db_get()->get_liste_pays($application);
                $niveaux = $app->getRoute()->db_get()->get_nivaux_etudes();
                $app->getRoute()->getViews()->pushVar('Niveaux', $app->getRoute()->getFunction()->map_array_to_object($niveaux));
                $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
                $app->getRoute()->getViews()->pushVar('Profil', $profil);
                $app->getRoute()->getViews()->pushVar('DisplayProfilForm', $display);
                $app->getRoute()->getViews()->pushVar('Compteur', (object)$nombre);
            }
            if(!is_null($operation) && !empty($operation) && $operation=='profil') {
                $PMembre = new \forms\MemberProfilForm();
                $PMembre->setEmail($app->getRoute()->getService()->getSessionLogin());
                $PMembre->setMembre($app->getRoute()->getService()->getSessionMemberId());
                $Profil = $app->getRoute()->db_get()->get_member_profil_by_id($PMembre);
                $pays = $app->getRoute()->db_get()->get_liste_pays($application);
                $niveaux = $app->getRoute()->db_get()->get_nivaux_etudes();
                if(sizeof($Profil)>0) {
                    $resultat = $Profil[0];
                    $PMembre->setIdent($resultat["mpr_ident"]);
                    $PMembre->setMembre($resultat["mpr_membre"]);
                    $PMembre->setPrenom($resultat["mpr_prenom"]);
                    $PMembre->setNom($resultat["mpr_nom"]);
                    $PMembre->setTitre($resultat["mpr_titre"]);
                    $PMembre->setPaysorigine($resultat["mpr_paysorigine"]);
                    $PMembre->setPaysresidence($resultat["mpr_paysresidence"]);
                    $PMembre->setVille($resultat["mpr_ville"]);
                    $PMembre->setAdresse($resultat["mpr_adresse"]);
                    $PMembre->setEmail($resultat["mpr_email"]);
                    $PMembre->setTelephone($resultat["mpr_telephone"]);
                    $PMembre->setDatenaissance($resultat["mpr_datenaissance"]);
                    $PMembre->setLieunaissance($resultat["mpr_lieunaissance"]);
                    $PMembre->setPapiertype($resultat["mpr_papiertype"]);
                    $PMembre->setPapiernumero($resultat["mpr_papiernumero"]);
                    $PMembre->setPapierpays($resultat["mpr_papierpays"]);
                    $PMembre->setPapierdebut($resultat["mpr_papierdebut"]);
                    $PMembre->setPapierfin($resultat["mpr_papierfin"]);
                    $PMembre->setPassportfin($resultat["mpr_passportfin"]);
                    $PMembre->setBacannee($resultat["mpr_bacannee"]);
                    $PMembre->setBacserie($resultat["mpr_bacserie"]);
                    $PMembre->setBactentatives($resultat["mpr_bactentatives"]);
                    $PMembre->setDernierdiplome($resultat["mpr_dernierdiplome"]);
                    $PMembre->setNiveau($resultat["mpr_niveau"]);
                    $PMembre->setSpecialite($resultat["mpr_specialite"]);
                    $PMembre->setDiplomeannee($resultat["mpr_diplomeannee"]);
                    $PMembre->setDiplomepays($resultat["mpr_diplomepays"]);
                    $PMembre->setDiplomeville($resultat["mpr_diplomeville"]);
                    $PMembre->setDiplomedomaine($resultat["mpr_diplomedomaine"]);
                    $PMembre->setDiplomeetablissement($resultat["mpr_diplomeetablissement"]);
                    $PMembre->setActiviteactuelle($resultat["mpr_activiteactuelle"]);
                }
                $app->getRoute()->getViews()->pushVar('MemberProfilForm', $PMembre);
                $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
                $app->getRoute()->getViews()->pushVar('Niveaux', $app->getRoute()->getFunction()->map_array_to_object($niveaux));
            }
            if(!is_null($operation) && !empty($operation) && $operation=='preinscriptions') {
                $data = array('table'=>'etudes_preinscription_civilite','ident'=>'','email'=>$app->getRoute()->getService()->getSessionLogin(),'telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                $exFields = isset($exFields) ? $exFields : array();
                $resultat = $app->getRoute()->db_get()->get_demande_preinscription((object)$data);
                $preinscription = $app->getRoute()->getFunction()->map_array_to_object($resultat);
                $pays = $app->getRoute()->db_get()->get_liste_pays($application);
                $app->getRoute()->getViews()->pushVar('Preinscriptions', $preinscription);
                $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
                if((int)$xid==0 && sizeof($titre)>0){ $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTitre($titre[0]['titre']); }
                
                $cycles = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_cycles_etudes());
                $niveaux = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_nivaux_etudes());
                
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setEmail($app->getRoute()->getService()->getSessionLogin());
                $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTelephone2($app->getRoute()->getService()->getSessionLogin());
                array_push($exFields, 'email');
                array_push($exFields, 'email2');
                
                if((int)$xid>0 && $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->getIdent() != (int)$xid) {
                    $data = array('table'=>'etudes_preinscription_civilite','ident'=>(int)$xid,'email'=>'','telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                    $resultat = $app->getRoute()->db_get()->get_single_preinscription((object)$data);
                    if(sizeof($resultat)>0){
                        $resultat = $resultat[0];
                        $form = new \forms\EtudesFormPreinscription();
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setIdent($resultat["epc_ident"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTitre($resultat["epc_titre"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setPrenom($resultat["epc_prenom"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNom($resultat["epc_nom"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDatenaissance($resultat["epc_date_naissance"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setLieunaissance($resultat["epc_lieu_naissance"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTelephone1($resultat["epc_telephone1"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTelephone2($resultat["epc_telephone2"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setEmail($resultat["epc_email"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTypepapier($resultat["epc_type_papier"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDatedelivrance($resultat["epc_date_delivrance"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDateexpiration($resultat["epc_date_expiration"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setPays($resultat["epc_pays"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setVille($resultat["epc_ville"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setAdresse($resultat["epc_adresse"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNumero($resultat["epc_numero"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDelivrepar($resultat["epc_delivre_par"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setOrigine($resultat["epc_origine"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDatecreation($resultat["epc_date_creation"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDossier($resultat["epc_dossier"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setPaysdestination($resultat["epd_pays_destination"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setVilledestination($resultat["epd_ville_destination"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setUniversitedestination($resultat["epd_universite_destination"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setPaysdestination2($resultat["epd_pays_destination2"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setVilledestination2($resultat["epd_ville_destination2"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setUniversitedestination2($resultat["epd_universite_destination2"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNiveauetude($resultat["epd_niveau_etude"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setSpecialiteetude($resultat["epd_specialite_etude"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setMultidepots($resultat["epd_multi_depots"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNbrmultidepots($resultat["epd_nbr_multi_depots"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setConclusiondepots($resultat["epd_conclusion_depots"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setAnneebac($resultat["epn_annee_bac"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setSeriebac($resultat["epn_serie_bac"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNombrebac($resultat["epn_nombre_bac"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setAnneedernierdiplome($resultat["epn_annee_dernier_diplome"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNomdiplome($resultat["epn_nom_diplome"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setSpecialitediplome($resultat["epn_specialite_diplome"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setEtablissementdiplome($resultat["epn_etablissement_diplome"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNiveauactuel($resultat["epn_niveau_actuel"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setActiviteactuelle($resultat["epn_activite_actuelle"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDomainediplome($resultat["epn_domaine_diplome"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setPaysdiplome($resultat["epn_pays_diplome"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setVillediplome($resultat["epn_ville_diplome"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDejasouscripteur($resultat["epc_deja_souscripteur"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setSouscripteurannee($resultat["epc_souscripteur_annee"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setSouscripteurpays($resultat["epc_souscripteur_pays"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setBesoinorientation($resultat["epc_besoin_orientation"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setCanalprefere($resultat["epc_canal_prefere"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setGarant($resultat["epc_garant"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setEnquetebs($resultat["epc_enquete_bs"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setConnugracea($resultat["epc_connu_grace_a"]);
                        $represent = empty($resultat["epa_representant_nom"]) ? 'moi' : $resultat["epa_representant_nom"];
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setRepresentant(($represent!='moi'? 'representant' : $represent));
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setRepresentantnom($represent);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setRepresentanttel($resultat["epa_representant_tel"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setParenttel($resultat["epa_parent_tel"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTraite((!empty($resultat["epa_reference"])));
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setReference($resultat["epa_reference"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setApprouver($resultat["epa_approuve"]);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDossier($resultat["epc_dossier"]);
                    }
                }
                
                if(!empty($profilMembre)>0 && (int)$xid==0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setPrenom($ProfilRecord->mpr_prenom);
                        array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNom($ProfilRecord->mpr_nom);
                        array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTitre($ProfilRecord->mpr_titre);
                        array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTelephone1($ProfilRecord->mpr_telephone);
                        array_push($exFields, 'telephone1');
                    }
                    if(!is_null($ProfilRecord->mpr_paysorigine) && !empty($ProfilRecord->mpr_paysorigine)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setOrigine($ProfilRecord->mpr_paysorigine);
                        array_push($exFields, 'origine');
                    }
                    if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setEmail($ProfilRecord->mpr_email);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTelephone2($ProfilRecord->mpr_email);
                        array_push($exFields, 'email');
                        array_push($exFields, 'telephone2');
                    }
                    if(!is_null($ProfilRecord->mpr_datenaissance) && !empty($ProfilRecord->mpr_datenaissance)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDatenaissance($ProfilRecord->mpr_datenaissance);
                        array_push($exFields, 'datenaissance');
                    }
                    if(!is_null($ProfilRecord->mpr_lieunaissance) && !empty($ProfilRecord->mpr_lieunaissance)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setLieunaissance($ProfilRecord->mpr_lieunaissance);
                        array_push($exFields, 'lieunaissance');
                    }
                    if(!is_null($ProfilRecord->mpr_papiertype) && !empty($ProfilRecord->mpr_papiertype)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTypepapier($ProfilRecord->mpr_papiertype);
                        array_push($exFields, 'typepapier');
                    }
                    if(!is_null($ProfilRecord->mpr_papiernumero) && !empty($ProfilRecord->mpr_papiernumero)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNumero($ProfilRecord->mpr_papiernumero);
                        array_push($exFields, 'numero');
                    }
                    if(!is_null($ProfilRecord->mpr_papierpays) && !empty($ProfilRecord->mpr_papierpays)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDelivrepar($ProfilRecord->mpr_papierpays);
                        array_push($exFields, 'delivrepar');
                    }
                    if(!is_null($ProfilRecord->mpr_papierdebut) && !empty($ProfilRecord->mpr_papierdebut)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDatedelivrance($ProfilRecord->mpr_papierdebut);
                        array_push($exFields, 'datedelivrance');
                    }
                    if(!is_null($ProfilRecord->mpr_papierfin) && !empty($ProfilRecord->mpr_papierfin)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDateexpiration($ProfilRecord->mpr_papierfin);
                        array_push($exFields, 'dateexpiration');
                    }
                    if(!is_null($ProfilRecord->mpr_paysresidence) && !empty($ProfilRecord->mpr_paysresidence)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setPays($ProfilRecord->mpr_paysresidence);
                        array_push($exFields, 'pays');
                    }
                    if(!is_null($ProfilRecord->mpr_ville) && !empty($ProfilRecord->mpr_ville)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setVille($ProfilRecord->mpr_ville);
                        array_push($exFields, 'ville');
                    }
                    if(!is_null($ProfilRecord->mpr_adresse) && !empty($ProfilRecord->mpr_adresse)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setAdresse($ProfilRecord->mpr_adresse);
                        array_push($exFields, 'adresse');
                    }
                    if(!is_null($ProfilRecord->mpr_bacannee) && !empty($ProfilRecord->mpr_bacannee)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setAnneebac($ProfilRecord->mpr_bacannee);
                        array_push($exFields, 'anneebac');
                    }
                    if(!is_null($ProfilRecord->mpr_bacserie) && !empty($ProfilRecord->mpr_bacserie)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setSeriebac($ProfilRecord->mpr_bacserie);
                        array_push($exFields, 'seriebac');
                    }
                    if(!is_null($ProfilRecord->mpr_bactentatives) && !empty($ProfilRecord->mpr_bactentatives)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNombrebac($ProfilRecord->mpr_bactentatives);
                        array_push($exFields, 'nombrebac');
                    }
                    if(!is_null($ProfilRecord->mpr_dernierdiplome) && !empty($ProfilRecord->mpr_dernierdiplome)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNomdiplome($ProfilRecord->mpr_dernierdiplome);
                        array_push($exFields, 'nomdiplome');
                    }
                    if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNiveauactuel($ProfilRecord->mpr_niveau);
                        array_push($exFields, 'niveauactuel');
                    }
                    if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setSpecialitediplome($ProfilRecord->mpr_specialite);
                        array_push($exFields, 'specialitediplome');
                    }
                    if(!is_null($ProfilRecord->mpr_diplomeannee) && !empty($ProfilRecord->mpr_diplomeannee)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setAnneedernierdiplome($ProfilRecord->mpr_diplomeannee);
                        array_push($exFields, 'anneedernierdiplome');
                    }
                    if(!is_null($ProfilRecord->mpr_diplomepays) && !empty($ProfilRecord->mpr_diplomepays)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setPaysdiplome($ProfilRecord->mpr_diplomepays);
                        array_push($exFields, 'paysdiplome');
                    }
                    if(!is_null($ProfilRecord->mpr_diplomeville) && !empty($ProfilRecord->mpr_diplomeville)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setVillediplome($ProfilRecord->mpr_diplomeville);
                        array_push($exFields, 'villediplome');
                    }
                    if(!is_null($ProfilRecord->mpr_diplomedomaine) && !empty($ProfilRecord->mpr_diplomedomaine)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDomainediplome($ProfilRecord->mpr_diplomedomaine);
                        array_push($exFields, 'domainediplome');
                    }
                    if(!is_null($ProfilRecord->mpr_diplomeetablissement) && !empty($ProfilRecord->mpr_diplomeetablissement)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setEtablissementdiplome($ProfilRecord->mpr_diplomeetablissement);
                        array_push($exFields, 'etablissementdiplome');
                    }
                    if(!is_null($ProfilRecord->mpr_activiteactuelle) && !empty($ProfilRecord->mpr_activiteactuelle)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setActiviteactuelle($ProfilRecord->mpr_activiteactuelle);
                        array_push($exFields, 'activiteactuelle');
                    }
                }
                
                $onglet = array('civilite'=>0,'etudes'=>0,'destination'=>0,'complements'=>0,'attachements'=>0);
                if(is_null($this->validatedForm) || !($this->validatedForm instanceof \forms\EtudesFormPreinscription)){
                     $onglet['civilite'] = 1;
                }
                //quand un nouvelle enregistrement est entamé, on active l'onglet correspondant à l'etape
                if(!is_null($this->validatedForm) && $this->validatedForm instanceof \forms\EtudesFormPreinscription){
                    if((int)$this->validatedForm->getIdent()>0){
                        foreach ($onglet as $k=>$v){
                            $onglet[$k]=1;
                        }
                    } else {
                        foreach ($onglet as $k=>$v){
                            $onglet[$k]=1;
                            if($k==$this->validatedForm->getOngletActif()){
                                $onglet[$k]=1;
                                break;
                            }
                        }
                    }
                }
                //Pour un nouveau record, on affiche que le premier onglet
                if(is_null($this->validatedForm) && (int)$xid==0){
                    foreach ($onglet as $k=>$v){
                        $onglet[$k]=0;
                        if($k==$app->getRoute()->getViews()->__get('EtudesFormPreinscription')->getOngletActif()){
                            $onglet[$k]=1;
                            break;
                        }
                    }
                }
                //Pour un record, on affiche tous les onglets
                if(is_null($this->validatedForm) && (int)$xid>0){
                    foreach ($onglet as $k=>$v){
                        $onglet[$k]=1;
                    }
                }

                //Identification du pays USA et Canada pour le chargement des conditions 
                $table = 'etudes_conditions';
                $pay = $app->getRoute()->getViews()->EtudesFormPreinscription->getPaysdestination();
                if(!is_null($pay) && (int)$pay>0 && in_array($pay, array(5,14))){
                    $table = 'etudes_conditions_usa';
                }

                $niv = $tmpcode = array();
                foreach ($niveaux as $key=>$value){
                    $niv[$value->niv_cycle][]=$value;
                    array_push($tmpcode, $value->niv_code);
                }
                $nivcode = array();
                foreach ($tmpcode as $k=>$v){
                    $nivcode[$v] = $app->getRoute()->db_get()->get_conditions_etudes($v, $table);
                }
                $app->getRoute()->getViews()->pushVar('Cycles', $cycles);
                $app->getRoute()->getViews()->pushVar('Niveaux', $niv);
                $app->getRoute()->getViews()->pushVar('Conditions', $nivcode);
                $app->getRoute()->getViews()->pushVar('Onglets', $onglet);
                $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            }
            if(!is_null($operation) && !empty($operation) && $operation=='orientations') {
                $data = array('table'=>'etudes_orientations','ident'=>'','email'=>$app->getRoute()->getService()->getSessionLogin(),'telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                $exFields = isset($exFields) ? $exFields : array();
                $resultat = $app->getRoute()->db_get()->get_accueil_orientation((object)$data);
                $orientations = $app->getRoute()->getFunction()->map_array_to_object($resultat);
                $niveaux = $app->getRoute()->db_get()->get_nivaux_etudes();
                $pays = $app->getRoute()->db_get()->get_liste_pays($application);
                $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
                $app->getRoute()->getViews()->pushVar('Niveaux', $app->getRoute()->getFunction()->map_array_to_object($niveaux));
                $app->getRoute()->getViews()->pushVar('Orientations', $orientations);
                if((int)$xid==0 && sizeof($titre)>0){ $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setTitre($titre[0]['titre']); }
                
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setEmail($app->getRoute()->getService()->getSessionLogin());
                $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setEmail2($app->getRoute()->getService()->getSessionLogin());
                array_push($exFields, 'email');
                array_push($exFields, 'email2');
                
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_bacannee) && !empty($ProfilRecord->mpr_bacannee)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setAnneebac($ProfilRecord->mpr_bacannee);
                        array_push($exFields, 'anneebac');
                    }
                    if(!is_null($ProfilRecord->mpr_bacserie) && !empty($ProfilRecord->mpr_bacserie)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setSeriebac($ProfilRecord->mpr_bacserie);
                        array_push($exFields, 'seriebac');
                    }
                    if(!is_null($ProfilRecord->mpr_bactentatives) && !empty($ProfilRecord->mpr_bactentatives)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setNombrebac($ProfilRecord->mpr_bactentatives);
                        array_push($exFields, 'nombrebac');
                    }
                    if(!is_null($ProfilRecord->mpr_dernierdiplome) && !empty($ProfilRecord->mpr_dernierdiplome)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setDiplome($ProfilRecord->mpr_dernierdiplome);
                        array_push($exFields, 'diplome');
                    }
                    if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setNiveau($ProfilRecord->mpr_niveau);
                        array_push($exFields, 'niveau');
                    }
                    if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setSpecialite($ProfilRecord->mpr_specialite);
                        array_push($exFields, 'specialite');
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setNom($ProfilRecord->mpr_nom);
                        array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setPrenom($ProfilRecord->mpr_prenom);
                        array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setTitre($ProfilRecord->mpr_titre);
                        array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setTelephone($ProfilRecord->mpr_telephone);
                        array_push($exFields, 'telephone');
                    }
                    if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setEmail($ProfilRecord->mpr_email);
                        $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setEmail2($ProfilRecord->mpr_email);
                        array_push($exFields, 'email');
                        array_push($exFields, 'email2');
                    }
                }
                if((int)$xid>0) {
                    foreach ($resultat as $k=>$v){
                        if($v['eto_ident']==(int)$xid){
                            $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setIdent((int)$v['eto_ident']);
                            $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setPays($v['eto_pays']);
                            $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setCanal($v['eto_canal']);
                            $app->getRoute()->getViews()->__get('EtudesFormOrientation')->setTraite($v['eto_traite']);
                            break;
                        }
                    }
                }
                $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            }
            if(!is_null($operation) && !empty($operation) && $operation=='visas') {
                $data = array('table'=>'voyages_visas','ident'=>'','email'=>$app->getRoute()->getService()->getSessionLogin(),'telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                $exFields = isset($exFields) ? $exFields : array();
                $resultat = $app->getRoute()->db_get()->get_demande_visa((object)$data);
                $visas = $app->getRoute()->getFunction()->map_array_to_object($resultat);
                $pays = $app->getRoute()->db_get()->get_liste_pays($application);
                $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
                $app->getRoute()->getViews()->pushVar('Visas', $visas);
                if((int)$xid==0 && sizeof($titre)>0){ $app->getRoute()->getViews()->__get('EtudesFormVisa')->setTitre($titre[0]['titre']); }
                
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->getRoute()->getViews()->__get('EtudesFormVisa')->setEmail($app->getRoute()->getService()->getSessionLogin());
                $app->getRoute()->getViews()->__get('EtudesFormVisa')->setEmail2($app->getRoute()->getService()->getSessionLogin());
                array_push($exFields, 'email');
                array_push($exFields, 'email2');
                
                if((int)$xid>0 && $app->getRoute()->getViews()->__get('EtudesFormVisa')->getIdent() != (int)$xid) {
                    foreach ($resultat as $k=>$v){
                        if($v['vov_ident']==(int)$xid){
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setIdent((int)$v['vov_ident']);
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setTitre($v['vov_titre']);
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setExpirationpasseport($v['vov_expiration_passeport']);
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setPasseport((int)$v['vov_passeport']);
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setLogement($v['vov_logement']);
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setPriseencharge($v['vov_prise_encharge']);
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setUniversite($v['vov_universite']);
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setTelephone($v['vov_telephone']);
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setPays($v['vov_pays']);
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setVille($v['vov_ville']);
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setTraite($v['vov_traite']);
                            break;
                        }
                    }
                }
                
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_passportfin) && !empty($ProfilRecord->mpr_passportfin)){
                        $app->getRoute()->getViews()->__get('EtudesFormVisa')->setExpirationpasseport($ProfilRecord->mpr_passportfin);
                        if(!empty($ProfilRecord->mpr_passportfin)){
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setPasseport(1);
                            array_push($exFields, 'passeport');
                            array_push($exFields, 'expirationpasseport');
                        }
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
			$app->getRoute()->getViews()->__get('EtudesFormVisa')->setNom($ProfilRecord->mpr_nom);
			array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setPrenom($ProfilRecord->mpr_prenom);
                            array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setTitre($ProfilRecord->mpr_titre);
                            array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $app->getRoute()->getViews()->__get('EtudesFormVisa')->setTelephone($ProfilRecord->mpr_telephone);
                            array_push($exFields, 'telephone');
                    }
                }
                $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            }
            if(!is_null($operation) && !empty($operation) && $operation=='logements') {
                $data = array('table'=>'etudes_logements','ident'=>'','email'=>$app->getRoute()->getService()->getSessionLogin(),'telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                $exFields = isset($exFields) ? $exFields : array();
                $resultat = $app->getRoute()->db_get()->get_demande_logement((object)$data);
                $logements = $app->getRoute()->getFunction()->map_array_to_object($resultat);
                $niveaux = $app->getRoute()->db_get()->get_nivaux_etudes();
                $pays = $app->getRoute()->db_get()->get_liste_pays($application);
                $app->getRoute()->getViews()->pushVar('Logements', $logements);
                $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
                $app->getRoute()->getViews()->pushVar('Niveaux', $app->getRoute()->getFunction()->map_array_to_object($niveaux));
                if((int)$xid==0 && sizeof($titre)>0){ $app->getRoute()->getViews()->__get('EtudesFormLogement')->setTitre($titre[0]['titre']); }
                
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->getRoute()->getViews()->__get('EtudesFormLogement')->setEmail($app->getRoute()->getService()->getSessionLogin());
                $app->getRoute()->getViews()->__get('EtudesFormLogement')->setEmail2($app->getRoute()->getService()->getSessionLogin());
                array_push($exFields, 'email');
                array_push($exFields, 'email2');
                if((int)$xid>0 && $app->getRoute()->getViews()->__get('EtudesFormLogement')->getIdent() != (int)$xid) {
                    foreach ($resultat as $k=>$v){
                        if($v['etl_ident']==(int)$xid){
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setIdent((int)$v['etl_ident']);
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setTitre($v['etl_titre']);
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setUniversite($v['etl_universite']);
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setNiveau($v['etl_niveau']);
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setTelephone($v['etl_telephone']);
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setPays($v['etl_pays']);
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setVille($v['etl_ville']);
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setTraite($v['etl_traite']);
                            break;
                        }
                    }
                }
               if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
			$app->getRoute()->getViews()->__get('EtudesFormLogement')->setNom($ProfilRecord->mpr_nom);
			array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setPrenom($ProfilRecord->mpr_prenom);
                            array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setTitre($ProfilRecord->mpr_titre);
                            array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setTelephone($ProfilRecord->mpr_telephone);
                            array_push($exFields, 'telephone');
                    }
                    if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                            $app->getRoute()->getViews()->__get('EtudesFormLogement')->setNiveau($ProfilRecord->mpr_niveau);
                            array_push($exFields, 'niveau');
                    }
                }
                $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            }
            if(!is_null($operation) && !empty($operation) && $operation=='billets') {
                $data = array('table'=>'voyages_billets','ident'=>'','email'=>$app->getRoute()->getService()->getSessionLogin(),'telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                $exFields = isset($exFields) ? $exFields : array();
                $resultat = $app->getRoute()->db_get()->get_demande_billet((object)$data);
                $billets = $app->getRoute()->getFunction()->map_array_to_object($resultat);
                $pays = $app->getRoute()->db_get()->get_liste_pays($application);
                $compagnies = $app->getRoute()->db_get()->get_compagnies();
                $app->getRoute()->getViews()->pushVar('Billets', $billets);
                $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
                $app->getRoute()->getViews()->pushVar('Compagnies', $app->getRoute()->getFunction()->map_array_to_object($compagnies));
                if((int)$xid==0 && sizeof($titre)>0){ $app->getRoute()->getViews()->__get('EtudesFormBillet')->setTitre($titre[0]['titre']); }
                
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->getRoute()->getViews()->__get('EtudesFormBillet')->setEmail($app->getRoute()->getService()->getSessionLogin());
                $app->getRoute()->getViews()->__get('EtudesFormBillet')->setEmail2($app->getRoute()->getService()->getSessionLogin());
                array_push($exFields, 'email');
                array_push($exFields, 'email2');
                if((int)$xid>0 && $app->getRoute()->getViews()->__get('EtudesFormBillet')->getIdent() != (int)$xid) {
                    foreach ($resultat as $k=>$v){
                        if($v['vob_ident']==(int)$xid){
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setIdent((int)$v['vob_ident']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setTitre($v['vob_titre']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setDatevoyage($v['vob_date_voyage']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setDateretour($v['vob_date_retour']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setEscale($v['vob_escale']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setAccueil($v['vob_accueil']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setCompagnies($v['vob_compagnie']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setTypevoyage($v['vob_type_voyage']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setAssurance($v['vob_assurance']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setVisitemedicale($v['vob_visite_medicale']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setTelephone($v['vob_telephone']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setPays($v['vob_pays']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setVille($v['vob_ville']);
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setTraite($v['vob_traite']);
                            break;
                        }
                    }
                }
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
			$app->getRoute()->getViews()->__get('EtudesFormBillet')->setNom($ProfilRecord->mpr_nom);
			array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setPrenom($ProfilRecord->mpr_prenom);
                            array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setTitre($ProfilRecord->mpr_titre);
                            array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $app->getRoute()->getViews()->__get('EtudesFormBillet')->setTelephone($ProfilRecord->mpr_telephone);
                            array_push($exFields, 'telephone');
                    }
                }
                $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            }
            if(!is_null($operation) && !empty($operation) && $operation=='bourses') {
                $data = array('table'=>'etudes_bourses','ident'=>'','email'=>$app->getRoute()->getService()->getSessionLogin(),'telephone'=>'','numero'=>'','operation'=>'','reference'=>'','dossier'=>'');
                $exFields = isset($exFields) ? $exFields : array();
                $resultat = $app->getRoute()->db_get()->get_demande_bourse((object)$data);
                $bourses = $app->getRoute()->getFunction()->map_array_to_object($resultat);
                $niveaux = $app->getRoute()->db_get()->get_nivaux_etudes();
                $pays = $app->getRoute()->db_get()->get_liste_pays($application);
                $app->getRoute()->getViews()->pushVar('Bourses', $bourses);
                $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
                $app->getRoute()->getViews()->pushVar('Niveaux', $app->getRoute()->getFunction()->map_array_to_object($niveaux));
                if((int)$xid==0 && sizeof($titre)>0){ $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTitre($titre[0]['titre']); }
                
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->getRoute()->getViews()->__get('EtudesFormBourse')->setEmail($app->getRoute()->getService()->getSessionLogin());
                $app->getRoute()->getViews()->__get('EtudesFormBourse')->setEmail2($app->getRoute()->getService()->getSessionLogin());
                array_push($exFields, 'email');
                array_push($exFields, 'email2');
                if((int)$xid>0 && $app->getRoute()->getViews()->__get('EtudesFormBourse')->getIdent() != (int)$xid) {
                    foreach ($resultat as $k=>$v){
                        if($v['etb_ident']==(int)$xid){
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setIdent((int)$v['etb_ident']);
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTitre($v['etb_titre']);
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setUniversite($v['etb_universite']);
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setNiveau($v['etb_niveau']);
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTelephone($v['etb_telephone']);
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setPays($v['etb_pays']);
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setVille($v['etb_ville']);
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setSpecialite($v['etb_specialite']);
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTypebourse($v['etb_type_bourse']);
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTraite($v['etb_traite']);
                            break;
                        }
                    }
                }
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
			$app->getRoute()->getViews()->__get('EtudesFormBourse')->setNom($ProfilRecord->mpr_nom);
			array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setPrenom($ProfilRecord->mpr_prenom);
                            array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTitre($ProfilRecord->mpr_titre);
                            array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTelephone($ProfilRecord->mpr_telephone);
                            array_push($exFields, 'telephone');
                    }
                    if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTelephone($ProfilRecord->mpr_niveau);
                            array_push($exFields, 'niveau');
                    }
                    if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){
                            $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTelephone($ProfilRecord->mpr_specialite);
                            array_push($exFields, 'specialite');
                    }
                }
                $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            }
        }
        
        $app->getRoute()->getViews()->pushVar('Bredcrum', $bredcrum);
    }
}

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
class Authenticator extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        $app->getRoute()->getViews()->pushVar('Filter', '');
        $searchForm = new \forms\ImmobiliersSearchForm();
        $app->getRoute()->getViews()->pushVar('currentForm',$searchForm);
        $app->getRoute()->getViews()->pushVar('annonceForm',new \forms\ImmobiliersFormAnnonce());
        if(!is_null($this->validatedForm)) {
            $validatedForm = $this->validatedForm;
            if($validatedForm instanceof \forms\MemberUserForm) {
                $initPwd = $validatedForm->getPassword();
                $validatedForm->setPassword($app->getRoute()->getFunction()->generatePassword($validatedForm->getPassword()));
                //L'utilisateur n'existe pas
                $usr = $app->getRoute()->db_get()->get_member($validatedForm);
                if($usr->count()==0){
                    $validatedForm->getValidator()->addError('erreur', 'Login ou mot de passe incorrectes');
                    //S'agit-il d'un compte non encore activé
                    $validatedForm->setActif(0);
                    $usr = $app->getRoute()->db_get()->get_member($validatedForm);
                    if($usr->count()>0){
                        $validatedForm->getValidator()->addError('erreur', 'votre compte est innactif, vous devez cliquer sur le lien qui vous à été envoyé par mail lors de votre inscription pour l\'activer');
                    }
                    //On remet le mot de passe saisie
                    $validatedForm->setPassword($initPwd);
                }
                else{
                    $user = $usr->first()->getObject();
                    $app->getRoute()->getService()->openMemberSession($user);
                    if(!is_null($app->getRoute()->getService()->getSessionId())){
                        $adminForm = new \forms\MemberAdminForm();
                        $adminForm->setMember($user->mem_ident);
                        $admin = $app->getRoute()->db_get()->get_admin($adminForm);
                        if($admin->count()>0) {
                            $app->getRoute()->getService()->isAdministrator($user->mem_ident);
                            $app->InputSessions()->set('isAdmin',true);
                            if($app->InputSessions()->get('isAdmin')){
                                $app->addLogs('Profil administrateur détecté pour l\'utilisateur connecté');
                            }
                        }
                        //Création du repertoire de travail
                        if (!is_dir($uploadFolder = $app->InputConfigs()->get('directories')['uploads'].'/MEM'.$user->mem_ident)) {
                            mkdir($uploadFolder = $app->InputConfigs()->get('directories')['uploads'].'MEM'.$user->mem_ident, 0777, true);
                        }
                        $conStat = new \forms\Stat_connexionForm();
                        $conStat->setDatecon($_SESSION['Member']['aliveDate']->format('Y-m-d H:i:s'));
                        //$conStat->setDatecon(date('Y-m-d H:i:s'));
                        $conStat->setMember($user->mem_ident);
                        $conStat->setIdsession($app->getRoute()->getService()->getSessionId());
                        $inserted = $app->getRoute()->db_get()->save_stat_connexion($conStat);
                        $app->getRoute()->getViews()->pushVar($this->formName, new \forms\MemberUserForm());
                        $app->addLogs('Ouverture de session utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                        $appli = $app->InputGets()->get('application')=='membre' ? '' : $app->InputGets()->get('application');
                        $app->setRedirectUri($app->getLink('membre','espace-membre',array('PParam'=>array($appli))));
                        $app->setRedirectStatus(true);
                    }
                    else{
                        $app->addLogs('Rejet utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                        $app->setAppMessage('warning', 'Echec lors de l\'ouverture de la session, merci de recommencer plus tard');
                    }
                }
            }
            if($validatedForm instanceof \forms\MemberAdminForm) {
                if((int)$app->getRoute()->getService()->getSessionMemberId()==0 || !$app->InputSessions()->get('isAdmin')){
                    $validatedForm->getValidator()->addError('Erreur', 'Vous n\'êtes pas autorisez à acceder à cette page');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())==0){
                    $validatedForm->setMember($app->getRoute()->getService()->getSessionMemberId());
                    $validatedForm->setPassword(sha1($validatedForm->getPassword()));
                    $adm = $app->getRoute()->db_get()->get_single_admin($validatedForm);
                    if($adm->count()==0){
                        $app->setAppMessage('danger', 'Il existent des erreur dans le formulaire');
                        $validatedForm->getValidator()->addError('Erreur', 'Vous n\'êtes pas autorisez à acceder à cette page');
                    } else {
                        if($app->getRoute()->getService()->openAdminSession($app->getRoute()->getService()->getSessionMemberId())){
                            $application = $this->inputGet->get('application');
                            $app->setRedirectUri($app->getLink('admin','espace-admin'));
                            $app->setRedirectStatus(true);
                        } else {
                           $app->setAppMessage('danger', 'Une erreur est survenus, votre session administrateur ne peut être activé'); 
                        }
                    }
                }
            }
            if($validatedForm instanceof \forms\MemberPasswordForm) {
                $member = new \forms\MemberUserForm();
                $member->setLogin($validatedForm->getEmail());
                $usr = $app->getRoute()->db_get()->get_member($member);
                $app->getRoute()->getViews()->pushVar('uriError',false);
                if(sizeof($validatedForm->getValidator()->getErrors())==0){
                    if($usr->count()==0){
                        $validatedForm->getValidator()->addError('erreur', 'cette adresse email est inconnue');
                        $member->setActif(0);
                        $usr = $app->getRoute()->db_get()->get_member($member);
                        if($usr->count()>0){
                            $validatedForm->getValidator()->addError('erreur', 'votre compte est innactif, vous devez l\'activer en cliqueant sur le lien qui vous à été envoyé par mail lors de votre inscription');
                        }
                    }
                    else {
                        $user = $usr->first()->getObject();
                        $varEmailParams = '';
                        $varEmailTemplates = '';
                        $sendMail=true;
                        
                        //Change password
                        if(!is_null($validatedForm->getPasswd1()) && !empty($validatedForm->getPasswd1()) && $validatedForm->getPasswd1() != \constantes\Constantes::fAKEPWD){
                            $code = $app->InputGets()->get('activation');
                            $ident = $app->InputGets()->get('ident');
                            
                            if($user->mem_ident != $ident){
                                $validatedForm->getValidator()->addError('erreur', 'Nous avons détecté une incohérence dans les données de votre profil');
                                $sendMail = false;
                            }
                            
                            $updateStatPassword = new \forms\MemberPasswordForm();
                            $updateStatPassword->setMember($ident);
                            $updateStatPassword->setToken($code);
                            $passwordRs = $app->getRoute()->db_get()->get_stat_password($updateStatPassword);
                            if($passwordRs->count()==0){
                                $validatedForm->getValidator()->addError('erreur', 'Vos références ne pointent pas vers aucune demande valide de modification de mot de passe');
                                $sendMail = false;
                            }
                            else {
                                $resultat = $passwordRs->first()->getObject();
                                $updateStatPassword->setDateforget(null);
                                $updateStatPassword->setIdent($resultat->ident);
                                $updateStatPassword->setDateactive(date('Y-m-d H:i:s'));
                                $updateStatPassword->setToken(null);
                                $passwordRs = $app->getRoute()->db_get()->update_stat_password($updateStatPassword);
                                if($passwordRs==0){
                                    $validatedForm->getValidator()->addError('erreur', 'certaines mises à jours n\'ont pas abouties, merci de réessayer plus tard.');
                                    $sendMail = false;
                                }
                            }
                           
                            $changeMemberPwd = new \forms\MemberInscriptionForm();
                            $changeMemberPwd->setIdent($user->mem_ident);
                            $changeMemberPwd->setPassword($app->getRoute()->getFunction()->generatePassword($validatedForm->getPasswd1()));
                            $update = $app->getRoute()->db_get()->update_member($changeMemberPwd);
                            
                            if($update>0){
                                $varEmailParams = 'updatepasswordTpl';
                                $varEmailTemplates = 'updatepasswordTpl';
                                //Création du repertoire de travail
                                if (!is_dir($uploadFolder = $app->InputConfigs()->get('directories')['uploads'].'/MEM'.$user->mem_ident)) {
                                    mkdir($uploadFolder = $app->InputConfigs()->get('directories')['uploads'].'MEM'.$user->mem_ident, 0777, true);
                                }
                            }
                            else {
                                $validatedForm->getValidator()->addError('erreur', 'Une erreur est survenue, la mise à jour n\'a pas été effectuée');
                                $sendMail = false;
                            }
                        }
                        else {
                            $validatedForm->setMember($user->mem_ident);
                            $validatedForm->setDateforget(date('Y-m-d H:i:s'));
                            $validatedForm->setToken(sha1('MEM'.$user->mem_ident.$validatedForm->getDateforget()));
                            $forgetpwd = $app->getRoute()->db_get()->save_stat_password($validatedForm);
                            if($forgetpwd>0){
                                $varEmailParams = 'forgetpasswordTpl';
                                $varEmailTemplates = 'forgetpasswordTpl';
                                $app->setAppMessage('success', 'Votre mot de passe à été mis à jour, vous pouvez maintenant vous connecter à l\'espace membre');
                            }
                            else {
                                $validatedForm->getValidator()->addError('erreur', 'la demande n\'a pas été adressée');
                                $app->setAppMessage('danger', 'la mise à jour du mot de passe à échoué, veuillez recommencer');
                                $sendMail = false;
                            }
                        }
                        if($sendMail) {
                            $emailParams = $app->getRoute()->db_get()->get_mail_params('all',$app->InputConfigs()->get('mail')[$varEmailParams]);
                            $emailTemplates = $app->getRoute()->db_get()->get_mail_templates('all',$app->InputConfigs()->get('mail')[$varEmailTemplates]);
                            if(sizeof($emailParams)>0 && sizeof($emailTemplates)>0){
                                $confs = $app->InputConfigs()->get('mail');
                                $contacts = (array)$app->getRoute()->getViews()->FContacts;
                                $datas = $contacts;
                                $confs['DestEmail'] = $user->mem_email;
                                $datas['nom_user'] = $confs['DestName'] = $user->mem_prenom.' '.$user->mem_nom;
                                $datas['var_app'] = ucfirst($app->InputGets()->get('application'));
                                $datas['var_activation'] = $validatedForm->getToken();
                                $datas['var_ident'] = $user->mem_ident;
                                $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                                $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($datas['var_app'])));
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
                                    $app->setRedirectUri($app->getLink('authentification','acces-membres',array('PParam'=>array($app->InputGets()->get('application')))));
                                    $app->setRedirectStatus(true);
                                }
                            }
                        }
                    }
                }
            }
            if($validatedForm instanceof \forms\MemberDysfonctionnementForm) {
                $inserted = $app->getRoute()->db_get()->save_dysfonctionnement($validatedForm);
                if($inserted>0){
                    $app->setRedirectUri($app->getLink($app->InputGets()->get('application'),'home'));
                    $app->setRedirectStatus(true);
                }
                else {
                    $validatedForm->getValidator()->addError('Erreur', 'Une erreur est survenue veuillez réessayer plutard');
                }
            }
            if($validatedForm instanceof \forms\MemberInscriptionForm) {
                $validatedForm->setPassword($app->getRoute()->getFunction()->generatePassword($validatedForm->getPasswd1()));
                $member = new \forms\MemberUserForm();
                $member->setLogin($validatedForm->getLogin());
                if(sizeof($validatedForm->getValidator()->getErrors())==0) {
                    $usr = $app->getRoute()->db_get()->get_member($member);
                    if($usr->count()==0){
                        $member->setActif(0);
                        $usr = $app->getRoute()->db_get()->get_member($member);
                    }
                    $validatedForm->getValidator()->addError('utilisateur déja connu', 'Cet utilisateur existe déja !');
                    $app->setAppMessage('danger', 'Il existe des erreurs dans vos données !');
                    if($usr->count()== 0){
                        $validatedForm->setDateops($app->getRoute()->getFunction()->dateSimple());
                        $insetedId = $app->getRoute()->db_get()->insert_member($validatedForm);
                        $app->setAppMessage('danger', 'Une erreur est survenue, le traitement a été arrété !');
                        if($insetedId>0){
                            //On initialiser le profil de l'utilisateur
                            $profil = new \forms\MemberProfilForm();
                            $profil->setMembre($insetedId);
                            $profil->setEmail($validatedForm->getLogin());
                            $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                            // Génération du code d'activation
                            $updateMember = new \forms\MemberInscriptionForm();
                            $updateMember->setIdent($insetedId);
                            $updateMember->setCodeactivation(sha1('MEM'.$insetedId));
                            $emailParams = $app->getRoute()->db_get()->get_mail_params('all',$app->InputConfigs()->get('mail')['inscriptionTpl']);
                            $emailTemplates = $app->getRoute()->db_get()->get_mail_templates('all',$app->InputConfigs()->get('mail')['inscriptionTpl']);
                            if(sizeof($emailParams)>0 && sizeof($emailTemplates)>0 && $updateMember->getIdent()>0){
                                $update = $app->getRoute()->db_get()->update_member($updateMember);
                                $confs = $app->InputConfigs()->get('mail');
                                $contacts = (array)$app->getRoute()->getViews()->FContacts;
                                $datas = $contacts;
                                $confs['DestEmail'] = $validatedForm->getLogin();
                                $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                                $datas['var_app'] = ucfirst($app->InputGets()->get('application'));
                                $datas['var_activation'] = $updateMember->getCodeactivation();
                                $datas['var_ident'] = $updateMember->getIdent();
                                $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                                $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                                $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['inscriptionTpl']);
                                $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                                $app->setAppMessage('danger', 'Une erreur est survenue lors de l\'envoi du mail');
                                $objMail = '';
                                $msgMail = '';
                                if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                    $SMail = new \forms\Stat_mails();
                                    $SMail->setOperation('Authentification : Inscription membre');
                                    $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                    $SMail->setEmailDest($confs['DestEmail']);
                                    $SMail->setEmailObjet($objMail);
                                    $SMail->setEmailContenu($msgMail);
                                    $SMail->setEmailCopie('');
                                    $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                    $app->getRoute()->getViews()->pushVar($this->formName, new \forms\MemberInscriptionForm());
                                    $app->setAppMessage('success', 'Merci pour votre inscription, le lien d\'activation vous a été envoyé par mail');
                                    $app->addLogs('Enregistrement d\'un nouveau membre', \constantes\Constantes::LOG_INFO, __FILE__);
                                }
                            }
                        }
                    }
                } else {
                    $app->setAppMessage('danger', 'Il existe des erreurs dans votre formulaire, veuillez renseigner tous les champs');
                }
            }
        }
        else {
            if($app->getRoute()->isViewNameEquals(\constantes\Constantes::DECONNECTION)){
                $app->addLogs('Lancement du controleur applicatif de deconnexion ', \constantes\Constantes::LOG_INFO, __FILE__);
                if(!is_null($app->getRoute()->getService()->getSessionId())){
                    $stat = $app->getRoute()->db_get()->get_stat_connexion($app->InputSessions());
                    if(!is_null($stat)){
                        $update = $app->getRoute()->db_get()->update_stat_connexion($app->InputSessions());
                        if($update>0){
                            $app->addLogs('Deconnection normale de l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                        }
                        session_destroy();
                        $app->setRedirectUri($app->getLink($app->InputGets()->get('application'),'home'));
                        $app->setRedirectStatus(true);
                    }
                }
            }
            if($app->getRoute()->isViewNameEquals(\constantes\Constantes::ACTIVATION)){
                $app->addLogs('Lancement du controleur activation compte ', \constantes\Constantes::LOG_INFO, __FILE__);
                $application = $app->InputGets()->get('application');
                $code = $app->InputGets()->get('activation');
                $ident = $app->InputGets()->get('ident');
                if(!empty($code) && !empty($ident) && $code==sha1('MEM'.$ident)){
                    $member = new \forms\MemberUserForm();
                    $member->setIdent($ident);
                    $member->setActif(0);
                    $usr = $app->getRoute()->db_get()->get_member($member);
                    if($usr->count()>0){
                        $user = $usr->first()->getObject();
                        if($user->mem_code_activation==$code){
                            $activeMember = new \forms\MemberInscriptionForm();
                            $activeMember->setIdent($user->mem_ident);
                            $activeMember->setActif(1);
                            $usr = $app->getRoute()->db_get()->update_member($activeMember);
                            $app->setRedirectUri($app->getLink('authentification','acces-membres',array('PParam'=>array($application))));
                            $app->setRedirectStatus(true);
                        }
                    } 
                    else {
                        //Compte deja active
                        $member->setActif(1);
                        $usr = $app->getRoute()->db_get()->get_member($member);
                        if($usr->count()>0){
                            $app->setRedirectUri($app->getLink('authentification','acces-membres',array('PParam'=>array($application))));
                            $app->setRedirectStatus(true);
                        }
                    }
                }
            }
            if($app->getRoute()->isViewNameEquals(\constantes\Constantes::FORGETPASSWORD)){
                $app->getRoute()->getViews()->pushVar('uriError',false);
            }
            if($app->getRoute()->isViewNameEquals(\constantes\Constantes::NEWPASSWORD)){
                $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
                $application = $app->InputGets()->get('application');
                $code = $app->InputGets()->get('activation');
                $ident = $app->InputGets()->get('ident');
                $app->getRoute()->getViews()->pushVar('uriError',true);
                if(!empty($code) && !empty($ident)){
                    $request = new \forms\MemberPasswordForm();
                    $request->setMember($ident);
                    $request->setToken($code);
                    $fpassword = $app->getRoute()->db_get()->get_stat_password($request);
                    if($fpassword->count()>0){
                        $rs = $fpassword->first()->getObject();
                        if($code==sha1('MEM'.$ident.$rs->dateforget) && $rs->dateactive == \constantes\Constantes::DEFAULTDATE){
                            $usrForm = new \forms\MemberUserForm();
                            $usrForm->setIdent($request->getMember());
                            $membre = $app->getRoute()->db_get()->get_member($usrForm)->first()->getObject();
                            $request->setEmail($membre->mem_email);
                            $app->getRoute()->getViews()->pushVar('MemberPasswordForm',$request);
                            $app->getRoute()->getViews()->pushVar('uriError',false);
                        }
                        else {
                            $error = new \forms\MemberDysfonctionnementForm();
                            $error->setDys_message('Code de vérification invalide ou modification déja effectuée');
                            $app->getRoute()->getViews()->pushVar('MemberDysfonctionnementForm',$error);
                        }
                    }
                    else {
                        $error = new \forms\MemberDysfonctionnementForm();
                        $error->setDys_message('Code de vérification invalide pour ce compte');
                        $app->getRoute()->getViews()->pushVar('MemberDysfonctionnementForm',$error);
                    }
                }
            }
        }
    }    
}

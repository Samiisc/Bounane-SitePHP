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
class Etudes extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__); 
        
        if(!is_null($this->inputGet->get('pays'))){
            $app->getRoute()->getViews()->pushVar('pays', $this->inputGet->get('pays'));
        }
        
        if(!is_null($this->validatedForm)) {
            $validatedForm = $this->validatedForm;
            $exFields = array();
            $activated = false;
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
                    if($usr->count()>0){
                        $app->setAppMessage('warning', 'Attention, un compte portant ce login/email existe déjà');
                        $validatedForm->getValidator()->addError('Erreur', 'Cet utilisateur existe déja !');
                    }
                    else{
                        $validatedForm->setDateops($app->getRoute()->getFunction()->dateSimple());
                        $insetedId = $app->getRoute()->db_get()->insert_member($validatedForm);
                        if($insetedId>0){
                            //On initialiser le profil de l'utilisateur
                            $profil = new \forms\MemberProfilForm();
                            $profil->setMembre($insetedId);
                            $profil->setEmail($validatedForm->getLogin());
                            $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                            //Suite des traiements
                            $updateMember = new \forms\MemberInscriptionForm();
                            $updateMember->setIdent($insetedId);
                            $updateMember->setCodeactivation(sha1($app->InputConfigs()->get('configs')['codeDossier'].'-'.$insetedId));
                            $emailParams = $app->getRoute()->db_get()->get_mail_params('all',$app->InputConfigs()->get('mail')['inscriptionTpl']);
                            $emailTemplates = $app->getRoute()->db_get()->get_mail_templates('all',$app->InputConfigs()->get('mail')['inscriptionTpl']);
                            if(sizeof($emailParams)>0 && sizeof($emailTemplates)>0 && $updateMember->getIdent()>0){
                                $update = $app->getRoute()->db_get()->update_member($updateMember);
                                $confs = $app->InputConfigs()->get('mail');
                                $contacts = (array)$app->getRoute()->getViews()->FContacts;
                                $datas = $contacts;
                                $confs['DestEmail'] = $validatedForm->getLogin();
                                $datas['nom_user'] = $confs['DestName'] = $validatedForm->getNom();
                                $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                                $datas['var_activation'] = $updateMember->getCodeactivation();
                                $datas['var_ident'] = $updateMember->getIdent();
                                $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                                $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                                $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['inscriptionTpl']);
                                $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                                $objMail = '';
                                $msgMail = '';
                                if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                    $SMail = new \forms\Stat_mails();
                                    $SMail->setOperation('Authentification : Instciption utilisateur');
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
                                else {
                                    $app->setAppMessage('danger', 'Erreur survenue lors de l\'envoi du mail');
                                }
                            }
                        }
                        else {
                            $app->setAppMessage('danger', 'Une erreur est survenue, le traitement a été arrété !');
                        }
                    }
                }
                else{
                    $app->getRoute()->getViews()->pushVar($this->formName, $validatedForm);
                }
            }
            if($validatedForm instanceof \forms\EtudesFormBillet) {
                $member = new \forms\MemberUserForm();
                $member->setLogin($validatedForm->getEmail());
                $profilMembre = array();
                if(is_null($app->InputPosts()->get('antispam')) || trim($app->InputPosts()->get('antispam'))=='' && (int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->getValidator()->addError('antispam', 'controle antispam invalide');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==0) {
                    $app->setAppMessage('danger', 'Il y a des erreurs dans votre votre formulaire, veuillez corriger !');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==1){
                    $validatedForm->cleanErrors();
                    $app->getRoute()->getViews()->pushVar($this->formName, $validatedForm);
                }
                if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($app->InputPosts()->get('emailFiltre'))){
                    $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                }
                if(!empty($app->InputPosts()->get('emailFiltre')) || (!is_null($validatedForm->getEmail()) && !empty($validatedForm->getEmail()))){
                    $profil = new \forms\MemberProfilForm();
                    $email = $app->InputPosts()->get('emailFiltre');
                    if(empty($email)){
                        $email = $validatedForm->getEmail();
                        $app->InputPosts()->set('emailFiltre',$email);
                    }
                    if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($email)){
                        $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                    }
                    $profil->setEmail($email);
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    if(sizeof($profilMembre)>0){
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                            $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                            array_push($exFields, 'prenom');
                        }
                        if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                            $validatedForm->setNom($ProfilRecord->mpr_nom);
                            array_push($exFields, 'nom');
                        }
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                                $validatedForm->setTitre($ProfilRecord->mpr_titre);
                                array_push($exFields, 'titre');
                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                                $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                                array_push($exFields, 'telephone');
                        }
                        if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                            $validatedForm->setEmail($ProfilRecord->mpr_email);
                            $validatedForm->setEmail2($ProfilRecord->mpr_email);
                            array_push($exFields, 'email');
                            array_push($exFields, 'email2');
                        }
                        $activated = false;
                    }
                }
                if((int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->cleanErrors();
                    $validatedForm->validate();
                }
                
                $data = array('table'=>'voyages_billets','ident'=>'','email'=>$validatedForm->getEmail(),'telephone'=>$validatedForm->getTelephone(),'operation'=>'','reference'=>'','dossier'=>'');
                $records = $app->getRoute()->db_get()->get_demande_billet((object)$data);
                if(sizeof($records)>0 && is_null($app->getRoute()->getService()->getSessionLogin())){
                    $app->setAppMessage('danger', 'Votre compte existe déja, connectez-vous dans l\'espace membre');
                    $validatedForm->getValidator()->addError('Erreur', 'Sur la base de vos informations, un compte membre existe déjà pour vous, veuillez vous connecter à votre espace membre pour réaliser l\'opération <a href="'.$app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName(),'billets'))).'">Accéder à mon espace membre</a>');
                }
                
                if(sizeof($validatedForm->getValidator()->getErrors())==0 && (int)$app->InputPosts()->get('filtre')==0) {
                    
                    //On détermine le meme genre que la personne avait saisi auparavant
                    /*$profil = new \forms\MemberProfilForm();
                    $profil->setEmail($validatedForm->getEmail());
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    
                    if(sizeof($profilMembre)>0) {
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $validatedForm->setTitre($ProfilRecord->mpr_titre);
                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                        }
                    }*/
                    
                    $inserted = $app->getRoute()->db_get()->insert_demande_billet($validatedForm);
                    $formOK=0;
                    $uploadOK=1;
                    if($inserted>0) {
                        $app->setAppMessage('success', 'Votre demande de billet d\\\'avion a bien été envoyée');
                        $formOK++;
                        //On vérifie si l'utilisateur existe
                        $usr = $app->getRoute()->db_get()->get_member($member);
                        $update_pwd_for_new_user=0;
                        if($usr->count()==0){
                            $member->setActif(0);
                            $usr = $app->getRoute()->db_get()->get_member($member);
                        }
                        
                        //Enregistrement des stats
                        $antispam = new \forms\Stat_antispam();
                        $antispam->setForm(str_replace('\\', '\\\\', \forms\EtudesFormBillet::class));
                        $antispam->setRoute($app->getRoute()->getRouteName());
                        $antispam->setVue($app->getRoute()->getViewName());
                        $antispam->setAntispam($app->InputPosts()->get('antispam'));
                        $antispam->setIdfk($inserted);
                        $client=filter_input(INPUT_SERVER, 'HTTP_X_REAL_IP') == '' ? NULL : filter_input(INPUT_SERVER, 'HTTP_X_REAL_IP');
                        $antispam->setIpuser($client);
                        $app->getRoute()->db_get()->save_antispam($antispam);
                        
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
                                $app->addLogs('demande de billet, la création du compte utilisateur à échoué', \constantes\Constantes::LOG_DEBUG, __FILE__);
                                $app->setAppMessage('warning', 'Vos données ont été bien envoyées avec quelques problémes mineurs');
                            } 
                            else {
                                //On initialise le profil de l'utilisateur
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($insetedId);
                                $profil->setEmail($validatedForm->getEmail());
                                $profil->setTitre($validatedForm->getTitre());
                                $profil->setPrenom($validatedForm->getPrenom());
                                $profil->setNom($validatedForm->getNom());
                                $profil->setTelephone($validatedForm->getTelephone());
                                $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                                //Activation des comptes
                                $editPwdMember = new \forms\MemberPasswordForm();
                                $editPwdMember->setMember($insetedId);
                                $editPwdMember->setDateforget(date('Y-m-d H:i:s'));
                                $editPwdMember->setToken(sha1('MEM'.$insetedId.$editPwdMember->getDateforget()));
                                $forgetpwdId = $app->getRoute()->db_get()->save_stat_password($editPwdMember);
                                if($forgetpwdId>0){
                                    $update_pwd_for_new_user = 1;
                                }
                                $app->addLogs('demande de billet, le compte utilisateur correspondant à été créé pour : '.$insetedId, \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Votre demande a bien été envoyée, un compte utilisaeur vous a été attribué');
                            }
                        } 
                        else {
                            //On modifie le profil de l'utilisateur
                            if(sizeof($profilMembre)>0) {
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($usr->first()->getArray()['mem_ident']);
                                $profil->setEmail($validatedForm->getEmail());
                                if(is_null($ProfilRecord->mpr_titre) || empty($ProfilRecord->mpr_titre)){
                                    $profil->setTitre($validatedForm->getTitre());
                                }
                                if(is_null($ProfilRecord->mpr_prenom) || empty($ProfilRecord->mpr_prenom)){
                                    $profil->setPrenom($validatedForm->getPrenom());
                                }
                                if(is_null($ProfilRecord->mpr_nom) || empty($ProfilRecord->mpr_nom)){
                                    $profil->setNom($validatedForm->getNom());
                                }
                                if(is_null($ProfilRecord->mpr_telephone) || empty($ProfilRecord->mpr_telephone)){
                                    $profil->setTelephone($validatedForm->getTelephone());
                                }
                                $updateProfil = $app->getRoute()->db_get()->update_member_profil($profil);
                            }

                            $insetedId = $usr->first()->getArray()['mem_ident'];
                            $editPwdMember = new \forms\MemberPasswordForm();
                            $editPwdMember->setMember($insetedId);
                            $fpassword = $app->getRoute()->db_get()->get_stat_password($editPwdMember);
                            if($fpassword->count()>0){
                                    $rs = $fpassword->first()->getObject();
                                    $editPwdMember->setToken($rs->tocken);
                                    $update_pwd_for_new_user = 1;
                            }
                            $app->addLogs('Un utilisateur ayant ce login à été identifié pour cette demande de billet : '.$usr->first()->getArray()['mem_ident'], \constantes\Constantes::LOG_INFO, __FILE__);
                        }

                        //Telechargement des images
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
                        //Activate password force update for new accounts
                        if($update_pwd_for_new_user==1){
                            $datas['var_activation'] = $editPwdMember->getToken();
                            $datas['var_ident'] = $editPwdMember->getMember();
                            $datas['update_pwd']=true;
                        }
                        $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                        $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                        $datas['code_dossier'] = $subfolder;
                        $datas['type_dossier'] = 'Demande de billet d\'avion';
                        $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName())));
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
                            $app->setAppMessage('success', 'Votre demande à été bien recue, un mail de confirmation vous a été envoyé');
                        }
                        else {
                            $app->addLogs('Demande de billet, Echec de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                            $app->setAppMessage('warning', 'Votre demande à été bien recue, mais il y a eu des erreurs lors de la transmission du mail de confirmation');
                        }
                    }
                    //Form OK mais probleme d'upload
                    if($formOK>1 && $uploadOK==0){ 
                        $app->setAppMessage('warning', 'La demande à été envoyée mais tous les fichiers n\'ont pas été téléchargés');
                    }
                    //Succès dans le traitement du formulaire
                    if($formOK>1 && $uploadOK==1){ 
                        $app->setAppMessage('success', 'Votre demande à bien été transmise, nous vous contacterons');
                    }
                    
                }
            }
            if($validatedForm instanceof \forms\EtudesFormVisa) {
                $member = new \forms\MemberUserForm();
                $member->setLogin($validatedForm->getEmail());
                $profilMembre = array();
                if(is_null($app->InputPosts()->get('antispam')) || trim($app->InputPosts()->get('antispam'))=='' && (int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->getValidator()->addError('antispam', 'controle antispam invalide');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==0) {
                    $app->setAppMessage('danger', 'Il y a des erreurs dans votre votre formulaire, veuillez corriger !');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==1){
                    $validatedForm->cleanErrors();
                    $app->getRoute()->getViews()->pushVar($this->formName, $validatedForm);
                }
                if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($app->InputPosts()->get('emailFiltre'))){
                    $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                }
                if(!empty($app->InputPosts()->get('emailFiltre')) || (!is_null($validatedForm->getEmail()) && !empty($validatedForm->getEmail()))){
                    $profil = new \forms\MemberProfilForm();
                    $email = $app->InputPosts()->get('emailFiltre');
                    if(empty($email)){
                        $email = $validatedForm->getEmail();
                        $app->InputPosts()->set('emailFiltre',$email);
                    }
                    if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($email)){
                        $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                    }
                    $profil->setEmail($email);
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    if(sizeof($profilMembre)>0){
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                            $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                            array_push($exFields, 'prenom');
                        }
                        if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                            $validatedForm->setNom($ProfilRecord->mpr_nom);
                            array_push($exFields, 'nom');
                        }
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $validatedForm->setTitre($ProfilRecord->mpr_titre);
                            array_push($exFields, 'titre');
                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                            array_push($exFields, 'telephone');
                        }
                        if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                            $validatedForm->setEmail($ProfilRecord->mpr_email);
                            $validatedForm->setEmail2($ProfilRecord->mpr_email);
                            array_push($exFields, 'email');
                            array_push($exFields, 'email2');
                        }
                        if(!is_null($ProfilRecord->mpr_passportfin) && !empty($ProfilRecord->mpr_passportfin)){
                            $validatedForm->setExpirationpasseport($ProfilRecord->mpr_passportfin);
                        }
                        $activated = false;
                    }
                }
                if((int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->cleanErrors();
                    $validatedForm->validate();
                }
                $data = array('table'=>'voyages_visas','ident'=>'','email'=>$validatedForm->getEmail(),'telephone'=>$validatedForm->getTelephone(),'operation'=>'','reference'=>'','dossier'=>'');
                $records = $app->getRoute()->db_get()->get_demande_visa((object)$data);
                if(sizeof($records)>0 && is_null($app->getRoute()->getService()->getSessionLogin())){
                    $app->setAppMessage('danger', 'Votre compte existe déja, connectez-vous dans l\'espace membre');
                    $validatedForm->getValidator()->addError('Erreur', 'Sur la base de vos informations, un compte membre existe déjà pour vous, veuillez vous connecter à votre espace membre pour réaliser l\'opération <a href="'.$app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName(),'visas'))).'">Accéder à mon espace membre</a>');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())==0 && (int)$app->InputPosts()->get('filtre')==0) {
                    //On détermine le meme genre que la personne avait saisi auparavant
                    /*$profil = new \forms\MemberProfilForm();
                    $profil->setEmail($validatedForm->getEmail());
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    
                    if(sizeof($profilMembre)>0) {
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $validatedForm->setTitre($ProfilRecord->mpr_titre);
                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                        }
                        if(!is_null($ProfilRecord->mpr_passportfin) && !empty($ProfilRecord->mpr_passportfin)){
                            $validatedForm->setExpirationpasseport($ProfilRecord->mpr_passportfin);
                        }
                    }*/
                    
                    $inserted = $app->getRoute()->db_get()->insert_demande_visa($validatedForm);
                    $formOK=0;
                    $uploadOK=1;
                    if($inserted>0) {
                        $app->setAppMessage('success', 'Votre demande de visa a bien été envoyée');
                        $formOK++;
                        //On vérifie si l'utilisateur existe
                        $usr = $app->getRoute()->db_get()->get_member($member);
                        $update_pwd_for_new_user=0;
                        if($usr->count()==0){
                            $member->setActif(0);
                            $usr = $app->getRoute()->db_get()->get_member($member);
                        }
                        
                        //Enregistrement des stats
                        $antispam = new \forms\Stat_antispam();
                        $antispam->setForm(str_replace('\\', '\\\\', \forms\EtudesFormVisa::class));
                        $antispam->setRoute($app->getRoute()->getRouteName());
                        $antispam->setVue($app->getRoute()->getViewName());
                        $antispam->setAntispam($app->InputPosts()->get('antispam'));
                        $antispam->setIdfk($inserted);
                        $client=filter_input(INPUT_SERVER, 'HTTP_X_REAL_IP') == '' ? NULL : filter_input(INPUT_SERVER, 'HTTP_X_REAL_IP');
                        $antispam->setIpuser($client);
                        $app->getRoute()->db_get()->save_antispam($antispam);
                        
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
                                $app->addLogs('Demande de visa, la création du compte utilisateur à échoué', \constantes\Constantes::LOG_DEBUG, __FILE__);
                                $app->setAppMessage('warning', 'Vos données ont été bien envoyées avec quelques problémes mineurs');
                            } else {
                                //On initialise le profil de l'utilisateur
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($insetedId);
                                $profil->setEmail($validatedForm->getEmail());
                                $profil->setTitre($validatedForm->getTitre());
                                $profil->setPrenom($validatedForm->getPrenom());
                                $profil->setNom($validatedForm->getNom());
                                $profil->setTelephone($validatedForm->getTelephone());
                                $profil->setPassportfin($validatedForm->getExpirationpasseport());
                                $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                                //Activation des comptes
                                $editPwdMember = new \forms\MemberPasswordForm();
                                $editPwdMember->setMember($insetedId);
                                $editPwdMember->setDateforget(date('Y-m-d H:i:s'));
                                $editPwdMember->setToken(sha1('MEM'.$insetedId.$editPwdMember->getDateforget()));
                                $forgetpwdId = $app->getRoute()->db_get()->save_stat_password($editPwdMember);
                                if($forgetpwdId>0){
                                        $update_pwd_for_new_user = 1;
                                }
                                $app->addLogs('Demande de visa, le compte utilisateur correspondant à été créé pour : '.$insetedId, \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Votre demande a bien été envoyée, un compte utilisaeur vous a été attribué');
                            }
                        } 
                        else {
                            //On modifie le profil de l'utilisateur
                            if(sizeof($profilMembre)>0) {
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($usr->first()->getArray()['mem_ident']);
                                $profil->setEmail($validatedForm->getEmail());
                                if(is_null($ProfilRecord->mpr_titre) || empty($ProfilRecord->mpr_titre)){
                                    $profil->setTitre($validatedForm->getTitre());
                                }
                                if(is_null($ProfilRecord->mpr_prenom) || empty($ProfilRecord->mpr_prenom)){
                                    $profil->setPrenom($validatedForm->getPrenom());
                                }
                                if(is_null($ProfilRecord->mpr_nom) || empty($ProfilRecord->mpr_nom)){
                                    $profil->setNom($validatedForm->getNom());
                                }
                                if(is_null($ProfilRecord->mpr_telephone) || empty($ProfilRecord->mpr_telephone)){
                                    $profil->setTelephone($validatedForm->getTelephone());
                                }
                                if(is_null($ProfilRecord->mpr_passportfin) || empty($ProfilRecord->mpr_passportfin)){
                                    $profil->setPassportfin($validatedForm->getExpirationpasseport());
                                }
                                $updateProfil = $app->getRoute()->db_get()->update_member_profil($profil);
                            }
                            $insetedId = $usr->first()->getArray()['mem_ident'];
                            $editPwdMember = new \forms\MemberPasswordForm();
                            $editPwdMember->setMember($insetedId);
                            $fpassword = $app->getRoute()->db_get()->get_stat_password($editPwdMember);
                            if($fpassword->count()>0){
                                $rs = $fpassword->first()->getObject();
                                $editPwdMember->setToken($rs->tocken);
                                $update_pwd_for_new_user = 1;
                            }
                            $app->addLogs('Un utilisateur ayant ce login à été identifié pour cette demande de visa : '.$usr->first()->getArray()['mem_ident'], \constantes\Constantes::LOG_INFO, __FILE__);
                        }
                        
                        //Telechargement des images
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
                        $emailParams = $app->getRoute()->db_get()->get_mail_params($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['demandeVisaEtudeTpl']);
                        $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['demandeVisaEtudeTpl']);
                        $confs = $app->InputConfigs()->get('mail');
                        $contacts = (array)$app->getRoute()->getViews()->FContacts;
                        $datas = $contacts;
                        $confs['DestEmail'] = $validatedForm->getEmail();
                        $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                        $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                        //Activate password force update for new accounts
                        if($update_pwd_for_new_user==1){
                            $datas['var_activation'] = $editPwdMember->getToken();
                            $datas['var_ident'] = $editPwdMember->getMember();
                            $datas['update_pwd']=true;
                        }
                        $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                        $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                        $datas['code_dossier'] = $subfolder;
                        $datas['type_dossier'] = 'Demande de visa';
                        $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName())));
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
                            $app->setAppMessage('success', 'Votre demande à été bien recue, un mail de confirmation vous a été envoyé');
                        }
                        else {
                            $app->addLogs('Demande de visa, Echec de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                            $app->setAppMessage('warning', 'Votre demande à été bien recue, mais il y a eu des erreurs lors de la transmission du mail de confirmation');
                        }
                    }
                    
                    if($formOK>1 && $uploadOK==0){ //Form OK mais probleme d'upload
                        $app->setAppMessage('warning', 'La demande à été envoyée mais tous les fichiers n\'ont pas été téléchargés');
                    }
                    if($formOK>1 && $uploadOK==1){ //Succès dans le traitement du formulaire
                        $app->setAppMessage('success', 'Votre demande à bien été transmise, un de nos conseillers vous contactera');
                    }
                }
            }
            if($validatedForm instanceof \forms\EtudesFormLogement) {
                $member = new \forms\MemberUserForm();
                $member->setLogin($validatedForm->getEmail());
                $profilMembre = array();
                if(is_null($app->InputPosts()->get('antispam')) || trim($app->InputPosts()->get('antispam'))=='' && (int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->getValidator()->addError('antispam', 'controle antispam invalide');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==0) {
                    $app->setAppMessage('danger', 'Il y a des erreurs dans votre votre formulaire, veuillez corriger !');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==1){
                    $validatedForm->cleanErrors();
                    $app->getRoute()->getViews()->pushVar($this->formName, $validatedForm);
                }
                if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($app->InputPosts()->get('emailFiltre'))){
                    $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                }
                if(!empty($app->InputPosts()->get('emailFiltre')) || (!is_null($validatedForm->getEmail()) && !empty($validatedForm->getEmail()))){
                    $profil = new \forms\MemberProfilForm();
                    $email = $app->InputPosts()->get('emailFiltre');
                    if(empty($email)){
                        $email = $validatedForm->getEmail();
                        $app->InputPosts()->set('emailFiltre',$email);
                    }
                    if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($email)){
                        $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                    }
                    $profil->setEmail($email);
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    if(sizeof($profilMembre)>0){
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                            $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                            array_push($exFields, 'prenom');
                        }
                        if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                            $validatedForm->setNom($ProfilRecord->mpr_nom);
                            array_push($exFields, 'nom');
                        }
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $validatedForm->setTitre($ProfilRecord->mpr_titre);
                            array_push($exFields, 'titre');
                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                            array_push($exFields, 'telephone');
                        }
                        if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                            $validatedForm->setEmail($ProfilRecord->mpr_email);
                            $validatedForm->setEmail2($ProfilRecord->mpr_email);
                            array_push($exFields, 'email');
                            array_push($exFields, 'email2');
                        }
                        if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                            $validatedForm->setNiveau($ProfilRecord->mpr_niveau);
                            array_push($exFields, 'niveau');
                        }
                        $activated = false;
                    }
                }
                if((int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->cleanErrors();
                    $validatedForm->validate();
                }

                $data = array('table'=>'etudes_logements','ident'=>'','email'=>$validatedForm->getEmail(),'telephone'=>$validatedForm->getTelephone(),'operation'=>'','reference'=>'','dossier'=>'');
                $records = $app->getRoute()->db_get()->get_demande_logement((object)$data);
                if(sizeof($records)>0 && is_null($app->getRoute()->getService()->getSessionLogin())){
                    $app->setAppMessage('danger', 'Votre compte existe déja, connectez-vous dans l\'espace membre');
                    $validatedForm->getValidator()->addError('Erreur', 'Sur la base de vos informations, un compte membre existe déjà pour vous, veuillez vous connecter à votre espace membre pour réaliser l\'opération <a href="'.$app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName(),'logements'))).'">Accéder à mon espace membre</a>');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())==0 && (int)$app->InputPosts()->get('filtre')==0) {
                    //On détermine le meme genre que la personne avait saisi auparavant
                    /*$profil = new \forms\MemberProfilForm();
                    $profil->setEmail($validatedForm->getEmail());
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    
                    if(sizeof($profilMembre)>0) {
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $validatedForm->setTitre($ProfilRecord->mpr_titre);
                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                        }
                        if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                            $validatedForm->setNiveau($ProfilRecord->mpr_niveau);
                        }
                    }*/

                    $inserted = $app->getRoute()->db_get()->insert_demande_logement($validatedForm);
                    $formOK=0;
                    $uploadOK=1;
                    if($inserted>0) {
                        $app->setAppMessage('success', 'Votre demande de logement a bien été envoyée');
                        $formOK++;
                        //On vérifie si l'utilisateur existe
                        $usr = $app->getRoute()->db_get()->get_member($member);
                        $update_pwd_for_new_user=0;
                        if($usr->count()==0){
                            $member->setActif(0);
                            $usr = $app->getRoute()->db_get()->get_member($member);
                        }
                        
                        //Enregistrement des stats
                        $antispam = new \forms\Stat_antispam();
                        $antispam->setForm(str_replace('\\', '\\\\', \forms\EtudesFormLogement::class));
                        $antispam->setRoute($app->getRoute()->getRouteName());
                        $antispam->setVue($app->getRoute()->getViewName());
                        $antispam->setAntispam($app->InputPosts()->get('antispam'));
                        $antispam->setIdfk($inserted);
                        $client=filter_input(INPUT_SERVER, 'HTTP_X_REAL_IP') == '' ? NULL : filter_input(INPUT_SERVER, 'HTTP_X_REAL_IP');
                        $antispam->setIpuser($client);
                        $app->getRoute()->db_get()->save_antispam($antispam);
                        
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
                                $app->addLogs('Demande de logement, la création du compte utilisateur à échoué', \constantes\Constantes::LOG_DEBUG, __FILE__);
                                $app->setAppMessage('warning', 'Vos données ont été bien envoyées avec quelques problémes mineurs');
                            } else {
                                //On initialise le profil de l'utilisateur
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($insetedId);
                                $profil->setEmail($validatedForm->getEmail());
                                $profil->setPrenom($validatedForm->getPrenom());
                                $profil->setNom($validatedForm->getNom());
                                $profil->setTitre($validatedForm->getTitre());
                                $profil->setTelephone($validatedForm->getTelephone());
                                $profil->setNiveau($validatedForm->getNiveau());
                                $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                                //Activation des comptes   
                                $editPwdMember = new \forms\MemberPasswordForm();
                                $editPwdMember->setMember($insetedId);
                                $editPwdMember->setDateforget(date('Y-m-d H:i:s'));
                                $editPwdMember->setToken(sha1('MEM'.$insetedId.$editPwdMember->getDateforget()));
                                $forgetpwdId = $app->getRoute()->db_get()->save_stat_password($editPwdMember);
                                if($forgetpwdId>0){
                                        $update_pwd_for_new_user = 1;
                                }
                                $app->addLogs('Demande de logement, le compte utilisateur correspondant à été créé pour : '.$insetedId, \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Votre demande a bien été envoyée, un compte utilisaeur vous a été attribué');
                            }
                        } 
                        else {
                            //On modifie le profil de l'utilisateur
                            if(sizeof($profilMembre)>0) {
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($usr->first()->getArray()['mem_ident']);
                                $profil->setEmail($validatedForm->getEmail());
                                if(is_null($ProfilRecord->mpr_prenom) || empty($ProfilRecord->mpr_prenom)){
                                    $profil->setPrenom($validatedForm->getPrenom());
                                }
                                if(is_null($ProfilRecord->mpr_nom) || empty($ProfilRecord->mpr_nom)){
                                    $profil->setNom($validatedForm->getNom());
                                }
                                if(is_null($ProfilRecord->mpr_titre) || empty($ProfilRecord->mpr_titre)){
                                    $profil->setTitre($validatedForm->getTitre());
                                }
                                if(is_null($ProfilRecord->mpr_telephone) || empty($ProfilRecord->mpr_telephone)){
                                    $profil->setTelephone($validatedForm->getTelephone());
                                }
                                if(is_null($ProfilRecord->mpr_niveau) || empty($ProfilRecord->mpr_niveau)){
                                    $profil->setNiveau($validatedForm->getNiveau());
                                }
                                $updateProfil = $app->getRoute()->db_get()->update_member_profil($profil);
                            }
                            $insetedId = $usr->first()->getArray()['mem_ident'];
                            $editPwdMember = new \forms\MemberPasswordForm();
                            $editPwdMember->setMember($insetedId);
                            $fpassword = $app->getRoute()->db_get()->get_stat_password($editPwdMember);
                            if($fpassword->count()>0){
                                $rs = $fpassword->first()->getObject();
                                $editPwdMember->setToken($rs->tocken);
                                $update_pwd_for_new_user = 1;
                            }
                            $app->addLogs('Un utilisateur ayant ce login à été identifié pour cette demande de logement : '.$usr->first()->getArray()['mem_ident'], \constantes\Constantes::LOG_INFO, __FILE__);
                        }
                        
                        //Telechargement des images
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
                        
                        //Envoi à l'adminstrateur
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
                        $emailParams = $app->getRoute()->db_get()->get_mail_params($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['demandeLogementEtudeTpl']);
                        $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['demandeLogementEtudeTpl']);
                        $confs = $app->InputConfigs()->get('mail');
                        $contacts = (array)$app->getRoute()->getViews()->FContacts;
                        $datas = $contacts;
                        $confs['DestEmail'] = $validatedForm->getEmail();
                        $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                        $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                        //Activate password force update for new accounts
                        if($update_pwd_for_new_user==1){
                            $datas['var_activation'] = $editPwdMember->getToken();
                            $datas['var_ident'] = $editPwdMember->getMember();
                            $datas['update_pwd']=true;
                        }
                        $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                        $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                        $datas['code_dossier'] = $subfolder;
                        $datas['type_dossier'] = 'Demande de logement';
                        $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName())));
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
                            $app->setAppMessage('success', 'Votre demande à été bien recue, un mail de confirmation vous a été envoyé');
                        }
                        else {
                            $app->addLogs('Demande de logement, Echec de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                            $app->setAppMessage('warning', 'Votre demande à été bien recue, mais il y a eu des erreurs lors de la transmission du mail de confirmation');
                        }
                    }
                    
                    if($formOK>1 && $uploadOK==0){ //Form OK mais probleme d'upload
                        $app->setAppMessage('warning', 'La demande à été envoyée mais tous les fichiers n\'ont pas été téléchargés');
                    }
                    if($formOK>1 && $uploadOK==1){ //Succès dans le traitement du formulaire
                        $app->setAppMessage('success', 'Votre demande à bien été transmise, un de nos conseillers vous contactera');
                    }
                }
            }
            if($validatedForm instanceof \forms\EtudesFormBourse) {
                $member = new \forms\MemberUserForm();
                $member->setLogin($validatedForm->getEmail());
                $profilMembre = array();
                if(is_null($app->InputPosts()->get('antispam')) || trim($app->InputPosts()->get('antispam'))=='' && (int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->getValidator()->addError('antispam', 'controle antispam invalide');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==0) {
                    $app->setAppMessage('danger', 'Il y a des erreurs dans votre votre formulaire, veuillez corriger !');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==1){
                    $validatedForm->cleanErrors();
                    $app->getRoute()->getViews()->pushVar($this->formName, $validatedForm);
                }
                if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($app->InputPosts()->get('emailFiltre'))){
                    $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                }
                if(!empty($app->InputPosts()->get('emailFiltre')) || (!is_null($validatedForm->getEmail()) && !empty($validatedForm->getEmail()))){
                    $profil = new \forms\MemberProfilForm();
                    $email = $app->InputPosts()->get('emailFiltre');
                    if(empty($email)){
                        $email = $validatedForm->getEmail();
                        $app->InputPosts()->set('emailFiltre',$email);
                    }
                    if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($email)){
                        $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                    }
                    $profil->setEmail($email);
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    if(sizeof($profilMembre)>0){
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                            $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                            array_push($exFields, 'prenom');
                        }
                        if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                            $validatedForm->setNom($ProfilRecord->mpr_nom);
                            array_push($exFields, 'nom');
                        }
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $validatedForm->setTitre($ProfilRecord->mpr_titre);
                            array_push($exFields, 'titre');
                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                            array_push($exFields, 'telephone');
                        }
                        if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                            $validatedForm->setEmail($ProfilRecord->mpr_email);
                            $validatedForm->setEmail2($ProfilRecord->mpr_email);
                            array_push($exFields, 'email');
                            array_push($exFields, 'email2');
                        }
                        if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                            $validatedForm->setNiveau($ProfilRecord->mpr_niveau);
                            array_push($exFields, 'niveau');
                        }
                        if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){
                            $validatedForm->setSpecialite($ProfilRecord->mpr_specialite);
                            array_push($exFields, 'specialite');
                        }
                        $activated = false;
                    }
                }
                if((int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->cleanErrors();
                    $validatedForm->validate();
                }
                
                $data = array('table'=>'etudes_bourses','ident'=>'','email'=>$validatedForm->getEmail(),'telephone'=>$validatedForm->getTelephone(),'operation'=>'','reference'=>'','dossier'=>'');
                $records = $app->getRoute()->db_get()->get_demande_bourse((object)$data);
                if(sizeof($records)>0 && is_null($app->getRoute()->getService()->getSessionLogin())){
                    $app->setAppMessage('danger', 'Votre compte existe déja, connectez-vous dans l\'espace membre');
                    $validatedForm->getValidator()->addError('Erreur', 'Sur la base de vos informations, un compte membre existe déjà pour vous, veuillez vous connecter à votre espace membre pour réaliser l\'opération <a href="'.$app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName(),'bourses'))).'">Accéder à mon espace membre</a>');
                }
                
                if(sizeof($validatedForm->getValidator()->getErrors())==0 && (int)$app->InputPosts()->get('filtre')==0) {
                    //On détermine le meme genre que la personne avait saisi auparavant
                    /*$profil = new \forms\MemberProfilForm();
                    $profil->setEmail($validatedForm->getEmail());
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    //$titre = $app->getRoute()->db_get()->get_titre_titre($validatedForm->getEmail());
                    
                    if(sizeof($profilMembre)>0) {
			$ProfilRecord = (object)$profilMembre[0];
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
                    }*/
                
                    $inserted = $app->getRoute()->db_get()->insert_demande_bourse($validatedForm);
                    $formOK=0;
                    $uploadOK=1;
                    if($inserted>0) {
                        $app->setAppMessage('success', 'Votre demande de bourses et aides a bien été envoyée');
                        $formOK++;
                        //On vérifie si l'utilisateur existe
                        $usr = $app->getRoute()->db_get()->get_member($member);
                        $update_pwd_for_new_user=0;
                        if($usr->count()==0){
                            $member->setActif(0);
                            $usr = $app->getRoute()->db_get()->get_member($member);
                        }
                        
                        //Enregistrement des stats
                        $antispam = new \forms\Stat_antispam();
                        $antispam->setForm(str_replace('\\', '\\\\', \forms\EtudesFormBourse::class));
                        $antispam->setRoute($app->getRoute()->getRouteName());
                        $antispam->setVue($app->getRoute()->getViewName());
                        $antispam->setAntispam($app->InputPosts()->get('antispam'));
                        $antispam->setIdfk($inserted);
                        $client=filter_input(INPUT_SERVER, 'HTTP_X_REAL_IP') == '' ? NULL : filter_input(INPUT_SERVER, 'HTTP_X_REAL_IP');
                        $antispam->setIpuser($client);
                        $app->getRoute()->db_get()->save_antispam($antispam);
                        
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
                                $app->addLogs('Demande de bourses et aides, la création du compte utilisateur à échoué', \constantes\Constantes::LOG_DEBUG, __FILE__);
                                $app->setAppMessage('warning', 'Vos données ont été bien envoyées avec quelques problémes mineurs');
                            } else {
                                //On initialise le profil de l'utilisateur
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($insetedId);
                                $profil->setEmail($validatedForm->getEmail());
                                $profil->setPrenom($validatedForm->getPrenom());
                                $profil->setNom($validatedForm->getNom());
                                $profil->setTitre($validatedForm->getTitre());
                                $profil->setTelephone($validatedForm->getTelephone());
                                $profil->setNiveau($validatedForm->getNiveau());
                                $profil->setSpecialite($validatedForm->getSpecialite());
                                $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                                //Activation des comptes
                                $editPwdMember = new \forms\MemberPasswordForm();
                                $editPwdMember->setMember($insetedId);
                                $editPwdMember->setDateforget(date('Y-m-d H:i:s'));
                                $editPwdMember->setToken(sha1('MEM'.$insetedId.$editPwdMember->getDateforget()));
                                $forgetpwdId = $app->getRoute()->db_get()->save_stat_password($editPwdMember);
                                if($forgetpwdId>0){
                                        $update_pwd_for_new_user = 1;
                                }
                                $app->addLogs('Demande de logement, le compte utilisateur correspondant à été créé pour : '.$insetedId, \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Votre demande a bien été envoyée, un compte utilisaeur vous a été attribué');
                            }
                        } 
                        else {
                            //On modifie le profil de l'utilisateur
                            if(sizeof($profilMembre)>0) {
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($usr->first()->getArray()['mem_ident']);
                                $profil->setEmail($validatedForm->getEmail());
                                if(is_null($ProfilRecord->mpr_titre) || empty($ProfilRecord->mpr_titre)){
                                    $profil->setTitre($validatedForm->getTitre());
                                }
                                if(is_null($ProfilRecord->mpr_prenom) || empty($ProfilRecord->mpr_prenom)){
                                    $profil->setPrenom($validatedForm->getPrenom());
                                }
                                if(is_null($ProfilRecord->mpr_nom) || empty($ProfilRecord->mpr_nom)){
                                    $profil->setNom($validatedForm->getNom());
                                }
                                if(is_null($ProfilRecord->mpr_telephone) || empty($ProfilRecord->mpr_telephone)){
                                    $profil->setTelephone($validatedForm->getTelephone());
                                }
                                if(is_null($ProfilRecord->mpr_niveau) || empty($ProfilRecord->mpr_niveau)){
                                    $profil->setNiveau($validatedForm->getNiveau());
                                }
                                if(is_null($ProfilRecord->mpr_specialite) || empty($ProfilRecord->mpr_specialite)){
                                    $profil->setSpecialite($validatedForm->getSpecialite());
                                }
                                $updateProfil = $app->getRoute()->db_get()->update_member_profil($profil);
                            }
                            $insetedId = $usr->first()->getArray()['mem_ident'];
                            $editPwdMember = new \forms\MemberPasswordForm();
                            $editPwdMember->setMember($insetedId);
                            $fpassword = $app->getRoute()->db_get()->get_stat_password($editPwdMember);
                            if($fpassword->count()>0){
                                $rs = $fpassword->first()->getObject();
                                $editPwdMember->setToken($rs->tocken);
                                $update_pwd_for_new_user = 1;
                            }
                            $app->addLogs('Un utilisateur ayant ce login à été identifié pour cette demande de bourses et aides : '.$usr->first()->getArray()['mem_ident'], \constantes\Constantes::LOG_INFO, __FILE__);
                        }
                        
                        //Telechargement des images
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
                        $emailParams = $app->getRoute()->db_get()->get_mail_params($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['demandeBourseEtudeTpl']);
                        $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['demandeBourseEtudeTpl']);
                        $confs = $app->InputConfigs()->get('mail');
                        $contacts = (array)$app->getRoute()->getViews()->FContacts;
                        $datas = $contacts;
                        $confs['DestEmail'] = $validatedForm->getEmail();
                        $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                        $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                        //Activate password force update for new accounts
                        if($update_pwd_for_new_user==1){
                                $datas['var_activation'] = $editPwdMember->getToken();
                                $datas['var_ident'] = $editPwdMember->getMember();
                                $datas['update_pwd']=true;
                        }
                        $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                        $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                        $datas['code_dossier'] = $subfolder;
                        $datas['type_dossier'] = 'Demande de bourses & aides';
                        $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName())));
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
                            $app->setAppMessage('success', 'Votre demande à été bien recue, un mail de confirmation vous a été envoyé');
                        }
                        else {
                            $app->addLogs('Demande de bourses et aides, Echec de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                            $app->setAppMessage('warning', 'Votre demande à été bien recue, mais il y a eu des erreurs lors de la transmission du mail de confirmation');
                        }
                    }
                    
                    if($formOK>1 && $uploadOK==0){ //Form OK mais probleme d'upload
                        $app->setAppMessage('warning', 'La demande à été envoyée mais tous les fichiers n\'ont pas été téléchargés');
                    }
                    if($formOK>1 && $uploadOK==1){ //Succès dans le traitement du formulaire
                        $app->setAppMessage('success', 'Votre demande à bien été transmise, un de nos conseillers vous contactera');
                    }
                }
            }
            if($validatedForm instanceof \forms\EtudesFormOrientation) {
                $member = new \forms\MemberUserForm();
                $member->setLogin($validatedForm->getEmail());
                $profilMembre = array();
                if(is_null($app->InputPosts()->get('antispam')) || trim($app->InputPosts()->get('antispam'))=='' && (int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->getValidator()->addError('antispam', 'controle antispam invalide');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==0) {
                    $app->setAppMessage('danger', 'Il y a des erreurs dans votre formulaire, veuillez corriger !');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==1){
                    $validatedForm->cleanErrors();
                    $app->getRoute()->getViews()->pushVar($this->formName, $validatedForm);
                }
                if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($app->InputPosts()->get('emailFiltre'))){
                    $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                }
                if(!empty($app->InputPosts()->get('emailFiltre')) || (!is_null($validatedForm->getEmail()) && !empty($validatedForm->getEmail()))){
                    $profil = new \forms\MemberProfilForm();
                    $email = $app->InputPosts()->get('emailFiltre');
                    if(empty($email)){
                        $email = $validatedForm->getEmail();
                        $app->InputPosts()->set('emailFiltre',$email);
                    }
                    if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($email)){
                        $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                    }
                    $profil->setEmail($email);
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    if(sizeof($profilMembre)>0){
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_bacannee) && !empty($ProfilRecord->mpr_bacannee)){
                            $validatedForm->setAnneebac($ProfilRecord->mpr_bacannee);
                            array_push($exFields, 'anneebac');
                        }
                        if(!is_null($ProfilRecord->mpr_bacserie) && !empty($ProfilRecord->mpr_bacserie)){
                            $validatedForm->setSeriebac($ProfilRecord->mpr_bacserie);
                            array_push($exFields, 'seriebac');
                        }
                        if(!is_null($ProfilRecord->mpr_bactentatives) && !empty($ProfilRecord->mpr_bactentatives)){
                            $validatedForm->setNombrebac($ProfilRecord->mpr_bactentatives);
                            array_push($exFields, 'nombrebac');
                        }
                        if(!is_null($ProfilRecord->mpr_dernierdiplome) && !empty($ProfilRecord->mpr_dernierdiplome)){
                            $validatedForm->setDiplome($ProfilRecord->mpr_dernierdiplome);
                            array_push($exFields, 'diplome');
                        }
                        if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                            $validatedForm->setNiveau($ProfilRecord->mpr_niveau);
                            array_push($exFields, 'niveau');
                        }
                        if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){
                            $validatedForm->setSpecialite($ProfilRecord->mpr_specialite);
                            array_push($exFields, 'specialite');
                        }
                        if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                            $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                            array_push($exFields, 'prenom');
                        }
                        if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                            $validatedForm->setNom($ProfilRecord->mpr_nom);
                            array_push($exFields, 'nom');
                        }
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $validatedForm->setTitre($ProfilRecord->mpr_titre);
                            array_push($exFields, 'titre');
                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                            array_push($exFields, 'telephone');
                        }
                        if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                            $validatedForm->setEmail($ProfilRecord->mpr_email);
                            $validatedForm->setEmail2($ProfilRecord->mpr_email);
                            array_push($exFields, 'email');
                            array_push($exFields, 'email2');
                        }
                        $activated = false;
                    }
                }
                if((int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->cleanErrors();
                    $validatedForm->validate();
                }
                
                $data = array('table'=>'etudes_orientations','ident'=>'','email'=>$validatedForm->getEmail(),'telephone'=>$validatedForm->getTelephone(),'operation'=>'','reference'=>'','dossier'=>'');
                $records = $app->getRoute()->db_get()->get_accueil_orientation((object)$data);
                if(sizeof($records)>0 && is_null($app->getRoute()->getService()->getSessionLogin())){
                    $validatedForm->getValidator()->addError('Erreur', 'Sur la base de vos informations, un compte membre existe déjà pour vous, veuillez vous connecter à votre espace membre pour réaliser l\'opération <a href="'.$app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName(),'orientations'))).'">Accéder à mon espace membre</a>');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())==0 && (int)$app->InputPosts()->get('filtre')==0) {
                    //On détermine le meme genre que la personne avait saisi auparavant
                    /*$profil = new \forms\MemberProfilForm();
                    $profil->setEmail($validatedForm->getEmail());
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    //$titre = $app->getRoute()->db_get()->get_titre_titre($validatedForm->getEmail());
                    
                    if(sizeof($profilMembre)>0) {
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $validatedForm->setTitre($ProfilRecord->mpr_titre);
                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $validatedForm->setTelephone($ProfilRecord->mpr_telephone);
                        }
                    }*/
                    $inserted = $app->getRoute()->db_get()->insert_orientation($validatedForm);
                    $formOK=0;
                    $uploadOK=1;
                    if($inserted>0) {
                        //On vérifie si l'utilisateur existe
                        $app->setAppMessage('success', 'Votre demande d\\\'orientation a bien été envoyée');
                        $usr = $app->getRoute()->db_get()->get_member($member);
                        $update_pwd_for_new_user=0;
                        if($usr->count()==0){
                            $member->setActif(0);
                            $usr = $app->getRoute()->db_get()->get_member($member);
                        }
                        
                        //Enregistrement des stats
                        $antispam = new \forms\Stat_antispam();
                        $antispam->setForm(str_replace('\\', '\\\\', \forms\EtudesFormOrientation::class));
                        $antispam->setRoute($app->getRoute()->getRouteName());
                        $antispam->setVue($app->getRoute()->getViewName());
                        $antispam->setAntispam($app->InputPosts()->get('antispam'));
                        $antispam->setIdfk($inserted);
                        $client=filter_input(INPUT_SERVER, 'HTTP_X_REAL_IP') == '' ? 'NULL' : filter_input(INPUT_SERVER, 'HTTP_X_REAL_IP');
                        $antispam->setIpuser($client);
                        $app->getRoute()->db_get()->save_antispam($antispam);
                        
                        //L'utilisateur n'existe pas, on crée en meme temps son profil
                        if($usr->count()==0){
                            $member = new \forms\MemberInscriptionForm();
                            $member->setLogin($validatedForm->getEmail());
                            $member->setNom($validatedForm->getNom());
                            $member->setPrenom($validatedForm->getPrenom());
                            $member->setDateops($app->getRoute()->getFunction()->dateSimple());
                            $member->setPassword($app->getRoute()->getFunction()->generatePassword(uniqid()));
                            $member->setActif(1);
                            //$updateMember->setCodeactivation(sha1('MEM'.$insetedId));
                            $insetedId = $app->getRoute()->db_get()->insert_member($member);
                            if($insetedId==0){
                                $app->addLogs('Besoin d\'orientation, la création du compte utilisateur à échoué', \constantes\Constantes::LOG_DEBUG, __FILE__);
                                $app->setAppMessage('warning', 'Vos données ont été bien envoyées');
                            } else {
                                //On initialise le profil de l'utilisateur
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($insetedId);
                                $profil->setEmail($validatedForm->getEmail());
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
                                //Activation des comptes
                                $editPwdMember = new \forms\MemberPasswordForm();
                                $editPwdMember->setMember($insetedId);
                                $editPwdMember->setDateforget(date('Y-m-d H:i:s'));
                                $editPwdMember->setToken(sha1('MEM'.$insetedId.$editPwdMember->getDateforget()));
                                $forgetpwdId = $app->getRoute()->db_get()->save_stat_password($editPwdMember);
                                if($forgetpwdId>0){
                                    $update_pwd_for_new_user = 1;
                                }
                                $app->addLogs('Besoin d\'orientation, le compte utilisateur correspondant à été créé pour : '.$insetedId, \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'Votre demande a bien été envoyée et un compte utilisaeur vous a été créé');
                            }
                        } 
                        else {
                            //On modifie le profil de l'utilisateur
                            if(sizeof($profilMembre)>0) {
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($usr->first()->getArray()['mem_ident']);
                                $profil->setEmail($validatedForm->getEmail());
                                if(is_null($ProfilRecord->mpr_prenom) || empty($ProfilRecord->mpr_prenom)){
                                    $profil->setPrenom($validatedForm->getPrenom());
                                }
                                if(is_null($ProfilRecord->mpr_nom) || empty($ProfilRecord->mpr_nom)){
                                    $profil->setNom($validatedForm->getNom());
                                }
                                if(is_null($ProfilRecord->mpr_titre) || empty($ProfilRecord->mpr_titre)){
                                    $profil->setTitre($validatedForm->getTitre());
                                }
                                if(is_null($ProfilRecord->mpr_telephone) || empty($ProfilRecord->mpr_telephone)){
                                    $profil->setTelephone($validatedForm->getTelephone());
                                }
                                if(is_null($ProfilRecord->mpr_bacannee) || empty($ProfilRecord->mpr_bacannee)){
                                    $profil->setBacannee($validatedForm->getAnneebac());
                                }
                                if(is_null($ProfilRecord->mpr_bacserie) || empty($ProfilRecord->mpr_bacserie)){
                                    $profil->setBacserie($validatedForm->getSeriebac());
                                }
                                if(is_null($ProfilRecord->mpr_bactentatives) || empty($ProfilRecord->mpr_bactentatives)){
                                    $profil->setBactentatives($validatedForm->getNombrebac());
                                }
                                if(is_null($ProfilRecord->mpr_dernierdiplome) || empty($ProfilRecord->mpr_dernierdiplome)){
                                    $profil->setDernierdiplome($validatedForm->getDiplome());
                                }
                                if(is_null($ProfilRecord->mpr_niveau) || empty($ProfilRecord->mpr_niveau)){
                                    $profil->setNiveau($validatedForm->getNiveau());
                                }
                                if(is_null($ProfilRecord->mpr_specialite) || empty($ProfilRecord->mpr_specialite)){
                                    $profil->setSpecialite($validatedForm->getSpecialite());
                                }
                                $updateProfil = $app->getRoute()->db_get()->update_member_profil($profil);
                            }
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
                            $SMail->setOperation('Etudes : Demande de préinscription');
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
                        $emailParams = $app->getRoute()->db_get()->get_mail_params($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['orientationTpl']);
                        $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['orientationTpl']);
                        $confs = $app->InputConfigs()->get('mail');
                        $contacts = (array)$app->getRoute()->getViews()->FContacts;
                        $datas = $contacts;
                        $confs['DestEmail'] = $validatedForm->getEmail();                        
                        $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                        $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                        //Activate password force update for new accounts
                        if($update_pwd_for_new_user==1){
                            $datas['var_activation'] = $editPwdMember->getToken();
                            $datas['var_ident'] = $editPwdMember->getMember();
                            $datas['update_pwd']=true;
                        }
                        $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                        $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                        $datas['code_dossier'] = $subfolder;
                        $datas['type_dossier'] = 'Demande d\'orientation';
                        $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName())));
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
                    }
                    
                    if($formOK>1 && $uploadOK==0){ //Form OK mais probleme d'upload
                        $app->setAppMessage('warning', 'La demande à été envoyée mais tous les fichiers n\'ont pas été téléchargés');
                    }
                    if($formOK>1 && $uploadOK==1){ //Succès dans le traitement du formulaire
                        $app->setAppMessage('success', 'Votre demande à été bien recue, un mail de confirmation vous a été envoyé');
                    }
                }
            }
            if($validatedForm instanceof \forms\EtudesFormPreinscription) {
                $member = new \forms\MemberUserForm();
                $member->setLogin($validatedForm->getEmail());
                $profilMembre = array();
                
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==0) {
                    $app->setAppMessage('danger', 'Il y a des erreurs dans votre votre formulaire, veuillez corriger !');
                }
                if(sizeof($validatedForm->getValidator()->getErrors())>0 && (int)$app->InputPosts()->get('filtre')==1){
                    $validatedForm->cleanErrors();
                    $app->getRoute()->getViews()->pushVar($this->formName, $validatedForm);
                }
                if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($app->InputPosts()->get('emailFiltre'))){
                    $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                }
                if(!empty($app->InputPosts()->get('emailFiltre')) || (!is_null($validatedForm->getEmail()) && !empty($validatedForm->getEmail()))){
                    $profil = new \forms\MemberProfilForm();
                    $email = $app->InputPosts()->get('emailFiltre');
                    if(empty($email)){
                        $email = $validatedForm->getEmail();
                        $app->InputPosts()->set('emailFiltre',$email);
                    }
                    if((is_null($validatedForm->getEmail()) || empty($validatedForm->getEmail())) && !empty($email)){
                        $validatedForm->setEmail($app->InputPosts()->get('emailFiltre'));
                    }
                    $profil->setEmail($email);
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    if(sizeof($profilMembre)>0){
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                            $validatedForm->setPrenom($ProfilRecord->mpr_prenom);
                            array_push($exFields, 'prenom');
                        }
                        if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                            $validatedForm->setNom($ProfilRecord->mpr_nom);
                            array_push($exFields, 'nom');
                        }
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                            $validatedForm->setTitre($ProfilRecord->mpr_titre);
                            array_push($exFields, 'titre');
                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                            $validatedForm->setTelephone1($ProfilRecord->mpr_telephone);
                            array_push($exFields, 'telephone1');
                        }
                        if(!is_null($ProfilRecord->mpr_paysorigine) && !empty($ProfilRecord->mpr_paysorigine)){
                            $validatedForm->setOrigine($ProfilRecord->mpr_paysorigine);
                            array_push($exFields, 'origine');
                        }
                        if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                            $validatedForm->setEmail($ProfilRecord->mpr_email);
                            $validatedForm->setTelephone2($ProfilRecord->mpr_email);
                            array_push($exFields, 'email');
                            array_push($exFields, 'telephone2');
                        }
                        if(!is_null($ProfilRecord->mpr_datenaissance) && !empty($ProfilRecord->mpr_datenaissance)){
                            $validatedForm->setDatenaissance($ProfilRecord->mpr_datenaissance);
                            array_push($exFields, 'datenaissance');
                        }
                        if(!is_null($ProfilRecord->mpr_lieunaissance) && !empty($ProfilRecord->mpr_lieunaissance)){
                            $validatedForm->setLieunaissance($ProfilRecord->mpr_lieunaissance);
                            array_push($exFields, 'lieunaissance');
                        }
                        if(!is_null($ProfilRecord->mpr_papiertype) && !empty($ProfilRecord->mpr_papiertype)){
                            $validatedForm->setTypepapier($ProfilRecord->mpr_papiertype);
                            array_push($exFields, 'typepapier');
                        }
                        if(!is_null($ProfilRecord->mpr_papiernumero) && !empty($ProfilRecord->mpr_papiernumero)){
                            $validatedForm->setNumero($ProfilRecord->mpr_papiernumero);
                            array_push($exFields, 'numero');
                        }
                        if(!is_null($ProfilRecord->mpr_papierpays) && !empty($ProfilRecord->mpr_papierpays)){
                            $validatedForm->setDelivrepar($ProfilRecord->mpr_papierpays);
                            array_push($exFields, 'delivrepar');
                        }
                        if(!is_null($ProfilRecord->mpr_papierdebut) && !empty($ProfilRecord->mpr_papierdebut)){
                            $validatedForm->setDatedelivrance($ProfilRecord->mpr_papierdebut);
                            array_push($exFields, 'datedelivrance');
                        }
                        if(!is_null($ProfilRecord->mpr_papierfin) && !empty($ProfilRecord->mpr_papierfin)){
                            $validatedForm->setDateexpiration($ProfilRecord->mpr_papierfin);
                            array_push($exFields, 'dateexpiration');
                        }
                        if(!is_null($ProfilRecord->mpr_paysresidence) && !empty($ProfilRecord->mpr_paysresidence)){
                            $validatedForm->setPays($ProfilRecord->mpr_paysresidence);
                            array_push($exFields, 'pays');
                        }
                        if(!is_null($ProfilRecord->mpr_ville) && !empty($ProfilRecord->mpr_ville)){
                            $validatedForm->setVille($ProfilRecord->mpr_ville);
                            array_push($exFields, 'ville');
                        }
                        if(!is_null($ProfilRecord->mpr_adresse) && !empty($ProfilRecord->mpr_adresse)){
                            $validatedForm->setAdresse($ProfilRecord->mpr_adresse);
                            array_push($exFields, 'adresse');
                        }
                        if(!is_null($ProfilRecord->mpr_bacannee) && !empty($ProfilRecord->mpr_bacannee)){
                            $validatedForm->setAnneebac($ProfilRecord->mpr_bacannee);
                            array_push($exFields, 'anneebac');
                        }
                        if(!is_null($ProfilRecord->mpr_bacserie) && !empty($ProfilRecord->mpr_bacserie)){
                            $validatedForm->setSeriebac($ProfilRecord->mpr_bacserie);
                            array_push($exFields, 'seriebac');
                        }
                        if(!is_null($ProfilRecord->mpr_bactentatives) && !empty($ProfilRecord->mpr_bactentatives)){
                            $validatedForm->setNombrebac($ProfilRecord->mpr_bactentatives);
                            array_push($exFields, 'nombrebac');
                        }
                        if(!is_null($ProfilRecord->mpr_dernierdiplome) && !empty($ProfilRecord->mpr_dernierdiplome)){
                            $validatedForm->setNomdiplome($ProfilRecord->mpr_dernierdiplome);
                            array_push($exFields, 'nomdiplome');
                        }
                        if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                            $validatedForm->setNiveauactuel($ProfilRecord->mpr_niveau);
                            array_push($exFields, 'niveauactuel');
                        }
                        if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){
                            $validatedForm->setSpecialitediplome($ProfilRecord->mpr_specialite);
                            array_push($exFields, 'specialitediplome');
                        }
                        if(!is_null($ProfilRecord->mpr_diplomeannee) && !empty($ProfilRecord->mpr_diplomeannee)){
                            $validatedForm->setAnneedernierdiplome($ProfilRecord->mpr_diplomeannee);
                            array_push($exFields, 'anneedernierdiplome');
                        }
                        if(!is_null($ProfilRecord->mpr_diplomepays) && !empty($ProfilRecord->mpr_diplomepays)){
                            $validatedForm->setPaysdiplome($ProfilRecord->mpr_diplomepays);
                            array_push($exFields, 'paysdiplome');
                        }
                        if(!is_null($ProfilRecord->mpr_diplomeville) && !empty($ProfilRecord->mpr_diplomeville)){
                            $validatedForm->setVillediplome($ProfilRecord->mpr_diplomeville);
                            array_push($exFields, 'villediplome');
                        }
                        if(!is_null($ProfilRecord->mpr_diplomedomaine) && !empty($ProfilRecord->mpr_diplomedomaine)){
                            $validatedForm->setDomainediplome($ProfilRecord->mpr_diplomedomaine);
                            array_push($exFields, 'domainediplome');
                        }
                        if(!is_null($ProfilRecord->mpr_diplomeetablissement) && !empty($ProfilRecord->mpr_diplomeetablissement)){
                            $validatedForm->setEtablissementdiplome($ProfilRecord->mpr_diplomeetablissement);
                            array_push($exFields, 'etablissementdiplome');
                        }
                        if(!is_null($ProfilRecord->mpr_activiteactuelle) && !empty($ProfilRecord->mpr_activiteactuelle)){
                            $validatedForm->setActiviteactuelle($ProfilRecord->mpr_activiteactuelle);
                            array_push($exFields, 'activiteactuelle');
                        }
                        $activated = false;
                        if(sizeof($validatedForm->getValidator()->getErrors())>0){
                            $validatedForm->cleanErrors();
                            $validatedForm->validate();
                        }
                        //$validatedForm->cleanErrors();
                        //$old = $validatedForm->getOngletActif();
                        //$validatedForm->validate();
                    }
                }
                /*if((int)$app->InputPosts()->get('filtre')==0){
                    $validatedForm->cleanErrors();
                    $old = $validatedForm->getOngletActif();
                    $validatedForm->validate();
                    $validatedForm->setOngletActif($old);
                }*/
                //On vérifie si l'utilisateur à déja fais une demande pour l'année en cours
                $data = array('table'=>'etudes_preinscription_civilite','ident'=>'','email'=>$validatedForm->getEmail(),'telephone'=>$validatedForm->getTelephone1(),'numero'=>$validatedForm->getNumero(),'operation'=>'','reference'=>'','dossier'=>'');
                $records = $app->getRoute()->db_get()->get_demande_preinscription((object)$data);
                if(sizeof($records)>0 && is_null($app->getRoute()->getService()->getSessionLogin())){
                    $validatedForm->setOngletActif('civilite');
                    $app->setAppMessage('danger', 'Votre compte existe déja, connectez-vous dans l\'espace membre');
                    $validatedForm->getValidator()->addError('Erreur', 'Sur la base de vos informations, un compte membre existe déjà pour vous, veuillez vous connecter à votre espace membre pour réaliser l\'opération <a href="'.$app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName(),'preinscriptions'))).'">Accéder à mon espace membre</a>');
                }
                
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
                    $validatedForm->setDossier('');
                    //On détermine le meme genre que la personne avait saisi auparavant
                    /*$profil = new \forms\MemberProfilForm();
                    $profil->setEmail($validatedForm->getEmail());
                    $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                    
                    if(sizeof($profilMembre)>0) {
                        $ProfilRecord = (object)$profilMembre[0];
                        if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){              $validatedForm->setTitre($ProfilRecord->mpr_titre);                        }
                        if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){      $validatedForm->setTelephone1($ProfilRecord->mpr_telephone);                        }
                        if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){            $validatedForm->setNiveau($ProfilRecord->mpr_niveau);                        }
                        if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){    $validatedForm->setSpecialite($ProfilRecord->mpr_specialite);                        }
                    }*/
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
                                //On initialise le profil de l'utilisateur
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($insetedId);
                                $profil->setEmail($validatedForm->getEmail());
                                $profil->setPrenom($validatedForm->getPrenom());
                                $profil->setNom($validatedForm->getNom());
                                $profil->setTitre($validatedForm->getTitre());
                                $profil->setTelephone($validatedForm->getTelephone1());
                                $profil->setBacannee($validatedForm->getAnneebac());
                                $profil->setBacserie($validatedForm->getSeriebac());
                                $profil->setBactentatives($validatedForm->getNombrebac());
                                $profil->setDernierdiplome(addslashes($validatedForm->getNomdiplome()));
                                $profil->setNiveau($validatedForm->getNiveauactuel());
                                $profil->setSpecialite(addslashes($validatedForm->getSpecialitediplome()));
                                $profil->setDiplomeannee($validatedForm->getAnneedernierdiplome());
                                $profil->setDiplomepays($validatedForm->getPaysdiplome());
                                $profil->setDiplomeville(addslashes($validatedForm->getVillediplome()));
                                $profil->setDiplomedomaine(addslashes($validatedForm->getDomainediplome()));
                                $profil->setDiplomeetablissement(addslashes($validatedForm->getEtablissementdiplome()));
                                $profil->setAdresse($validatedForm->getAdresse());
                                $profil->setVille(addslashes($validatedForm->getVille()));
                                $profil->setPaysresidence($validatedForm->getPays());
                                $profil->setPapierfin($validatedForm->getDateexpiration());
                                $profil->setPapierdebut($validatedForm->getDatedelivrance());
                                $profil->setPaysorigine($validatedForm->getOrigine());
                                $profil->setDatenaissance($validatedForm->getDatenaissance());
                                $profil->setLieunaissance(addslashes($validatedForm->getLieunaissance()));
                                $profil->setPapiertype($validatedForm->getTypepapier());
                                $profil->setPapiernumero($validatedForm->getNumero());
                                $profil->setPapierpays($validatedForm->getDelivrepar());
                                $profil->setActiviteactuelle(addslashes($validatedForm->getActiviteactuelle()));
                                $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                                //Activation des comptes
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
                            //On modifie le profil de l'utilisateur
                            if(sizeof($profilMembre)>0) {
                                $profil = new \forms\MemberProfilForm();
                                $profil->setMembre($usr->first()->getArray()['mem_ident']);
                                $profil->setEmail($validatedForm->getEmail());
                                if(is_null($ProfilRecord->mpr_titre) || empty($ProfilRecord->mpr_titre)){
                                    $profil->setTitre($validatedForm->getTitre());
                                }
                                if(is_null($ProfilRecord->mpr_prenom) || empty($ProfilRecord->mpr_prenom)){
                                    $profil->setPrenom($validatedForm->getPrenom());
                                }
                                if(is_null($ProfilRecord->mpr_nom) || empty($ProfilRecord->mpr_nom)){
                                    $profil->setNom($validatedForm->getNom());
                                }
                                if(is_null($ProfilRecord->mpr_telephone) || empty($ProfilRecord->mpr_telephone)){
                                    $profil->setTelephone($validatedForm->getTelephone1());
                                }
                                if(is_null($ProfilRecord->mpr_paysorigine) || empty($ProfilRecord->mpr_paysorigine)){
                                    $profil->setPaysorigine($validatedForm->getOrigine());
                                }
                                if(is_null($ProfilRecord->mpr_datenaissance) || empty($ProfilRecord->mpr_datenaissance)){
                                    $profil->setDatenaissance($validatedForm->getDatenaissance());
                                }
                                if(is_null($ProfilRecord->mpr_lieunaissance) || empty($ProfilRecord->mpr_lieunaissance)){
                                    $profil->setLieunaissance($validatedForm->getLieunaissance());
                                }
                                if(is_null($ProfilRecord->mpr_papiertype) || empty($ProfilRecord->mpr_papiertype)){
                                    $profil->setPapiertype($validatedForm->getTypepapier());
                                }
                                if(is_null($ProfilRecord->mpr_papiernumero) || empty($ProfilRecord->mpr_papiernumero)){
                                    $profil->setPapiernumero($validatedForm->getNumero());
                                }
                                if(is_null($ProfilRecord->mpr_papierpays) || empty($ProfilRecord->mpr_papierpays)){
                                    $profil->setPapierpays($validatedForm->getDelivrepar());
                                }
                                if(is_null($ProfilRecord->mpr_papierdebut) || empty($ProfilRecord->mpr_papierdebut)){
                                    $profil->setPapierdebut($validatedForm->getDatedelivrance());
                                }
                                if(is_null($ProfilRecord->mpr_papierfin) || empty($ProfilRecord->mpr_papierfin)){
                                    $profil->setPapierfin($validatedForm->getDateexpiration());
                                }
                                if(is_null($ProfilRecord->mpr_paysresidence) || empty($ProfilRecord->mpr_paysresidence)){
                                    $profil->setPaysresidence($validatedForm->getPays());
                                }
                                if(is_null($ProfilRecord->mpr_ville) || empty($ProfilRecord->mpr_ville)){
                                    $profil->setVille($validatedForm->getVille());
                                }
                                if(is_null($ProfilRecord->mpr_adresse) || empty($ProfilRecord->mpr_adresse)){
                                    $profil->setAdresse($validatedForm->getAdresse());
                                }
                                if(is_null($ProfilRecord->mpr_bacannee) || empty($ProfilRecord->mpr_bacannee)){
                                    $profil->setBacannee($validatedForm->getAnneebac());
                                }
                                if(is_null($ProfilRecord->mpr_bacserie) || empty($ProfilRecord->mpr_bacserie)){
                                    $profil->setBacserie($validatedForm->getSeriebac());
                                }
                                if(is_null($ProfilRecord->mpr_bactentatives) || empty($ProfilRecord->mpr_bactentatives)){
                                    $profil->setBactentatives($validatedForm->getNombrebac());
                                }
                                if(is_null($ProfilRecord->mpr_dernierdiplome) || empty($ProfilRecord->mpr_dernierdiplome)){
                                    $profil->setDernierdiplome($validatedForm->getNomdiplome());
                                }
                                if(is_null($ProfilRecord->mpr_niveau) || empty($ProfilRecord->mpr_niveau)){
                                    $profil->setNiveau($validatedForm->getNiveauactuel());
                                }
                                if(is_null($ProfilRecord->mpr_specialite) || empty($ProfilRecord->mpr_specialite)){
                                    $profil->setSpecialite($validatedForm->getSpecialitediplome());
                                }
                                if(is_null($ProfilRecord->mpr_diplomeannee) || empty($ProfilRecord->mpr_diplomeannee)){
                                    $profil->setDiplomeannee($validatedForm->getAnneedernierdiplome());
                                }
                                if(is_null($ProfilRecord->mpr_diplomepays) || empty($ProfilRecord->mpr_diplomepays)){
                                    $profil->setDiplomepays($validatedForm->getPaysdiplome());
                                }
                                if(is_null($ProfilRecord->mpr_diplomeville) || empty($ProfilRecord->mpr_diplomeville)){
                                    $profil->setDiplomeville($validatedForm->getVillediplome());
                                }
                                if(is_null($ProfilRecord->mpr_diplomedomaine) || empty($ProfilRecord->mpr_diplomedomaine)){
                                    $profil->setDiplomedomaine($validatedForm->getDomainediplome());
                                }
                                if(is_null($ProfilRecord->mpr_diplomeetablissement) || empty($ProfilRecord->mpr_diplomeetablissement)){
                                    $profil->setDiplomeetablissement($validatedForm->getEtablissementdiplome());
                                }
                                if(is_null($ProfilRecord->mpr_activiteactuelle) || empty($ProfilRecord->mpr_activiteactuelle)){
                                    $profil->setActiviteactuelle($validatedForm->getActiviteactuelle());
                                }
                                $updateProfil = $app->getRoute()->db_get()->update_member_profil($profil);
                            }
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
                        $emailParams = $app->getRoute()->db_get()->get_mail_params($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['demandePreinscriptionTpl']);
                        $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['demandePreinscriptionTpl']);
                        $confs = $app->InputConfigs()->get('mail');
                        $contacts = (array)$app->getRoute()->getViews()->FContacts;
                        $datas = $contacts;
                        $confs['DestEmail'] = $validatedForm->getEmail();
                        $datas['nom_user'] = $confs['DestName'] = $validatedForm->getPrenom().' '.$validatedForm->getNom();
                        $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                        //Activate password force update for new accounts
                        if($update_pwd_for_new_user==1){
                            $datas['var_activation'] = $editPwdMember->getToken();
                            $datas['var_ident'] = $editPwdMember->getMember();
                            $datas['update_pwd']=true;
                        }
                        $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                        $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                        $datas['code_dossier'] = $subfolder;
                        $datas['type_dossier'] = 'Demande de préinscription';
                        $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName())));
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
                            $app->setAppMessage('success', 'Votre demande à été bien recue, un mail de confirmation vous a été envoyé');
                        }
                        else {
                            $app->setAppMessage('warning', 'Votre demande à été bien recue, mais il y a eu erreur lors de la transmission du mail de confirmation');
                        }
                    }
                }
            }
            if($validatedForm instanceof \forms\SelectPaysForm) {
                if(!is_null($validatedForm->getPaysdestination()) && (int)$validatedForm->getPaysdestination()>0) {
                    $payscyble = $app->getRoute()->db_get()->get_pays_by_id($validatedForm->getPaysdestination());
                    $app->setRedirectUri($app->getLink($app->getRoute()->getRouteName(),$app->getRoute()->getViewName(),array('PParam'=>array(strtolower($payscyble[0]['pay_libelle'])))));
                    $app->setRedirectStatus(true);
                }
            }
            if($validatedForm instanceof \forms\EtudesFormEngagement) {
                if(sizeof($validatedForm->getValidator()->getErrors())>0) {
                    $app->setAppMessage('danger', 'Il y a des erreurs veuillez renseigner tous les champs de saisie !');
                }
                else {
                    $operation = $this->inputGet->get('operation');
                    $dossier = $this->inputGet->get('cdossier');
                    $reference = $this->inputGet->get('rpaiement');
                    $recordId = explode('-', $dossier);
                    $data = array('table'=>$validatedForm->getTable(),'ident'=>0,'pk_ident'=>$recordId[1],'operation'=>$operation,'reference'=>$reference);
                    $paiement = $app->getRoute()->db_get()->get_paiement_candidat((object)$data);
                    if(sizeof($paiement)>0) {
                        if($paiement[0]['epa_representant_nom']==$validatedForm->getRepresentantnom())
                            $validatedForm->setRepresentantnom('');
                        if($paiement[0]['epa_representant_tel']==$validatedForm->getRepresentanttel())
                            $validatedForm->setRepresentanttel('');
                        if($paiement[0]['epa_approuve']==$validatedForm->getApprouve())
                            $validatedForm->setApprouve('');
                        $update = $app->getRoute()->db_get()->update_paiement_candidat($validatedForm);
                        if($update>0){
                            $app->setAppMessage('success', 'Votre engagement à été mis à jour, vous pouvez télécharger la version PDF');
                        }
                        else {
                            $app->setAppMessage('danger', 'Erreur survenue lors de la validation du contrat d\'engagemnt !');
                        }
                    }
                    else {
                        $app->setAppMessage('danger', 'Aucun engagement de ce type n\'est connu par le système');
                    }
                }
            }
            
            $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            $app->getRoute()->getViews()->pushVar('activated', $activated);
        }
        
        if($app->getRoute()->isViewNameEquals('notre-reseau')) {
            //Chargement des représentant d'un pays donné
            $personnel = $app->getRoute()->db_get()->get_representants();
            foreach ($personnel as $key=>$value){
                if(empty($value['per_image'])){
                    $personnel[$key]['per_image'] = 'avatar.png';
                }
            }
            $app->getRoute()->getViews()->pushVar('Personnel', $personnel);
        }
        if($app->getRoute()->isViewNameEquals('achat-billet-avion')) {
            $exFields = isset($exFields) ? $exFields : array();
            $activated = isset($activated) ? $activated : true;
            $pays = $app->getRoute()->db_get()->get_liste_pays($app->getRoute()->getRouteName());
            $compagnies = $app->getRoute()->db_get()->get_compagnies();
            $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
            $app->getRoute()->getViews()->pushVar('Compagnies', $app->getRoute()->getFunction()->map_array_to_object($compagnies));
            if(is_null($this->validatedForm) && !is_null($app->getRoute()->getService()->getSessionLogin()) && !empty($app->getRoute()->getService()->getSessionLogin())){
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $activated = false;
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->InputPosts()->set('emailFiltre',$profil->getEmail());
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $app->getRoute()->getViews()->__get('EtudesFormBillet')->setTitre($ProfilRecord->mpr_titre);
                        array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $app->getRoute()->getViews()->__get('EtudesFormBillet')->setPrenom($ProfilRecord->mpr_prenom);
                        array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $app->getRoute()->getViews()->__get('EtudesFormBillet')->setNom($ProfilRecord->mpr_nom);
                        array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $app->getRoute()->getViews()->__get('EtudesFormBillet')->setTelephone($ProfilRecord->mpr_telephone);
                        array_push($exFields, 'telephone');
                    }
                    if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                        $app->getRoute()->getViews()->__get('EtudesFormBillet')->setEmail($ProfilRecord->mpr_email);
                        $app->getRoute()->getViews()->__get('EtudesFormBillet')->setEmail2($ProfilRecord->mpr_email);
                        array_push($exFields, 'email');
                        array_push($exFields, 'email2');
                    }
                    $activated = false;
                }
            }
            $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            $app->getRoute()->getViews()->pushVar('activated', $activated);
        }
        if($app->getRoute()->isViewNameEquals('demande-de-visa')) {
            $exFields = isset($exFields) ? $exFields : array();
            $activated = isset($activated) ? $activated : true;
            $pays = $app->getRoute()->db_get()->get_liste_pays($app->getRoute()->getRouteName());
            $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
            if(is_null($this->validatedForm) && !is_null($app->getRoute()->getService()->getSessionLogin()) && !empty($app->getRoute()->getService()->getSessionLogin())){
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $activated = false;
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->InputPosts()->set('emailFiltre',$profil->getEmail());
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $app->getRoute()->getViews()->__get('EtudesFormVisa')->setTitre($ProfilRecord->mpr_titre);
                        array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $app->getRoute()->getViews()->__get('EtudesFormVisa')->setPrenom($ProfilRecord->mpr_prenom);
                        array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $app->getRoute()->getViews()->__get('EtudesFormVisa')->setNom($ProfilRecord->mpr_nom);
                        array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $app->getRoute()->getViews()->__get('EtudesFormVisa')->setTelephone($ProfilRecord->mpr_telephone);
                        array_push($exFields, 'telephone');
                    }
                    if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                        $app->getRoute()->getViews()->__get('EtudesFormVisa')->setEmail($ProfilRecord->mpr_email);
                        $app->getRoute()->getViews()->__get('EtudesFormVisa')->setEmail2($ProfilRecord->mpr_email);
                        array_push($exFields, 'email');
                        array_push($exFields, 'email2');
                    }
                    if(!is_null($ProfilRecord->mpr_passportfin) && !empty($ProfilRecord->mpr_passportfin)){
                        $app->getRoute()->getViews()->__get('EtudesFormVisa')->setExpirationpasseport($ProfilRecord->mpr_passportfin);
                        array_push($exFields, 'expirationpasseport');
                    }
                    $activated = false;
                }
            }
            $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            $app->getRoute()->getViews()->pushVar('activated', $activated);
        }
        if($app->getRoute()->isViewNameEquals('accueil-et-orientation')) {
            $exFields = isset($exFields) ? $exFields : array();
            $activated = isset($activated) ? $activated : true;
            $pays = $app->getRoute()->db_get()->get_liste_pays($app->getRoute()->getRouteName());
            $niveaux = $app->getRoute()->db_get()->get_nivaux_etudes();
            $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
            $app->getRoute()->getViews()->pushVar('Niveaux', $app->getRoute()->getFunction()->map_array_to_object($niveaux));
            if(is_null($this->validatedForm) && !is_null($app->getRoute()->getService()->getSessionLogin()) && !empty($app->getRoute()->getService()->getSessionLogin())){
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $activated = false;
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->InputPosts()->set('emailFiltre',$profil->getEmail());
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
            }
            $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            $app->getRoute()->getViews()->pushVar('activated', $activated);
        }
        if($app->getRoute()->isViewNameEquals('logement')) {
            $exFields = isset($exFields) ? $exFields : array();
            $activated = isset($activated) ? $activated : true;
            $pays = $app->getRoute()->db_get()->get_liste_pays($app->getRoute()->getRouteName());
            $niveaux = $app->getRoute()->db_get()->get_nivaux_etudes();
            $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
            $app->getRoute()->getViews()->pushVar('Niveaux', $app->getRoute()->getFunction()->map_array_to_object($niveaux));
            if(is_null($this->validatedForm) && !is_null($app->getRoute()->getService()->getSessionLogin()) && !empty($app->getRoute()->getService()->getSessionLogin())){
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $activated = false;
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->InputPosts()->set('emailFiltre',$profil->getEmail());
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $app->getRoute()->getViews()->__get('EtudesFormLogement')->setTitre($ProfilRecord->mpr_titre);
                        array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $app->getRoute()->getViews()->__get('EtudesFormLogement')->setPrenom($ProfilRecord->mpr_prenom);
                        array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $app->getRoute()->getViews()->__get('EtudesFormLogement')->setNom($ProfilRecord->mpr_nom);
                        array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $app->getRoute()->getViews()->__get('EtudesFormLogement')->setTelephone($ProfilRecord->mpr_telephone);
                        array_push($exFields, 'telephone');
                    }
                    if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                        $app->getRoute()->getViews()->__get('EtudesFormLogement')->setEmail($ProfilRecord->mpr_email);
                        $app->getRoute()->getViews()->__get('EtudesFormLogement')->setEmail2($ProfilRecord->mpr_email);
                        array_push($exFields, 'email');
                        array_push($exFields, 'email2');
                    }
                    if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                        $app->getRoute()->getViews()->__get('EtudesFormLogement')->setNiveau($ProfilRecord->mpr_niveau);
                        array_push($exFields, 'niveau');
                    }
                    $activated = false;
                }
            }
            $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            $app->getRoute()->getViews()->pushVar('activated', $activated);
        }
        if($app->getRoute()->isViewNameEquals('bourses-et-aides')) {
            $exFields = isset($exFields) ? $exFields : array();
            $activated = isset($activated) ? $activated : true;
            $pays = $app->getRoute()->db_get()->get_liste_pays($app->getRoute()->getRouteName());
            $niveaux = $app->getRoute()->db_get()->get_nivaux_etudes();
            $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
            $app->getRoute()->getViews()->pushVar('Niveaux', $app->getRoute()->getFunction()->map_array_to_object($niveaux));
            if(is_null($this->validatedForm) && !is_null($app->getRoute()->getService()->getSessionLogin()) && !empty($app->getRoute()->getService()->getSessionLogin())){
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $activated = false;
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->InputPosts()->set('emailFiltre',$profil->getEmail());
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTitre($ProfilRecord->mpr_titre);
                        array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $app->getRoute()->getViews()->__get('EtudesFormBourse')->setPrenom($ProfilRecord->mpr_prenom);
                        array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $app->getRoute()->getViews()->__get('EtudesFormBourse')->setNom($ProfilRecord->mem_nom);
                        array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $app->getRoute()->getViews()->__get('EtudesFormBourse')->setTelephone($ProfilRecord->mpr_telephone);
                        array_push($exFields, 'telephone');
                    }
                    if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                        $app->getRoute()->getViews()->__get('EtudesFormBourse')->setEmail($ProfilRecord->mpr_email);
                        $app->getRoute()->getViews()->__get('EtudesFormBourse')->setEmail2($ProfilRecord->mpr_email);
                        array_push($exFields, 'email');
                        array_push($exFields, 'email2');
                    }
                    if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                        $app->getRoute()->getViews()->__get('EtudesFormBourse')->setNiveau($ProfilRecord->mpr_niveau);
                        array_push($exFields, 'niveau');
                    }
                    if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){
                        $app->getRoute()->getViews()->__get('EtudesFormBourse')->setSpecialite($ProfilRecord->mpr_specialite);
                        array_push($exFields, 'specialite');
                    }
                    $activated = false;
                }
            }
            $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            $app->getRoute()->getViews()->pushVar('activated', $activated);
        }
        if($app->getRoute()->isViewNameEquals('pre-inscription')) {
            $exFields = isset($exFields) ? $exFields : array();
            $activated = isset($activated) ? $activated : true;
            $pays = $app->getRoute()->db_get()->get_liste_pays($app->getRoute()->getRouteName());
            $cycles = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_cycles_etudes());
            $niveaux = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_nivaux_etudes());
            if(!is_null($this->inputGet->get('pays')) && !empty($this->inputGet->get('pays'))){
                $destination1 = $app->getRoute()->db_get()->get_pays_by_libelle($app->getRoute()->getRouteName(), ucfirst($this->inputGet->get('pays')));
                if(sizeof($destination1)>0) {
                    $preinscription = $app->getRoute()->getViews()->EtudesFormPreinscription;
                    $preinscription->setPaysdestination($destination1[0]['pay_ident']);
                    $app->getRoute()->getViews()->pushVar('EtudesFormPreinscription',$preinscription);
                }
            }
            
            $onglet = array('civilite'=>0,'etudes'=>0,'destination'=>0,'complements'=>0,'attachements'=>0);
            if(is_null($this->validatedForm) || !($this->validatedForm instanceof \forms\EtudesFormPreinscription)){
                 $onglet['civilite'] = 1;
            }
            if(!is_null($this->validatedForm) && $this->validatedForm instanceof \forms\EtudesFormPreinscription){
                foreach ($onglet as $k=>$v){
                    $onglet[$k]=1;
                    if($k==$validatedForm->getOngletActif()){
                        $onglet[$k]=1;
                        break;
                    }
                    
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
            $app->getRoute()->getViews()->pushVar('Pays', $app->getRoute()->getFunction()->map_array_to_object($pays));
            $app->getRoute()->getViews()->pushVar('Onglets', $onglet);
            
            if(is_null($this->validatedForm) && !is_null($app->getRoute()->getService()->getSessionLogin()) && !empty($app->getRoute()->getService()->getSessionLogin())){
                $profil = new \forms\MemberProfilForm();
                $profil->setEmail($app->getRoute()->getService()->getSessionLogin());
                $profilMembre = $app->getRoute()->db_get()->get_member_profil_by_id($profil);
                $app->InputPosts()->set('emailFiltre',$profil->getEmail());
                if(sizeof($profilMembre)>0){
                    $ProfilRecord = (object)$profilMembre[0];
                    if(!is_null($ProfilRecord->mpr_titre) && !empty($ProfilRecord->mpr_titre)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTitre($ProfilRecord->mpr_titre);
                        array_push($exFields, 'titre');
                    }
                    if(!is_null($ProfilRecord->mpr_prenom) && !empty($ProfilRecord->mpr_prenom)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setPrenom($ProfilRecord->mpr_prenom);
                        array_push($exFields, 'prenom');
                    }
                    if(!is_null($ProfilRecord->mpr_nom) && !empty($ProfilRecord->mpr_nom)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNom($ProfilRecord->mpr_nom);
                        array_push($exFields, 'nom');
                    }
                    if(!is_null($ProfilRecord->mpr_telephone) && !empty($ProfilRecord->mpr_telephone)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTelephone1($ProfilRecord->mpr_telephone);
                        array_push($exFields, 'telephone1');
                    }
                    if(!is_null($ProfilRecord->mpr_email) && !empty($ProfilRecord->mpr_email)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setEmail($ProfilRecord->mpr_email);
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setTelephone2($ProfilRecord->mpr_email);
                        array_push($exFields, 'email');
                        array_push($exFields, 'telephone2');
                    }
                    if(!is_null($ProfilRecord->mpr_paysorigine) && !empty($ProfilRecord->mpr_paysorigine)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setOrigine($ProfilRecord->mpr_paysorigine);
                        array_push($exFields, 'origine');
                    }
                    if(!is_null($ProfilRecord->mpr_datenaissance) && !empty($ProfilRecord->mpr_datenaissance)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setDatenaissance($ProfilRecord->mpr_datenaissance);
                        array_push($exFields, 'datenaissance');
                    }
                    if(!is_null($ProfilRecord->mpr_lieunaissance) && !empty($ProfilRecord->mpr_lieunaissance)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setLieunaissance($ProfilRecord->mpr_lieunaissance);
                        array_push($exFields, 'lieunaissance');
                    }
                    if(!is_null($ProfilRecord->mpr_niveau) && !empty($ProfilRecord->mpr_niveau)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setNiveauactuel($ProfilRecord->mpr_niveau);
                        array_push($exFields, 'niveauactuel');
                    }
                    if(!is_null($ProfilRecord->mpr_specialite) && !empty($ProfilRecord->mpr_specialite)){
                        $app->getRoute()->getViews()->__get('EtudesFormPreinscription')->setSpecialitediplome($ProfilRecord->mpr_specialite);
                        array_push($exFields, 'specialitediplome');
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
                    
                    /*if(!is_null($ProfilRecord->mpr_bacannee) && !empty($ProfilRecord->mpr_bacannee)){
                        $validatedForm->setAnneebac($ProfilRecord->mpr_bacannee);
                        array_push($exFields, 'anneebac');
                    }
                    if(!is_null($ProfilRecord->mpr_bacserie) && !empty($ProfilRecord->mpr_bacserie)){
                        $validatedForm->setSeriebac($ProfilRecord->mpr_bacserie);
                        array_push($exFields, 'seriebac');
                    }
                    if(!is_null($ProfilRecord->mpr_bactentatives) && !empty($ProfilRecord->mpr_bactentatives)){
                        $validatedForm->setNombrebac($ProfilRecord->mpr_bactentatives);
                        array_push($exFields, 'nombrebac');
                    }
                    if(!is_null($ProfilRecord->mpr_dernierdiplome) && !empty($ProfilRecord->mpr_dernierdiplome)){
                        $validatedForm->setNomdiplome($ProfilRecord->mpr_dernierdiplome);
                        array_push($exFields, 'nomdiplome');
                    }
                    if(!is_null($ProfilRecord->mpr_diplomeannee) && !empty($ProfilRecord->mpr_diplomeannee)){
                        $validatedForm->setAnneedernierdiplome($ProfilRecord->mpr_diplomeannee);
                        array_push($exFields, 'anneedernierdiplome');
                    }
                    if(!is_null($ProfilRecord->mpr_diplomepays) && !empty($ProfilRecord->mpr_diplomepays)){
                        $validatedForm->setPaysdiplome($ProfilRecord->mpr_diplomepays);
                        array_push($exFields, 'paysdiplome');
                    }
                    if(!is_null($ProfilRecord->mpr_diplomeville) && !empty($ProfilRecord->mpr_diplomeville)){
                        $validatedForm->setVillediplome($ProfilRecord->mpr_diplomeville);
                        array_push($exFields, 'villediplome');
                    }
                    if(!is_null($ProfilRecord->mpr_diplomedomaine) && !empty($ProfilRecord->mpr_diplomedomaine)){
                        $validatedForm->setDomainediplome($ProfilRecord->mpr_diplomedomaine);
                        array_push($exFields, 'domainediplome');
                    }
                    if(!is_null($ProfilRecord->mpr_diplomeetablissement) && !empty($ProfilRecord->mpr_diplomeetablissement)){
                        $validatedForm->setEtablissementdiplome($ProfilRecord->mpr_diplomeetablissement);
                        array_push($exFields, 'etablissementdiplome');
                    }
                    if(!is_null($ProfilRecord->mpr_activiteactuelle) && !empty($ProfilRecord->mpr_activiteactuelle)){
                        $validatedForm->setActiviteactuelle($ProfilRecord->mpr_activiteactuelle);
                        array_push($exFields, 'activiteactuelle');
                    }*/
                    $activated = false;
                }
            }
            $app->getRoute()->getViews()->pushVar('exFields', $exFields);
            $app->getRoute()->getViews()->pushVar('activated', $activated);
        }
        if($app->getRoute()->isViewNameEquals('paiement-frais-dossier')) {
            $operation = ucfirst($this->inputGet->get('operation'));
            $dossier = $this->inputGet->get('cdossier');
            $recordId = explode('-', $dossier)[1];
            $data = array('table'=>'etudes_paiements','ident'=>0,'pkident'=>$recordId,'email'=>'','operation'=>$operation,'reference'=>'');
            $paiement = $app->getRoute()->db_get()->get_all_paiement_candidat((object)$data);
            if(sizeof($paiement)>0) {
                $annee = $app->getRoute()->db_get()->get_annee_academique_courante();
                $paiement = array_merge($paiement[0],$annee);
            }
            $app->getRoute()->getViews()->pushVar('Recu', (object)$paiement);
        }
        if(in_array($app->getRoute()->getViewName(), array('impression-recus','validation-engagement'))) {
            $operation = $this->inputGet->get('operation');
            $dossier = $this->inputGet->get('cdossier');
            $reference = $this->inputGet->get('rpaiement');
            $frm = $this->inputGet->get('cxfrm');
            $rs = $this->inputGet->get('cxrs');
            $recordId = explode('-', $dossier);

            $form = null;
            switch ($operation){
                case 'Preinscriptions':
                    $form = new \forms\EtudesFormPreinscription();
                    break;
                case 'Orientations':
                    $form = new \forms\EtudesFormOrientation();
                    break;
                case 'Bourses':
                    $form = new \forms\EtudesFormBourse();
                    break;
                case 'Logements':
                    $form = new \forms\EtudesFormLogement();
                    break;
                case 'Visas':
                    $form = new \forms\EtudesFormVisa();
                    break;
                case 'Billets':
                    $form = new \forms\EtudesFormBillet();
                    break;
                default :
                    break;
            }
            
            if(!is_null($form)) {
                $form->setIdent($recordId[1]);
                $form->setDossier($dossier);
                $payment = null;
                $data = array('table'=>'etudes_paiements','ident'=>0,'pk_ident'=>$recordId[1],'operation'=>$operation,'reference'=>$reference);
                $paiement = $app->getRoute()->db_get()->get_paiement_candidat((object)$data);
                if(sizeof($paiement)>0) {
                    $niveau = $app->getRoute()->db_get()->get_niveau_by_id($paiement[0]['epd_niveau_etude']);
                    $pays1 = $app->getRoute()->db_get()->get_pays_by_id($paiement[0]['epd_pays_destination']);
                    $pays = $app->getRoute()->db_get()->get_pays_by_id($paiement[0]['epc_pays']);
                    $annee = $app->getRoute()->db_get()->get_annee_academique_courante();
                    $paiement[0]['epd_niveau_etude'] = $niveau[0]['niv_libelle'];
                    $paiement[0]['epd_pays_destination'] = $pays1[0]['pay_libelle'];
                    $paiement[0]['pays_libelle'] = $pays[0]['pay_libelle'];
                    if($paiement[0]['epd_pays_destination2']>0){
                        $pays2 = $app->getRoute()->db_get()->get_pays_by_id($paiement[0]['epd_pays_destination2']);
                        $paiement[0]['epd_pays_destination2'] = $pays2[0]['pay_libelle'];
                    } else {
                        $paiement[0]['epd_pays_destination2']='';
                    }

                    //On transfert les parametres au systeme d'impression
                    if(in_array($app->getRoute()->getViewName(), array('impression-recus'))){
                        $app->getRoute()->getViews()->pushVar('frm',$frm);
                        if($paiement[0]['epc_enquete_bs']=='sites')
                            $paiement[0]['epc_enquete_bs'] = 'via les sites web';
                        if($paiement[0]['epc_enquete_bs']=='reseaux')
                            $paiement[0]['epc_enquete_bs'] = 'via ls réseaux sociaux';
                        if($paiement[0]['epc_enquete_bs']=='amis')
                            $paiement[0]['epc_enquete_bs'] = 'grace à un ami';
                        if($paiement[0]['epc_enquete_bs']=='partenaires')
                            $paiement[0]['epc_enquete_bs'] = 'grace à un partenaire';
                        if($paiement[0]['epc_enquete_bs']=='autres')
                            $paiement[0]['epc_enquete_bs'] = 'par d\autres cannaux';
                    }
                    if(in_array($app->getRoute()->getViewName(), array('validation-engagement'))){
                        $engagement = new \forms\EtudesFormEngagement();
                        if($paiement[0]['epa_representant_nom']!=''){
                            $engagement->setRepresentantnom($paiement[0]['epa_representant_nom']);
                        }
                        if($paiement[0]['epa_representant_tel']!=''){
                            $engagement->setRepresentanttel($paiement[0]['epa_representant_tel']);
                        }
                        if($paiement[0]['epa_parent_tel']!=''){
                            $engagement->setParenttel($paiement[0]['epa_parent_tel']);
                        }
                        if($paiement[0]['epa_approuve']==1){
                            $engagement->setApprouve($paiement[0]['epa_approuve']);
                        }
                        $app->getRoute()->getViews()->pushVar('EtudesFormEngagement',$engagement);
                        if(!is_null($frm) && !is_null($rs) && md5('OK')==$rs){

                        }
                        //On envois le fichier PDF par mail seulement s'il n'a jamais été envoyé
                        if(!is_null($frm) && !is_null($rs) && $rs==md5('OK') && ((md5(1)==$frm && $paiement[0]['epa_engagement_imprime']==0) || (md5(2)==$frm && $paiement[0]['epa_recu_imprime']==0))){
                            $emailParams = $app->getRoute()->db_get()->get_mail_params($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['demandeRecusTpl']);
                            $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['demandeRecusTpl']);
                            $confs = $app->InputConfigs()->get('mail');
                            $contacts = (array)$app->getRoute()->getViews()->FContacts;
                            $datas = $contacts;
                            $confs['DestEmail'] = $paiement[0]['epc_email'];
                            $datas['nom_user'] = $confs['DestName'] = $paiement[0]['epc_prenom'].' '.$paiement[0]['epc_nom'];
                            $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                            $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                            $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                            $attachement = array();
                            if($frm==md5(1)) {
                                $attachement[]= 'temp/'.$operation.'/'.$dossier.'/Engagement-'.$dossier.'.pdf';
                                $datas['type_dossier'] = 'Contrat d\'engagement';
                                $engagement->setEngagementimprime(1);
                            }
                            if($frm==md5(2)) {
                                $attachement[]= 'temp/'.$operation.'/'.$dossier.'/Recus-'.$dossier.'.pdf';
                                $datas['type_dossier'] = 'Recus de paiement';
                                $engagement->setRecuimprime(1);
                            }
                            $datas['code_dossier'] = $dossier;
                            $datas['lien_dossier'] = $app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName())));
                            $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['demandeRecusTpl']);
                            $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                            $objMail = '';
                            $msgMail = '';
                            if(isset($datas['type_dossier']) && $datas['type_dossier']!='')
                                $emailTemplates['ete_objet']=$datas['type_dossier'];
                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail, $attachement)){
                                $engagement->setIdent($paiement[0]['epa_ident']);
                                $engagement->setApprouve(0);
                                $update = $app->getRoute()->db_get()->update_paiement_candidat($engagement);
                                $SMail = new \forms\Stat_mails();
                                $SMail->setOperation('Etudes : Envoi version PDF enngagement');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->addLogs('fichier envoyé avec succès à l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                                $app->setAppMessage('success', 'La version PDF vous a été envoyé par mail, veuillez consulter votre boite');
                            }
                            else {
                                $app->addLogs('Erreur lors de l\'envoi du fichier PDF à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                                $app->setAppMessage('danger', 'Eche lors de la tentative d\'envoi du fichier par mail, reessayez ultérieurement');
                            }
                        }
                    }
                    $payment = (object)array_merge($paiement[0],$annee);
                }
                $app->getRoute()->getViews()->pushVar('Recu', $payment);
            }
        }
        //Temoignage
        $temoignages = $app->getRoute()->db_get()->get_temoignages_by_domaine($app->getRoute()->getRouteName());
        if(sizeof($temoignages)>0){
            $temoignages = $app->getRoute()->getFunction()->map_array_to_object($temoignages);
        }
        $app->getRoute()->getViews()->pushVar('temoignages', $temoignages);
    }    
}

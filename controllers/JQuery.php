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
class JQuery extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        if(!is_null($this->validatedForm)) {
            if($this->validatedForm instanceof \forms\ImmobiliersTypeAnnonces) {
                $ident = $this->inputPost->get('ident');
                if((int)$ident>0){
                    $immo = $app->getRoute()->db_get()->get_type_immobiliers_actif($ident);
                    if(sizeof($immo)==0){
                        $immo = $app->getRoute()->db_get()->get_type_immobiliers_actif($ident,'',0);
                    }
                    if(sizeof($immo)>0){
                        $typeImmo = new \forms\ImmobiliersTypeAnnonces();
                        $typeImmo->setTyp_ident($ident);
                        $typeImmo->setTyp_libelle($this->inputPost->get('libelle'));
                        $typeImmo->setTyp_commentaires($this->inputPost->get('commentaires'));
                        $typeImmo->setTyp_actif(($this->inputPost->get('statut')==true ? 1 : 0));
                        $typeImmo->setTyp_table(null);
                        $update = $app->getRoute()->db_get()->update_type_immobiliers($typeImmo);
                        //$app->getRoute()->getViews()->pushVar('datas', $immo[0]);
                        if($update){
                            $immo[0]['typ_libelle']=$typeImmo->getTyp_libelle();
                            $immo[0]['typ_actif']=$typeImmo->getTyp_actif();
                            $immo[0]['typ_commentaires']=$typeImmo->getTyp_commentaires();
                            $app->getRoute()->getViews()->pushVar('datas', $immo);
                        }
                    }
                }
            }
        }
        else {
            $typImmobiliers = $app->getRoute()->db_get()->get_type_immobiliers_all(new \forms\ImmobiliersTypeAnnonces());
            $app->getRoute()->getViews()->pushVar('datas',$app->getRoute()->getFunction()->map_array_to_object($typImmobiliers));
        }
        if($app->getRoute()->isViewNameEquals('admin-load-object-by-id')){
            $application = $this->inputPost->get('application');
            $objet = $this->inputPost->get('objet');
            $ident = $this->inputPost->get('ident');
            $record = array();
            switch ($objet){
                case "etudes_annees_academiques":
                    $record = $app->getRoute()->db_get()->get_annees_academiques_by_id($ident);
                    break;
                case "pays":
                    $record = $app->getRoute()->db_get()->get_pays_by_id($ident);
                    break;
                case "regions":
                    $record = $app->getRoute()->db_get()->get_region_by_id($ident);
                    break;
                case "villes":
                    $record = $app->getRoute()->db_get()->get_ville_by_id($ident);
                    break;
                case "membres":
                    $user = new \forms\MemberUserForm();
                    $user->setIdent($ident);
                    $record = $app->getRoute()->db_get()->get_member_by_id($user);
                    break;
                case "etudes_cycles":
                    $record = $app->getRoute()->db_get()->get_cycles_by_id($ident);
                case "etudes_niveaux":
                    $record = $app->getRoute()->db_get()->get_niveau_by_id($ident);
                    break;
                default :
                    break;
            }
            $app->getRoute()->getViews()->pushVar('resultat', $record);
        }
        if($app->getRoute()->isViewNameEquals('admin-change-statut-object-by-id')){
            $application = $this->inputPost->get('application');
            $objet = $this->inputPost->get('objet');
            $ident = $this->inputPost->get('ident');
            $champ = $this->inputPost->get('champ');
            $valeur = ($this->inputPost->get('valeur')=='false' ? 0 : ($this->inputPost->get('valeur')=='true' ? 1 : $this->inputPost->get('valeur')));
            $record = 0;$rs = array();
            $datas = array('Table'=>$objet,'identField'=>'','identValue'=>$ident,'fieldName'=>$champ,'fieldValue'=>$valeur);
            switch ($objet){
                case "etudes_annees_academiques":
                    $datas['identField'] = 'eaa_ident';
                    $record = $app->getRoute()->db_get()->update_reord_statut($datas);
                    break;
                case "pays":
                    $datas['identField'] = 'pay_ident';
                    $record = $app->getRoute()->db_get()->update_reord_statut($datas);
                    break;
                case "membres":
                    $datas['identField'] = 'mem_ident';
                    $record = $app->getRoute()->db_get()->update_reord_statut($datas);
                    break;
                case "etudes_cycles":
                    $datas['identField'] = 'etc_ident';
                    $record = $app->getRoute()->db_get()->update_reord_statut($datas);
                    break;
                case "etudes_niveaux":
                    $datas['identField'] = 'niv_ident';
                    $record = $app->getRoute()->db_get()->update_reord_statut($datas);
                    break;
                case "etudes_bourses":
                    $datas['identField'] = 'etb_ident';
                    $record = $app->getRoute()->db_get()->update_reord_statut($datas);
                    break;
                case "etudes_orientations":
                    $datas['identField'] = 'eto_ident';
                    $record = $app->getRoute()->db_get()->update_reord_statut($datas);
                    break;
                case "etudes_logements":
                    $datas['identField'] = 'etl_ident';
                    $record = $app->getRoute()->db_get()->update_reord_statut($datas);
                    break;
                case "voyages_visas":
                    $datas['identField'] = 'vov_ident';
                    $record = $app->getRoute()->db_get()->update_reord_statut($datas);
                    break;
                case "voyages_billets":
                    $datas['identField'] = 'vob_ident';
                    $record = $app->getRoute()->db_get()->update_reord_statut($datas);
                    break;
                default :
                    break;
            }
            if($record>0){
                $rs[] = array('Message'=>'Succès','Code'=>'200');
            }
            $app->getRoute()->getViews()->pushVar('resultat', $rs);
        }
        if($app->getRoute()->isViewNameEquals('admin-delete-object-by-id')){
            $form = new \forms\AdminOperationsForm();
            $form->setIdent($this->inputPost->get('ident'));
            $form->setTable($this->inputPost->get('objet'));
            
            $application = $this->inputPost->get('application');
            
            $rs = array();
            if($form->getTable()=='pays'){                      $form->setDatas('pk_col','pay_ident'); }
            if($form->getTable()=='regions'){                   $form->setDatas('pk_col','reg_ident'); }
            if($form->getTable()=='villes'){                    $form->setDatas('pk_col','vil_ident'); }
            if($form->getTable()=='membres'){                   $form->setDatas('pk_col','mem_ident');            }
            if($form->getTable()=='etudes_annees_academiques'){ $form->setDatas('pk_col','eaa_ident');            }
            if($form->getTable()=='etudes_cycles'){             $form->setDatas('pk_col','etc_ident');            }
            if($form->getTable()=='etudes_niveaux'){             $form->setDatas('pk_col','niv_ident');            }
            $record = $app->getRoute()->db_get()->delete_record_from_table($form);
            if($record>0){
                $rs[] = array('Message'=>'Succès','Code'=>'200');
            }
            $app->getRoute()->getViews()->pushVar('resultat', $rs);
        }
        if($app->getRoute()->isViewNameEquals('admin-update-object')){
            $form = new \forms\AdminOperationsForm();
            $form->setIdent($this->inputPost->get('ident'));
            $form->setTable($this->inputPost->get('objet'));
            $rs = array();
            $record = 0;
            if($form->getTable()=='etudes_annees_academiques'){
                $form->setDatas('eaa_annee_prec', $this->inputPost->get('eaa_annee_prec'));
                $form->setDatas('eaa_annee_suiv', $this->inputPost->get('eaa_annee_suiv'));
                $record = $app->getRoute()->db_get()->update_annees($form);
            }
            if($form->getTable()=='pays'){
                $form->setDatas('pay_libelle', $this->inputPost->get('pay_libelle'));
                $record = $app->getRoute()->db_get()->update_pays($form);
            }
            if($form->getTable()=='regions'){
                $form->setDatas('reg_libelle', $this->inputPost->get('reg_libelle'));
                $record = $app->getRoute()->db_get()->update_regions($form);
            }
            if($form->getTable()=='villes'){
                $form->setDatas('vil_libelle', $this->inputPost->get('vil_libelle'));
                $record = $app->getRoute()->db_get()->update_villes($form);
            }
            if($form->getTable()=='membres'){
                $member = new \forms\MemberUserForm();
                $member->setIdent($this->inputPost->get('ident'));
                $usr = $app->getRoute()->db_get()->get_member($member);
                if($usr->count()==0){
                    $member->setActif(0);
                    $usr = $app->getRoute()->db_get()->get_member($member);
                }
                if($usr->count()>0){
                    $enr = $usr->first()->getObject();
                    $form = new \forms\MemberInscriptionForm ();
                    $form->setIdent($enr->mem_ident);
                    if($enr->mem_email != $this->inputPost->get('mem_email')){
                        $form->setLogin($this->inputPost->get('mem_email'));
                    }
                    if($enr->mem_nom != $this->inputPost->get('mem_nom')){
                        $form->setNom($this->inputPost->get('mem_nom'));
                    }
                    if($enr->mem_prenom != $this->inputPost->get('mem_prenom')){
                        $form->setPrenom($this->inputPost->get('mem_prenom'));
                    }
                    if(!empty($this->inputPost->get('mem_password'))){
                        $form->setPassword($app->getRoute()->getFunction()->generatePassword($this->inputPost->get('mem_password')));
                    }
                    $record = $app->getRoute()->db_get()->update_member($form);
                }
            }
            if($form->getTable()=='etudes_cycles'){
                $form->setDatas('etc_libelle', $this->inputPost->get('etc_libelle'));
                $record = $app->getRoute()->db_get()->update_cycles($form);
            }
            if($form->getTable()=='etudes_niveaux'){
                $form->setDatas('niv_libelle', $this->inputPost->get('niv_libelle'));
                $form->setDatas('niv_code', $this->inputPost->get('niv_code'));
                $record = $app->getRoute()->db_get()->update_niveaux($form);
            }
            if($record>0){
                $rs[] = array('Message'=>'Succès','Code'=>'200');
            }
            $app->getRoute()->getViews()->pushVar('resultat', $rs);
        }
        if($app->getRoute()->isViewNameEquals('admin-save-new-object')){
            $form = new \forms\AdminOperationsForm();
            $form->setDatas('ident', $this->inputPost->get('ident'));
            $form->setTable($this->inputPost->get('objet'));
            $form->setDatas('table', $this->inputPost->get('objet'));
            $rs = array();
            $record = 0;
            if($form->getTable()=='etudes_annees_academiques'){
                $form->setDatas('eaa_annee_prec', $this->inputPost->get('eaa_annee_prec'));
                $form->setDatas('eaa_annee_suiv', $this->inputPost->get('eaa_annee_suiv'));
                $form->setDatas('eaa_annee_actif', 0);
                $record = $app->getRoute()->db_get()->insert_annees($form);
            }
            if($form->getTable()=='pays'){
                $form->setDatas('pay_libelle', $this->inputPost->get('pay_libelle'));
                if($this->inputPost->get('application')=='immobiliers'){
                    $form->setDatas('pay_immobiliers', 1);
                }
                if($this->inputPost->get('application')=='etudes'){
                    $form->setDatas('pay_etudes', 1);
                }
                if($this->inputPost->get('application')=='emplois'){
                    $form->setDatas('pay_emplois', 1);
                }
                if($this->inputPost->get('application')=='voyages'){
                    $form->setDatas('pay_voyages', 1);
                }
                $record = $app->getRoute()->db_get()->insert_pays($form);
            }
            if($form->getTable()=='regions'){
                $form->setDatas('reg_libelle', $this->inputPost->get('reg_libelle'));
                $form->setDatas('reg_pays', $this->inputPost->get('reg_pays'));
                $record = $app->getRoute()->db_get()->insert_regions($form);
            }
            if($form->getTable()=='villes'){
                $form->setDatas('vil_libelle', $this->inputPost->get('vil_libelle'));
                $form->setDatas('vil_region', $this->inputPost->get('vil_region'));
                $record = $app->getRoute()->db_get()->insert_villes($form);
            }
            if($form->getTable()=='etudes_cycles'){
                $form->setDatas('etc_libelle', $this->inputPost->get('etc_libelle'));
                $form->setDatas('etc_actif', 0);
                $record = $app->getRoute()->db_get()->insert_cycles($form);
            }
            if($form->getTable()=='etudes_niveaux'){
                $form->setDatas('niv_libelle', $this->inputPost->get('niv_libelle'));
                $form->setDatas('niv_code', $this->inputPost->get('niv_code'));
                $form->setDatas('niv_cycle', $this->inputPost->get('niv_cycle'));
                $form->setDatas('niv_actif', 0);
                $record = $app->getRoute()->db_get()->insert_niveaux($form);
            }
            if($form->getTable()=='membres'){
                $member = new \forms\MemberUserForm();
                $member->setLogin($this->inputPost->get('mem_email'));
                $usr = $app->getRoute()->db_get()->get_member($member);
                if($usr->count()==0){
                    $member->setActif(0);
                    $usr = $app->getRoute()->db_get()->get_member($member);
                }
                if($usr->count()== 0){
                    $user = new \forms\MemberInscriptionForm();
                    $user->setDateops($app->getRoute()->getFunction()->dateSimple());
                    $user->setNom($this->inputPost->get('mem_nom'));
                    $user->setPrenom($this->inputPost->get('mem_prenom'));
                    $user->setLogin($this->inputPost->get('mem_email'));
                    $user->setPassword($app->getRoute()->getFunction()->generatePassword($this->inputPost->get('mem_password')));
                    $insetedId = $app->getRoute()->db_get()->insert_member($user);
                    if($insetedId>0){
                        //On initialiser le profil de l'utilisateur
                        $profil = new \forms\MemberProfilForm();
                        $profil->setMembre($insetedId);
                        $profil->setEmail($user->getLogin());
                        $insetedProfilId = $app->getRoute()->db_get()->insert_member_profil($profil);
                        //Suite des traiements
                        $updateMember = new \forms\MemberInscriptionForm();
                        $updateMember->setIdent($insetedId);
                        $updateMember->setCodeactivation(sha1('MEM'.$insetedId));
                        $emailParams = $app->getRoute()->db_get()->get_mail_params('all',$app->InputConfigs()->get('mail')['inscriptionTpl']);
                        $emailTemplates = $app->getRoute()->db_get()->get_mail_templates('all',$app->InputConfigs()->get('mail')['inscriptionTpl']);
                        $record = $app->getRoute()->db_get()->get_member_by_id($insetedId); //renvoi du resultat
                        if(sizeof($emailParams)>0 && sizeof($emailTemplates)>0 && $updateMember->getIdent()>0){
                            $update = $app->getRoute()->db_get()->update_member($updateMember);
                            $confs = $app->InputConfigs()->get('mail');
                            $contacts = (array)$app->getRoute()->getViews()->FContacts;
                            $datas = $contacts;
                            $confs['DestEmail'] = $user->getLogin();
                            $datas['nom_user'] = $confs['DestName'] = $user->getPrenom().' '.$user->getNom();
                            $datas['var_app'] = ucfirst($this->inputPost()->get('application'));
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
                                $SMail->setOperation('Admin : Inscription membre');
                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                $SMail->setEmailDest($confs['DestEmail']);
                                $SMail->setEmailObjet($objMail);
                                $SMail->setEmailContenu($msgMail);
                                $SMail->setEmailCopie('');
                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                $app->addLogs('Enregistrement d\'un nouveau membre via admin', \constantes\Constantes::LOG_INFO, __FILE__);
                            }
                        }
                    }
                }
            }
            if($record>0){
                $rs[] = array('Message'=>'Succès','Code'=>'200');
            }
            $app->getRoute()->getViews()->pushVar('resultat', $rs);
        }
        if($app->getRoute()->isViewNameEquals('admin-process-operation')){
            $form = new \forms\AdminOperationsForm();
            $form->setIdent($this->inputPost->get('ident'));
            $form->setTable($this->inputPost->get('objet'));
            $rs = array();
            if($this->inputPost->get('objet')=='email_envoyes'){
                $form->setDatas('identField', 'mai_ident');
                $record = $app->getRoute()->db_get()->get_record_by_id($form);
                if(sizeof($record)>0){
                    if($app->getRoute()->getFunction()->sendAdminMail($record[0])){
                        $rs[] = array('Message'=>'Succès','Code'=>'200');
                    }
                }
            }
            $app->getRoute()->getViews()->pushVar('resultat', $rs);
        }
    }
    
}

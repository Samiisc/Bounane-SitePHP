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
class Administration extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        
        if(!is_null($this->validatedForm)) {
            $validatedForm = $this->validatedForm;
            if($validatedForm instanceof \forms\TraitementDossierForm) {
                if(sizeof($validatedForm->getValidator()->getErrors())==0) {
                    $operation = ucfirst($this->inputPost->get('operation'));
                    $dossier = $this->inputPost->get('dossier');
                    $recordId = explode('-', $dossier)[1];
                    $validatedForm->setPkident($recordId);
                    $paiement = $app->getRoute()->db_get()->get_paiement_candidat_by_ids($validatedForm, $operation);
                    if(sizeof($paiement)>0) {
                        if($paiement['epa_code_edit'] != $validatedForm->getCodeedition()){
                            $validatedForm->getValidator()->addError('erreur', 'code pin édition invalide');
                        }
                        else {
                            if($validatedForm->getAction()=='engagement'){
                                if((int)$paiement['epa_montant']==0 || is_null($paiement['epa_reference']) || trim($paiement['epa_reference'])==''){
                                    $validatedForm->getValidator()->addError('erreur', 'Le contrat d\'engagement ne peut être envoyé avant le paiement');
                                }
                                else {
                                    $app->setAppMessage('success', 'la demande de rappel à été envoyée à l\'utilisateur');
                                    $data = array('table'=>$validatedForm->getTable(),'ident'=>$validatedForm->getIdent(),'pk_ident'=>$recordId,'operation'=>$operation,'reference'=>'');
                                    $dossier = (object)$app->getRoute()->db_get()->get_paiement_candidat((object)$data)[0];
                                    $emailParams = $app->getRoute()->db_get()->get_mail_params('all',$app->InputConfigs()->get('mail')['engagementRappelTpl']);
                                    $emailTemplates = $app->getRoute()->db_get()->get_mail_templates('all',$app->InputConfigs()->get('mail')['engagementRappelTpl']);
                                    $confs = $app->InputConfigs()->get('mail');
                                    $datas = (array)$app->getRoute()->getViews()->FContacts;
                                    $confs['DestEmail'] = $dossier->epc_email;
                                    $datas['nom_user'] = $confs['DestName'] = $dossier->epc_prenom.' '.$dossier->epc_nom;
                                    $datas['var_app'] = ucfirst('etudes');
                                    $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                                    $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                                    $datas['code_dossier'] = $dossier->epc_dossier;
                                    $datas['type_dossier'] = $operation;
                                    $datas['lien_dossier'] = $app->getLink('etudes','validation-engagement',array('PParam'=>array($operation,$dossier->epc_dossier,$dossier->epa_reference)));
                                    $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['engagementRappelTpl']);
                                    $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                                    $objMail = '';
                                    $msgMail = '';
                                    if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                        $SMail = new \forms\Stat_mails();
                                        $SMail->setOperation('Etudes : Demande de validation engagement');
                                        $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                        $SMail->setEmailDest($dossier->epc_email);
                                        $SMail->setEmailObjet($objMail);
                                        $SMail->setEmailContenu($msgMail);
                                        $SMail->setEmailCopie('');
                                        $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                        
                                        $app->setAppMessage('success', 'Le mail été envoyée vers le candidat');
                                        $app->getRoute()->getViews()->pushVar($this->formName, new \forms\TraitementDossierForm());
                                        $app->addLogs('Mail de rappel envoyé à l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                                    }
                                    else {
                                        $app->setAppMessage('danger', 'La demande de rappel non envoyée');
                                    }
                                }
                            }
                            if($validatedForm->getAction()=='paiement'){
                                if((int)$validatedForm->getMontant()==0){
                                    $app->setAppMessage('danger', 'Les données soumises sont incorrecte');
                                    $validatedForm->getValidator()->addError('erreur', 'Le montant saisie doit être supérieur à 0');
                                }
                                else {
                                    //Envoi de la demande de paiement à l'utilisateur
                                    $data = array('table'=>$validatedForm->getTable(),'ident'=>$validatedForm->getIdent(),'pk_ident'=>$recordId,'operation'=>$operation,'reference'=>'');
                                    $enregistrement = $app->getRoute()->db_get()->get_paiement_candidat((object)$data);
                                    //Le dossier existe, on enregistre le montant demandé
                                    if(sizeof($enregistrement)>0){
                                        $engagement = new \forms\EtudesFormEngagement();
                                        $engagement->setIdent($validatedForm->getIdent());
                                        $engagement->setMontant($validatedForm->getMontant());
                                        $engagement->setCreation(date('Y-m-d'));
                                        $rs = $app->getRoute()->db_get()->update_paiement_candidat($engagement);
                                        if($rs==0){
                                            $app->setAppMessage('warning', 'la mise à jour à échouée');
                                        }
                                        else {
                                            $app->setAppMessage('success', 'demande de paiement envoyée');
                                        }
                                    }
                                    $dossier = (object)$enregistrement[0];
                                    $emailParams = $app->getRoute()->db_get()->get_mail_params('all',$app->InputConfigs()->get('mail')['demandePaiementTpl']);
                                    $emailTemplates = $app->getRoute()->db_get()->get_mail_templates('all',$app->InputConfigs()->get('mail')['demandePaiementTpl']);
                                    $confs = $app->InputConfigs()->get('mail');
                                    $datas = (array)$app->getRoute()->getViews()->FContacts;
                                    $confs['DestEmail'] = $dossier->epc_email;
                                    $datas['nom_user'] = $confs['DestName'] = $dossier->epc_prenom.' '.$dossier->epc_nom;
                                    $datas['var_app'] = ucfirst('etudes');
                                    $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                                    $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                                    $datas['var_image_wave'] = '/'.$app->InputConfigs()->get('directories')['public'].'images/wave.jpg';
                                    $datas['var_image_omoney'] = '/'.$app->InputConfigs()->get('directories')['public'].'images/omoney.jpg';
                                    $datas['code_dossier'] = $dossier->epc_dossier;
                                    $datas['type_dossier'] = $operation;
                                    $datas['mnt_paiement'] = $validatedForm->getMontant();
                                    $datas['num_paiement'] = $datas['Paiement'];
                                    $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['demandePaiementTpl']);
                                    $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                                    $objMail = '';
                                    $msgMail = '';
                                    if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                        //Sauvegarde du mail dans l'historique
                                        $SMail = new \forms\Stat_mails();
                                        $SMail->setOperation('Etudes : Demande de paiement');
                                        $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                        $SMail->setEmailDest($dossier->epc_email);
                                        $SMail->setEmailObjet($objMail);
                                        $SMail->setEmailContenu($msgMail);
                                        $SMail->setEmailCopie('');
                                        $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                        $app->setAppMessage('success', 'la demande de paiement à été envoyée au candidat');
                                        $app->getRoute()->getViews()->pushVar($this->formName, new \forms\TraitementDossierForm());
                                        $app->addLogs('Mail de demande de paiement envoyé à l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                                    }
                                    else {
                                        $app->setAppMessage('danger', 'Erreur de traitement de la demande de paiement');
                                    }
                                }
                            }
                            if($validatedForm->getAction()=='enregistrement'){
                                if((int)$validatedForm->getMontant()==0 || trim($validatedForm->getReference())==''){
                                    $app->setAppMessage('danger', 'Données de formulaire invalides');
                                    $validatedForm->getValidator()->addError('erreur', 'Le montant ou la référence sont invalides');
                                }
                                else {
                                    $engagement = new \forms\EtudesFormEngagement();
                                    $engagement->setIdent($validatedForm->getIdent());
                                    $engagement->setPkident($validatedForm->getPkident());
                                    $engagement->setTypepaiement($validatedForm->getMoyenpaiement());
                                    $engagement->setReference(strtolower(trim($validatedForm->getReference())));
                                    $engagement->setMontant($validatedForm->getMontant());
                                    $engagement->setCreation(date('Y-m-d'));
                                    $record = $app->getRoute()->db_get()->update_paiement_candidat($engagement);
                                    if($record>0){
                                        $data = array('table'=>$validatedForm->getTable(),'ident'=>$validatedForm->getIdent(),'pk_ident'=>$validatedForm->getPkident(),'operation'=>$operation,'reference'=>$validatedForm->getReference());
                                        $dossier = (object)$app->getRoute()->db_get()->get_paiement_candidat((object)$data)[0];
                                        $emailParams = $app->getRoute()->db_get()->get_mail_params('all',$app->InputConfigs()->get('mail')['paiementRecuTpl']);
                                        $emailTemplates = $app->getRoute()->db_get()->get_mail_templates('all',$app->InputConfigs()->get('mail')['paiementRecuTpl']);
                                        $confs = $app->InputConfigs()->get('mail');
                                        $datas = (array)$app->getRoute()->getViews()->FContacts;
                                        $confs['DestEmail'] = $dossier->epc_email;
                                        $datas['nom_user'] = $confs['DestName'] = $dossier->epc_prenom.' '.$dossier->epc_nom;
                                        $datas['var_app'] = ucfirst('etudes');
                                        $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                                        $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                                        $datas['code_dossier'] = $dossier->epc_dossier;
                                        $datas['type_dossier'] = $operation;
                                        $datas['moyen_paiement'] = ($validatedForm->getMoyenpaiement()=='wave' ? 'Wave' : ($validatedForm->getMoyenpaiement()=='om' ? 'Orenge money' : ($validatedForm->getMoyenpaiement()=='wu' ? 'Western union' : 'Autre')));
                                        $datas['mnt_paiement'] = $validatedForm->getMontant();
                                        $datas['ref_paiement'] = $validatedForm->getReference();
                                        $datas['lien_dossier'] = $app->getLink('etudes','validation-engagement',array('PParam'=>array($operation,$dossier->epc_dossier,$validatedForm->getReference())));
                                        $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['paiementRecuTpl']);
                                        $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                                        $objMail = '';
					$msgMail = '';
                                        if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                            $SMail = new \forms\Stat_mails();
                                            $SMail->setOperation('Etudes : Reception de paiement');
                                            $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                            $SMail->setEmailDest($dossier->epc_email);
                                            $SMail->setEmailObjet($objMail);
                                            $SMail->setEmailContenu($msgMail);
                                            $SMail->setEmailCopie('');
                                            $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                            $app->getRoute()->getViews()->pushVar($this->formName, new \forms\TraitementDossierForm());
                                            $app->setAppMessage('success', 'Mise à jour réalisée avec succès');
                                            $app->addLogs('Mail de demande de paiement envoyé à l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                                        }
                                        else {
                                            $app->setAppMessage('danger', 'erreurs survenues lors du traitement');
                                            $app->addLogs('Echec de l\'envoi du lien de signature du contrat', \constantes\Constantes::LOG_INFO, __FILE__);
                                        }
                                    }
                                }
                            }
                        }
                    }
                    else {
                        $app->setAppMessage('danger', 'Demande de paiement invalide');
                        $validatedForm->getValidator()->addError('erreur', 'Objet invalide');
                    }
                }
                else {
                    $app->setAppMessage('danger', 'Il existe des erreurs dans votre formulaire');
                }
            }
            if($validatedForm instanceof \forms\AdminOperationsForm){
                echo '<pre/>';
                print_r($validatedForm);die;
            }
        }
        if($app->getRoute()->isViewNameEquals('traitement-annonces')) {
            $typeimmo = ucfirst($this->inputGet->get('typeimmo'));
            $numimmo = (int)$this->inputGet->get('numeroimmo');
            $expiration = $this->inputPost->get('expiration');
            $statut = $this->inputPost->get('statut');
            $annonce = $app->getRoute()->db_get()->get_annonce_by_id($numimmo);
            $bienActif = true;
            $typeBien = $app->getRoute()->db_get()->get_type_immobiliers_actif(0,$typeimmo);
            
            if(sizeof($typeBien)==0){
                $typeBien = $app->getRoute()->db_get()->get_type_immobiliers_actif(0,$typeimmo,0);
                $app->getRoute()->getViews()->pushVar('TypeBien',(object)$typeBien[0]);
                $bienActif = false;
            }
            if(sizeof($typeBien)>0 && sizeof($annonce)>0){
                if($typeBien[0]['typ_libelle']==$annonce['typ_libelle']){
                    if(!is_null($expiration) || (!is_null($statut) && (int)$statut!=$annonce['ann_actif'])){
                        $obj = null;
                        $ann = new \forms\ImmobiliersFormAnnonce();
                        $ann->setAnn_ident($annonce['ann_ident']);
                        $resume = (!is_null($this->inputPost->get('resume')) && !empty($this->inputPost->get('resume'))) ? $this->inputPost->get('resume') : null;
                        $description = (!is_null($this->inputPost->get('description')) && !empty($this->inputPost->get('description'))) ? $this->inputPost->get('description') : null;
                        $libelle = $annonce['typ_libelle'];
                        if(isset($annonce["cli_ident"])){
                            $annonce['typ_libelle'] = 'Autres';
                        }    
                        switch ($annonce['typ_libelle']){
                            case 'Appartements':
                                $obj = new \forms\ImmobiliersFormAppartement();
                                $obj->setApp_ident($annonce['app_ident']);
                                $obj->setApp_expiration($expiration);
                                $obj->setApp_resume($resume);
                                $obj->setApp_description($description);
                                break;
                            case 'Maisons':
                                $obj = new \forms\ImmobiliersFormVillas();
                                $obj->setVill_ident($annonce['vill_ident']);
                                $obj->setVill_expiration($expiration);
                                $obj->setVill_resume($resume);
                                $obj->setVill_description($description);
                                break;
                            case 'Chambres':
                                $obj = new \forms\ImmobiliersFormChambre();
                                $obj->setCha_ident($annonce['cha_ident']);
                                $obj->setCha_expiration($expiration);
                                $obj->setCha_resume($resume);
                                $obj->setCha_description($description);
                                break;
                            case 'Studios':
                                $obj = new \forms\ImmobiliersFormStudio();
                                $obj->setStu_ident($annonce['stu_ident']);
                                $obj->setStu_expiration($expiration);
                                $obj->setStu_resume($resume);
                                $obj->setStu_description($description);
                                break;
                            case 'Terrains':
                                $obj = new \forms\ImmobiliersFormTerrains();
                                $obj->setTer_ident($annonce['ter_ident']);
                                $obj->setTer_expiration($expiration);
                                $obj->setTer_resume($resume);
                                $obj->setTer_description($description);
                                break;
                            case 'Bureaux':
                                $obj = new \forms\ImmobiliersFormBureau();
                                $obj->setBur_ident($annonce['bur_ident']);
                                $obj->setBur_expiration($expiration);
                                $obj->setBur_resume($resume);
                                $obj->setBur_description($description);
                                break;
                            default:
                                $obj = new \forms\ImmobiliersFormClients();
                                $obj->setCli_ident($annonce['cli_ident']);
                                $obj->setCli_expiration($expiration);
                                $obj->setCli_resume($resume);
                                $obj->setCli_description($description);
                                break;
                        }
                        $annonce['typ_libelle'] = $libelle; 
                        $ann->setAnn_objet_annonce($obj);
                        if(!is_null($statut) && (int)$statut!=$annonce['ann_actif']){
                            $ann->setAnn_actif((int)$statut);
                        }
                        if($app->getRoute()->db_get()->update_immobilier_annonce($ann)){
                            $annonce = $app->getRoute()->db_get()->get_annonce_by_id($numimmo);
                            $app->setAppMessage('success', 'Mise à jour effectué');
                        }
                        else {
                            $app->setAppMessage('danger', 'Mise à jour non effectuée');
                        }
                    }
                }
                else {
                    $annonce = array();
                    $app->setAppMessage('danger', 'Le bien immobilier que vous affichez n\'est pas valide, vérifiez l\'url');
                }
            }
            if(isset($annonce['typ_libelle'])){
                $libelle = $annonce['typ_libelle'];
                if(isset($annonce["cli_ident"])){
                    $annonce['typ_libelle'] = 'Autres';
                }
                switch ($annonce['typ_libelle']){
                case 'Appartements':
                    $annonce['resume'] = $annonce['app_resume'];
                    $annonce['description'] = $annonce['app_description'];
                    $annonce['expiration'] = $annonce['app_expiration'];
                    break;
                case 'Chambres':
                    $annonce['resume'] = $annonce['cha_resume'];
                    $annonce['description'] = $annonce['cha_description'];
                    $annonce['expiration'] = $annonce['cha_expiration'];
                    break;
                case 'Studios':
                    $annonce['resume'] = $annonce['stu_resume'];
                    $annonce['description'] = $annonce['stu_description'];
                    $annonce['expiration'] = $annonce['stu_expiration'];
                    break;
                case 'Maisons':
                    $annonce['resume'] = $annonce['vill_resume'];
                    $annonce['description'] = $annonce['vill_description'];
                    $annonce['expiration'] = $annonce['vill_expiration'];
                    break;
                case 'Bureaux':
                    $annonce['resume'] = $annonce['bur_resume'];
                    $annonce['description'] = $annonce['bur_description'];
                    $annonce['expiration'] = $annonce['bur_expiration'];
                    break;
                case 'Terrains':
                    $annonce['resume'] = $annonce['ter_resume'];
                    $annonce['description'] = $annonce['ter_description'];
                    $annonce['expiration'] = $annonce['ter_expiration'];
                    break;
                default :
                    $annonce['resume'] = $annonce['cli_resume'];
                    $annonce['description'] = $annonce['cli_description'];
                    $annonce['expiration'] = $annonce['cli_expiration'];
                    break;
                }
                $annonce['typ_libelle'] = $libelle; 
            }
            $app->getRoute()->getViews()->pushVar('Annonce',(object)$annonce);
            $app->getRoute()->getViews()->pushVar('BienActif',$bienActif);
        }
        if($app->getRoute()->isViewNameEquals('declaration-immobiliere')) {
            //$operation = ucfirst($this->inputGet->get('application'));
            $record = $this->inputGet->get('record');
            $obj = new \forms\ImmobiliersFormFicheDeclaration();
            $obj->setDec_ident((int)$record);
            $declaration = $app->getRoute()->db_get()->get_declaration_immobiliers($obj);
            if(sizeof($declaration)>0){
                $app->getRoute()->getViews()->pushVar('Declaration',(object)$declaration);
            } else {
                $app->getRoute()->getViews()->pushVar('Declaration',null);
            }
        }
        if($app->getRoute()->isViewNameEquals('location-materiels')) {
            //$operation = ucfirst($this->inputGet->get('application'));
            $record = $this->inputGet->get('record');
            $print = $this->inputGet->get('print');
            $obj = new \forms\ImmobiliersFormMateriels();
            $obj->setLocation_ident((int)$record);
            $demandeLoc = $app->getRoute()->db_get()->get_location_immobiliers_by_ids($obj);
            $app->getRoute()->getViews()->pushVar('DemandeLocation',null);
            if(sizeof($demandeLoc)>0){
                $app->getRoute()->getViews()->pushVar('DemandeLocation',(object)$demandeLoc[0]);
            }
            //if(!empty($print)&&$print=='yes'){
                //require_once(__DIR__.'/../tcpdf/tcpdf.php');
                //$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            //}
        }
        if($app->getRoute()->isViewNameEquals('traitement-dossier')) {
            $operation = ucfirst($this->inputGet->get('operation'));
            $dossier = $this->inputGet->get('dossier');
            $recordId = explode('-', $dossier)[1];
            //$data = array('table'=>'etudes_paiements','ident'=>$recordId,'email'=>'','operation'=>$operation,'reference'=>'');
            $data = array('table'=>'etudes_paiements','ident'=>0,'pkident'=>$recordId,'email'=>'','operation'=>$operation,'reference'=>'');
            $paiement[0]=array();
            if($operation=='Preinscriptions'){
                $listIdsPays = $listIdsNiveaux = array();
                $paiement = $app->getRoute()->db_get()->get_all_paiement_candidat((object)$data);
                $paiement[0]['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Preinscriptions/'.$dossier;
                $PKeys = array('epc_origine','epc_pays','epc_delivre_par','epn_pays_diplome','epd_pays_destination','epd_pays_destination2','epc_souscripteur_pays');
                $NKeys = array('epn_niveau_actuel','epd_niveau_etude');
                foreach ($paiement[0] as $key=>$value){
                    if(in_array($key, $PKeys)){
                        array_push($listIdsPays, (int)$paiement[0][$key]);
                    }
                    if(in_array($key, $NKeys)){
                        array_push($listIdsNiveaux, (int)$paiement[0][$key]);
                    }
                }
                $LPays = $app->getRoute()->db_get()->get_pays_by_ids($listIdsPays);
                $LNiveaux = $app->getRoute()->db_get()->get_nivaux_etudes_by_ids($listIdsNiveaux);
                foreach ($LPays as $key=>$value){
                    if($paiement[0]['epc_origine']==$value['pay_ident'])
                        $paiement[0]['epc_origine'] = $value['pay_libelle'];
                    if($paiement[0]['epc_pays']==$value['pay_ident'])
                        $paiement[0]['epc_pays'] = $value['pay_libelle'];
                    if($paiement[0]['epc_delivre_par']==$value['pay_ident'])
                        $paiement[0]['epc_delivre_par'] = $value['pay_libelle'];
                    if($paiement[0]['epn_pays_diplome']==$value['pay_ident'])
                        $paiement[0]['epn_pays_diplome'] = $value['pay_libelle'];
                    if($paiement[0]['epd_pays_destination']==$value['pay_ident'])
                        $paiement[0]['epd_pays_destination'] = $value['pay_libelle'];
                    if($paiement[0]['epd_pays_destination2']==$value['pay_ident'])
                        $paiement[0]['epd_pays_destination2'] = $value['pay_libelle'];
                    if($paiement[0]['epc_souscripteur_pays']==$value['pay_ident'])
                        $paiement[0]['epc_souscripteur_pays'] = $value['pay_libelle'];
                }
                foreach ($LNiveaux as $key=>$value){
                    if($paiement[0]['epn_niveau_actuel']==$value['niv_ident'])
                        $paiement[0]['epn_niveau_actuel'] = $value['niv_libelle'];
                    if($paiement[0]['epd_niveau_etude']==$value['niv_ident'])
                        $paiement[0]['epd_niveau_etude'] = $value['niv_libelle'];
                }                
            }
            if($operation=='Accueil-et-orientation'){
                $data['table'] = 'etudes_orientations';
                $data['dossier'] = $dossier;
                $paiement = $app->getRoute()->db_get()->get_accueil_orientation((object)$data);
                if (sizeof($paiement) > 0) {
                    $paiement[0]['dossier'] = $app->InputConfigs()->get('directories')['tmp'] . 'Orientations/' . $dossier;
                }
            }
            if($operation=='Demande-de-visa'){
                $data['table'] = 'voyages_visas';
                $data['dossier'] = $dossier;
                $paiement = $app->getRoute()->db_get()->get_demande_visa((object)$data);
                if (sizeof($paiement) > 0) {
                    $paiement[0]['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Visas/'.$dossier;
                }
                if(isset($paiement[0]['vov_prise_encharge'])){
                    $paiement[0]['vov_prise_encharge'] = ($paiement[0]['vov_prise_encharge']=='1' ? 'oui' : 'non');
                }
                if(isset($paiement[0]['vov_logement'])){
                    $paiement[0]['vov_logement'] = ($paiement[0]['vov_logement']=='1' ? 'oui' : 'non');
                }
                if(isset($paiement[0]['vov_passeport'])){
                    $paiement[0]['vov_passeport'] = ($paiement[0]['vov_passeport']=='1' ? 'oui' : 'non');
                }
            }
            if($operation=='Achat-billet-avion'){
                $data['table'] = 'voyages_billets';
                $data['dossier'] = $dossier;
                $paiement = $app->getRoute()->db_get()->get_demande_billet((object)$data);
                if (sizeof($paiement) > 0) {
                    $paiement[0]['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Billets/'.$dossier;
                }
                if(isset($paiement[0]['vob_escale'])){
                    $paiement[0]['vob_escale'] = ($paiement[0]['vob_escale']=='1' ? 'oui' : 'non');
                }
                if(isset($paiement[0]['vob_accueil'])){
                    $paiement[0]['vob_accueil'] = ($paiement[0]['vob_accueil']=='1' ? 'oui' : 'non');
                }
            }
            if($operation=='Logement'){
                $data['table'] = 'etudes_logements';
                $data['dossier'] = $dossier;
                $paiement = $app->getRoute()->db_get()->get_demande_logement((object)$data);
                if (sizeof($paiement) > 0) {
                    $paiement[0]['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Logements/'.$dossier;
                }
            }
            if($operation=='Bourses-et-aides'){
                $data['table'] = 'etudes_bourses';
                $data['dossier'] = $dossier;
                $paiement = $app->getRoute()->db_get()->get_demande_bourse((object)$data);
                if (sizeof($paiement) > 0) {
                    $paiement[0]['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Bourses/'.$dossier;
                }
            }
            
            $paiement[0]['fichiers'] = array();
            if(sizeof($paiement)>0 && isset($paiement[0]['dossier']) && is_dir(__DIR__.'/../'.$paiement[0]['dossier'])){
                $scan_arr = scandir(__DIR__.'/../'.$paiement[0]['dossier']);
                $paiement[0]['fichiers'] = array_diff($scan_arr, array('.','..') );
            }
            
            //S'il s'agit d'un téléchargeent
            if(!is_null($this->inputGet->get('dwl'))) {
                $filename = $paiement[0]['dossier'].'/'.$this->inputGet->get('dwl');
                if (file_exists($filename)) {
                        header('Content-Description: File Transfer');
                        header('Content-Type: application/octet-stream');
                        header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
                        header('Expires: 0');
                        header('Cache-Control: must-revalidate');
                        header('Pragma: public');
                        header('Content-Length: ' . filesize($filename));
                        readfile($filename);
                        exit();
                }
            }
                        
            $paiement[0]['operation'] = $this->inputGet->get('operation');
            $app->getRoute()->getViews()->pushVar('Dossier',(object)$paiement[0]);
        }
        if($app->getRoute()->isViewNameEquals('espace-admin')) {
            if(!$app->InputSessions()->get('isAdmin') || !$app->InputSessions()->get('admin')){
                $application = $this->inputGet->get('application');
                $app->setRedirectUri($app->getLink('authentification','acces-admin',array('PParam'=>array($application))));
                $app->setRedirectStatus(true);
            }
            $application = (is_null($this->inputGet->get('application')) || empty($this->inputGet->get('application'))) ? '' : $this->inputGet->get('application');
            $typeObjet = (is_null($this->inputGet->get('typeObjet')) || empty($this->inputGet->get('typeObjet'))) ? '' : $this->inputGet->get('typeObjet'); 
            $commande = (is_null($this->inputGet->get('commande')) || empty($this->inputGet->get('commande'))) ? '' : $this->inputGet->get('commande');
            $Bredcrum['Tableau de bord'][] =  array('route'=>'admin', 'view'=>'espace-admin','label'=>'Tableau de bord ', 'PParam'=>array(),'RParam'=>array());
            $app->getRoute()->getViews()->pushVar('Application',$application);
            $app->getRoute()->getViews()->pushVar('Titre','Mon Espace Admin');
            $tables = array(
                'pays'=>'pays'
                ,'regions'=>'regions'
                ,'villes'=>'villes'
                ,'utilisateurs'=>'membres'
                ,'annees'=>'etudes_annees_academiques'
                ,'cycles'=>'etudes_cycles'
                ,'niveaux'=>'etudes_niveaux'
                ,'demandes-bourses'=>'etudes_bourses'
                ,'demandes-orientations'=>'etudes_orientations'
                ,'demandes-logements'=>'etudes_logements'
                ,'demandes-preinscriptions'=>'etudes_preinscription_civilite'
                ,'demandes-visas'=>'voyages_visas'
                ,'demandes-billets'=>'voyages_billets'
                ,'contrats-engagement'=>''
                ,'demandes-paiement'=>'etudes_paiements'
                ,'type-immobiliers'=>'immobiliers_typeannonces'
                ,'type-annonces'=>'immobiliers_natureannonce'
                ,'declaration-de-biens'=>'immobiliers_declarations'
                ,'nature-de-terrains'=>'immobiliers_terrains_nature'
                ,'type-de-proprietes'=>'immobiliers_terrains_proprietes'
                ,'type-de-valorisations'=>'immobiliers_terrains_valeurs'
                ,'materiels-en-location'=>'immobiliers_materiels'
                ,'demandes-de-materiels'=>'immobiliers_materiels_locations'
                ,'alertes-utilisateurs'=>'immobiliers_alertes'
                ,'demandes-partenaires'=>'contact_partenaires'
                ,'mails-envoyes'=>'email_envoyes');
            $app->getRoute()->getViews()->pushVar('Tables',$tables);
            if(!empty($application)){
                $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst($application),  'PParam'=>array($application), 'RParam'=>array());
            } 
            else {
                //Page principale
                $tables = $app->getRoute()->db_get()->listTables()->all()->getArray();
                $domaines = $app->getRoute()->db_get()->get_domaines();
                $objets = array('commun'=>array());
                foreach ($domaines as $k=>$v){
                    $objets[$v['dom_route']] = array();
                }
                foreach ($tables as $key=>$val){
                    $chartOcc = substr_count($val['Name'], '_');
                    if($chartOcc==0){
                        array_push($objets['commun'], $val['Name']);
                    }
                    else {
                        $ind = substr($val['Name'], 0, strpos($val['Name'], '_'));
                        if(!isset($objets[$ind])){
                            $objets[$ind] = array();
                        }
                        array_push($objets[$ind], substr($val['Name'], strpos($val['Name'], '_')+1));
                    }
                }
                //Récupération des compteurs
                $compteurs = array();
                foreach ($objets as $key=>$val){
                    if($key!='commun'){
                        foreach ($val as $k=>$v){
                            $val[$k] = $key.'_'.$v;
                        }
                    }
                    if(sizeof($val)>0){
                        $datas = $app->getRoute()->db_get()->get_union(array('count(*) as "Nbr"'),$val);
                    }
                    foreach ($val as $k=>$v){
                        $compteurs[$v] = $datas[$k]['Nbr'];
                    }
                }
                $app->getRoute()->getViews()->pushVar('Compteurs',$compteurs);
                $app->getRoute()->getViews()->pushVar('Objets',$objets);
                $app->getRoute()->getViews()->pushVar('NBobjets',sizeof($tables)); 
            }
            if($application=='synchronisation'){
                $xid = (int)$this->inputGet->get('xid');
                $membres1 = $app->getRoute()->db_get()->get_all_member();
                
                if($this->inputGet->get('xid')==md5(0) || $xid>0) {
                    $process = $arret = false;
                    foreach ($membres1 as $key=>$membre){
                        if($membre['mem_ident']==$xid || $key==sizeof($membres1)-1){
                            $arret = true;
                        }
                        if($xid>0 && $membre['mem_ident']==$xid){
                            $process = true;
                        }
                        if($this->inputGet->get('xid')==md5(0)){
                            $process = true;
                        }
                        
                        if($process>0){
                            $MPro = new \forms\MemberProfilForm();
                            $MPro->setMembre($membre['mem_ident']);
                            $MPro->setEmail($membre['mem_email']);
                            $Profil = $app->getRoute()->db_get()->get_member_profil_by_id($MPro);
                            $orientationObject = new \forms\EtudesFormOrientation();
                            $visaObject = new \forms\EtudesFormVisa();
                            $billetObject = new \forms\EtudesFormBillet();
                            $bourseObject = new \forms\EtudesFormBourse();
                            $logementObject = new \forms\EtudesFormLogement();
                            $preinscriptionObject = new \forms\EtudesFormPreinscription();
                            $orientationObject->setEmail($membre['mem_email']);
                            $visaObject->setEmail($membre['mem_email']);
                            $billetObject->setEmail($membre['mem_email']);
                            $bourseObject->setEmail($membre['mem_email']);
                            $logementObject->setEmail($membre['mem_email']);
                            $preinscriptionObject->setEmail($membre['mem_email']);
                            $billet = $app->getRoute()->db_get()->get_last_record($billetObject);
                            $visa = $app->getRoute()->db_get()->get_last_record($visaObject);
                            $logement = $app->getRoute()->db_get()->get_last_record($logementObject);
                            $bourse = $app->getRoute()->db_get()->get_last_record($bourseObject);
                            $orientation = $app->getRoute()->db_get()->get_last_record($orientationObject);
                            $preinscription = $app->getRoute()->db_get()->get_last_record($preinscriptionObject);

                            $ordre = array();
                            if(sizeof($billet)>0){
                                $ordre[$billet[0]['vob_date_creation']]='Billets';
                            }
                            if(sizeof($visa)>0){
                                $ordre[$visa[0]['vov_date_creation']]='Visas';
                            }
                            if(sizeof($logement)>0){
                                $ordre[$logement[0]['etl_date_creation']]='Logements';
                            }
                            if(sizeof($bourse)>0){
                                $ordre[$bourse[0]['etb_date_creation']]='Bourses';
                            }
                            if(sizeof($orientation)>0){
                                $ordre[$orientation[0]['eto_date_creation']]='Orientations';
                            }
                            if(sizeof($preinscription)>0){
                                $ordre[$preinscription[0]['epc_date_creation']]='Preinscriptions';
                            }
                            ksort($ordre);
                            foreach ($ordre as $key=>$value){
                                if($value=='Billets'){
                                    $MPro->setTitre($billet[0]['vob_titre']);
                                    $MPro->setPrenom($billet[0]['vob_prenom']);
                                    $MPro->setNom($billet[0]['vob_nom']);
                                    $MPro->setTelephone($billet[0]['vob_telephone']);
                                }
                                if($value=='Visas'){
                                    $MPro->setTitre($visa[0]['vov_titre']);
                                    $MPro->setPrenom($visa[0]['vov_prenom']);
                                    $MPro->setNom($visa[0]['vov_nom']);
                                    $MPro->setTelephone($visa[0]['vov_telephone']);
                                    $MPro->setPassportfin($visa[0]['vov_expiration_passeport']);
                                }
                                if($value=='Logements'){
                                    $MPro->setTitre($logement[0]['etl_titre']);
                                    $MPro->setPrenom($logement[0]['etl_prenom']);
                                    $MPro->setNom($logement[0]['etl_nom']);
                                    $MPro->setTelephone($logement[0]['etl_telephone']);
                                    $MPro->setNiveau($logement[0]['etl_niveau']);
                                }
                                if($value=='Bourses'){
                                    $MPro->setTitre($bourse[0]['etb_titre']);
                                    $MPro->setPrenom($bourse[0]['etb_prenom']);
                                    $MPro->setNom($bourse[0]['etb_nom']);
                                    $MPro->setTelephone($bourse[0]['etb_telephone']);
                                    $MPro->setNiveau($bourse[0]['etb_niveau']);
                                    $MPro->setSpecialite($bourse[0]['etb_specialite']);
                                }
                                if($value=='Orientations'){
                                    $MPro->setTitre($orientation[0]['eto_titre']);
                                    $MPro->setPrenom($orientation[0]['eto_prenom']);
                                    $MPro->setNom($orientation[0]['eto_nom']);
                                    $MPro->setTelephone($orientation[0]['eto_telephone']);
                                    $MPro->setBacannee($orientation[0]['eto_annee_bac']);
                                    $MPro->setBacserie($orientation[0]['eto_serie_bac']);
                                    $MPro->setBactentatives($orientation[0]['eto_tentative_bac']);
                                    $MPro->setDernierdiplome($orientation[0]['eto_diplome']);
                                    $MPro->setNiveau($orientation[0]['eto_niveau']);
                                    $MPro->setSpecialite($orientation[0]['eto_specialite']);
                                }
                                if($value=='Preinscriptions'){
                                    $MPro->setTitre($preinscription[0]['epc_titre']);
                                    $MPro->setPrenom($preinscription[0]['epc_prenom']);
                                    $MPro->setNom($preinscription[0]['epc_nom']);
                                    $MPro->setTelephone($preinscription[0]['epc_telephone1']);
                                    $MPro->setPaysorigine($preinscription[0]['epc_origine']);
                                    $MPro->setDatenaissance($preinscription[0]['epc_date_naissance']);
                                    $MPro->setLieunaissance($preinscription[0]['epc_lieu_naissance']);
                                    $MPro->setPaysresidence($preinscription[0]['epc_pays']);
                                    $MPro->setVille($preinscription[0]['epc_ville']);
                                    $MPro->setAdresse($preinscription[0]['epc_adresse']);
                                    $MPro->setPapierpays($preinscription[0]['epc_delivre_par']);
                                    $MPro->setPapiertype($preinscription[0]['epc_type_papier']);
                                    $MPro->setPapiernumero($preinscription[0]['epc_numero']);
                                    $MPro->setPapierdebut($preinscription[0]['epc_date_delivrance']);
                                    $MPro->setPapierfin($preinscription[0]['epc_date_expiration']);
                                    $MPro->setBacannee($preinscription[0]['epn_annee_bac']);
                                    $MPro->setBacserie($preinscription[0]['epn_serie_bac']);
                                    $MPro->setBactentatives($preinscription[0]['epn_nombre_bac']);
                                    $MPro->setDernierdiplome($preinscription[0]['epn_nom_diplome']);
                                    $MPro->setNiveau($preinscription[0]['epn_niveau_actuel']);
                                    $MPro->setSpecialite($preinscription[0]['epn_specialite_diplome']);
                                    $MPro->setDiplomeannee($preinscription[0]['epn_annee_dernier_diplome']);
                                    $MPro->setDiplomepays($preinscription[0]['epn_pays_diplome']);
                                    $MPro->setDiplomeville($preinscription[0]['epn_ville_diplome']);
                                    $MPro->setDiplomedomaine($preinscription[0]['epn_domaine_diplome']);
                                    $MPro->setDiplomeetablissement($preinscription[0]['epn_etablissement_diplome']);
                                    $MPro->setActiviteactuelle($preinscription[0]['epn_activite_actuelle']);
                                }
                            }

                            if(sizeof($Profil)>0){
                                $MPro->setIdent($Profil[0]['mpr_ident']);
                                $rs = $app->getRoute()->db_get()->update_member_profil($MPro);
                            }
                            else{
                                $rs = $app->getRoute()->db_get()->insert_member_profil($MPro);
                            }

                            if(isset($rs)){
                                if($rs>0){
                                    $app->setAppMessage('success', 'Synchronisation effectuée');
                                } else {
                                    $app->setAppMessage('danger', 'Erreur, traitement non effectué');
                                }
                            }
                                
                            if($arret){
                                break;
                            }
                        }
                    }
                }
                
                
                $profils = array();
                foreach ($membres1 as $key=>$value){
                    $data = array('id'=>$key+1,'ident'=>$value['mem_ident'],'prenom'=>$value['mem_prenom'],'nom'=>$value['mem_nom'],'modification'=>'','nbrJours'=>-1);
                    $profils[$value['mem_email']] = $data;
                }
                $membres2 = $app->getRoute()->db_get()->get_all_member_profils();
                foreach ($membres2 as $key=>$value){
                    if(isset($profils[$value['mpr_email']])){
                        $profils[$value['mpr_email']]['statut']='warning';
                        $profils[$value['mpr_email']]['modification']=$app->getRoute()->getFunction()->reverseDate($value['mpr_modification']);
                        $nbrJours = $app->getRoute()->getFunction()->dateDiff(date('Y-m-d'),$value['mpr_modification']);
                        $profils[$value['mpr_email']]['nbrJours']=$nbrJours->d;
                    }
                }
                $app->getRoute()->getViews()->pushVar('Profils',$profils);
            }
            switch ($typeObjet){
                case "annonces":
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des annonces');
                    break;
                case "terrains":
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des terrains');
                    break;
                case "materiels":
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des matériels');
                    break;
                /*case "localisations":
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des localisations');
                    break;*/
                case "utilisateurs":
                    $utilisateurs = $app->getRoute()->db_get()->get_all_member();
                    
                    if($application=='immobiliers'){
                        $immoIdents = $app->getRoute()->db_get()->list_utilisateurs_immobiliers();
                        foreach ($utilisateurs as $key=>$value){
                            $utilisateurs[$key]['activity'] = 0;
                            foreach ($immoIdents as $k=>$j){
                                if($value['mem_ident']==$j['mem_ident']){
                                    $utilisateurs[$key]['activity'] = 1;
                                    continue;
                                }
                            }
                        }
                    }
                    if($application=='etudes'){
                        $etuIdents = $app->getRoute()->db_get()->list_utilisateurs_etudes();
                        foreach ($utilisateurs as $key=>$value){
                            $utilisateurs[$key]['activity'] = 0;
                            foreach ($etuIdents as $k=>$j){
                                if($value['mem_ident']==$j['mem_ident']){
                                    $utilisateurs[$key]['activity'] = 1;
                                    continue;
                                }
                            }
                        }
                    }
                    $app->getRoute()->getViews()->pushVar('Utilisateurs',$utilisateurs);
                    $app->getRoute()->getViews()->pushVar('Titre','Liste des utilisateurs immobiliers');
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst($typeObjet),  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    break;
                case "type-immobiliers":
                    $typeImmobiliers = $app->getRoute()->db_get()->get_type_immobiliers_all(new \forms\ImmobiliersTypeAnnonces);
                    $app->getRoute()->getViews()->pushVar('typeImmobiliers',$typeImmobiliers);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des types de biens immobiliers');
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst('Types de biens immobiliers'),  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    break;
                case "type-annonces":
                    $typeAnnonces = $app->getRoute()->db_get()->get_liste_operations();
                    $app->getRoute()->getViews()->pushVar('typeAnnonces',$typeAnnonces);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des types d\'annonces');
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst('Types d\'annonces'),  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    break;
                case "annonces-bailleurs":
                    $annoncesBailleurs = $app->getRoute()->db_get()->get_liste_annonces_bailleurs();
                    $app->getRoute()->getViews()->pushVar('annoncesBailleurs',$annoncesBailleurs);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des annonces de bailleurs');
                    break;
                case "annonces-clients":
                    $annoncesClients = $app->getRoute()->db_get()->get_liste_annonces_clients();
                    $app->getRoute()->getViews()->pushVar('annoncesClients',$annoncesClients);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des annonces de clients');
                    break;
                case "nature-de-terrains":
                    $natureTerrains = $app->getRoute()->db_get()->list_nature_terrains();
                    $app->getRoute()->getViews()->pushVar('natureTerrains',$natureTerrains);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des natures de terrains');
                    break;
                case "type-de-proprietes":
                    $proprieteTerrains = $app->getRoute()->db_get()->list_type_propriete_terrains();
                    $app->getRoute()->getViews()->pushVar('proprieteTerrains',$proprieteTerrains);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des types de propriété de terrains');
                    break;
                case "type-de-valorisations":
                    $valorisationTerrains = $app->getRoute()->db_get()->list_type_valorisation_terrains();
                    $app->getRoute()->getViews()->pushVar('valorisationTerrains',$valorisationTerrains);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des types de valorisations de terrains');
                    break;
                case "declaration-de-biens":
                    $declarationBiens = $app->getRoute()->db_get()->list_declaration_biens();
                    $app->getRoute()->getViews()->pushVar('declarationBiens',$declarationBiens);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des declartion de biens immobiliers');
                    break;
                case "materiels-en-location":
                    $materielLocation = $app->getRoute()->db_get()->list_materiels_location();
                    $app->getRoute()->getViews()->pushVar('materielLocation',$materielLocation);
                    $app->getRoute()->getViews()->pushVar('Titre','Metériels en location');
                    break;
                case "demandes-de-materiels":
                    $demandesMateriels = $app->getRoute()->db_get()->list_demandes_materiels_location();
                    $app->getRoute()->getViews()->pushVar('demandesMateriels',$demandesMateriels);
                    $app->getRoute()->getViews()->pushVar('Titre','Demandes de location de matériels');
                    break;
                case "pays":
                    $listePays = $app->getRoute()->db_get()->get_all_liste_pays();
                    $app->getRoute()->getViews()->pushVar('Pays',$listePays);
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst($typeObjet),  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    $app->getRoute()->getViews()->pushVar('Titre','Liste des pays');
                    break;
                case "regions":
                    $idPays = ((int)$this->inputGet->get('pid')==0 ? 1 : (int)$this->inputGet->get('pid'));
                    $listeRegions = $app->getRoute()->db_get()->get_liste_regions_by_pays($idPays);
                    $app->getRoute()->getViews()->pushVar('Regions',$listeRegions);
                    if(sizeof($listeRegions)==0) {
                        $pays = $app->getRoute()->db_get()->get_pays_by_id($idPays);
                        $listeRegions[0]['pay_libelle'] = 'Inconnu';
                        if(isset($pays[0])){
                            $listeRegions[0]['pay_libelle'] = $pays[0]['pay_libelle'];
                        }
                    }
                    $app->getRoute()->getViews()->pushVar('Titre','Liste des régions pour '.$listeRegions[0]['pay_libelle']);
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst('pays'),  'PParam'=>array($application,'pays'), 'RParam'=>array());
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst($listeRegions[0]['pay_libelle']),  'PParam'=>array($application,$typeObjet), 'RParam'=>array($idPays));
                    break;
                case "villes":
                    $idRegion = ((int)$this->inputGet->get('rid')==0 ? 1 : (int)$this->inputGet->get('rid'));
                    $idPays = ((int)$this->inputGet->get('pid')==0 ? 1 : (int)$this->inputGet->get('pid'));
                    $listeVilles = $app->getRoute()->db_get()->get_liste_villes_by_region($idRegion);
                    $app->getRoute()->getViews()->pushVar('Villes',$listeVilles);
                    $app->getRoute()->getViews()->pushVar('Titre','Région inconnue');
                    if(sizeof($listeVilles)>0) {
                        $app->getRoute()->getViews()->pushVar('Titre','Villes de la région de '.$listeVilles[0]['reg_libelle']);
                    }
                    else {
                        $pays = $app->getRoute()->db_get()->get_pays_by_id($idPays);
                        $region = $app->getRoute()->db_get()->get_region_by_id($idRegion);
                        $listeVilles[0]['pay_libelle'] = 'Inconnu';
                        $listeVilles[0]['reg_libelle'] = 'Inconnu';
                        if(isset($pays[0]))
                            $listeVilles[0]['pay_libelle'] = $pays[0]['pay_libelle'];
                        if(isset($region[0]))
                            $listeVilles[0]['reg_libelle'] = $region[0]['reg_libelle'];
                    }
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst('pays'),  'PParam'=>array($application,'pays'), 'RParam'=>array());
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst($listeVilles[0]['pay_libelle']),  'PParam'=>array($application,'regions'), 'RParam'=>array($idPays));
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst($listeVilles[0]['reg_libelle']),  'PParam'=>array($application,$typeObjet), 'RParam'=>array($idPays,$idRegion));
                    break;
                case "mails-envoyes":
                    $Mails = $app->getRoute()->db_get()->list_mails_envoyes();
                    $app->getRoute()->getViews()->pushVar('Mails',$Mails);
                    $app->getRoute()->getViews()->pushVar('Titre','Mails envoyés');
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> 'Mails',  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    $Dossier = null;
                    if((int)$this->inputGet->get('xid')>0) {
                        $idDemande = (int)$this->inputGet->get('xid');
                        foreach ($Mails as $key=>$value){
                            if($value['mai_ident']==$idDemande){
                                $user = new \forms\MemberUserForm();
                                $user->setLogin($value['mai_destinataire']);
                                $rs = $app->getRoute()->db_get()->get_member_by_id($user);
                                if(sizeof($rs)>0){
                                    $value = array_merge($value,$rs[0]);
                                }
                                $Dossier = (object)$value;
                                break;
                            }
                        }
                    }
                    /*echo '<pre/>';  
                    print_r($Dossier);die;*/
                    $app->getRoute()->getViews()->pushVar('Dossier',$Dossier);
                    break;
                case "alertes-utilisateurs":
                    $AlertesImmo = $app->getRoute()->db_get()->list_immobiliers_alertes();
                    $app->getRoute()->getViews()->pushVar('AlertesImmobiliers',$AlertesImmo);
                    $app->getRoute()->getViews()->pushVar('Titre','Inscrits aux alertes annonces');
                    break;
                case "annees":
                    $ListAnnees = $app->getRoute()->db_get()->list_annees_academiques();
                    $app->getRoute()->getViews()->pushVar('ListAnnees',$ListAnnees);
                    $app->getRoute()->getViews()->pushVar('Titre','Années académiques');
                    break;
                case "cycles":
                    $ListCycles = $app->getRoute()->db_get()->list_cycles_academiques();
                    $app->getRoute()->getViews()->pushVar('ListCycles',$ListCycles);
                    $app->getRoute()->getViews()->pushVar('Titre','Cycles académiques');
                    break;
                case "niveaux":
                    $idCycle = (int)$this->inputGet->get('xid');
                    $cycle = $app->getRoute()->db_get()->get_cycles_by_id($idCycle);
                    $ListNiveaux = $app->getRoute()->db_get()->get_niveaux_academique_by_cycle($idCycle);
                    $label = 'Unknown';
                    if(sizeof($cycle)>0){
                        $label = $cycle[0]['etc_libelle'];
                    }
                    $app->getRoute()->getViews()->pushVar('ListNiveaux',$ListNiveaux);
                    $app->getRoute()->getViews()->pushVar('Titre','Niveaux éducatif'.(isset($cycle[0]) ? ' - '.$label : ''));
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst('Cycles'),  'PParam'=>array($application,'cycles'), 'RParam'=>array());
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> ucfirst($label),  'PParam'=>array($application,'niveaux'), 'RParam'=>array('xid'=>$idCycle));
                    break;
                case "demandes-bourses":
                    $demandesBourses = $app->getRoute()->db_get()->list_demandes_bourses();
                    $app->getRoute()->getViews()->pushVar('demandesBourses',$demandesBourses);
                    $app->getRoute()->getViews()->pushVar('Titre','Demandes de bourses');
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> 'Bourses & aides',  'PParam'=>array($application,'demandes-bourses'), 'RParam'=>array());
                    $paiement = null;
                    if((int)$this->inputGet->get('xid')>0) {
                        $idDemande = (int)$this->inputGet->get('xid');
                        foreach ($demandesBourses as $key=>$value){
                            if($value['etb_ident']==$idDemande){
                                $paiement = $value;
                                $paiement['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Bourses/'.$value['etb_dossier'];
                                break;
                            }
                        }
                        $paiement['fichiers'] = array();
                        if(sizeof($paiement)>0 && isset($paiement['dossier']) && is_dir(__DIR__.'/../'.$paiement['dossier'])){
                            $scan_arr = scandir(__DIR__.'/../'.$paiement['dossier']);
                            $paiement['fichiers'] = array_diff($scan_arr, array('.','..') );
                        }
                        $paiement['operation'] = $this->inputGet->get('operation');
                        $paiement = (object)$paiement;
                    }
                    $app->getRoute()->getViews()->pushVar('Dossier',$paiement);
                    break;
                case "demandes-orientations":
                    $demandesOrientations = $app->getRoute()->db_get()->list_demandes_orientations();
                    $app->getRoute()->getViews()->pushVar('demandesOrientations',$demandesOrientations);
                    $app->getRoute()->getViews()->pushVar('Titre','Demandes d\'orientations');
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> 'Demandes d\'orientation',  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    $paiement = null;
                    if((int)$this->inputGet->get('xid')>0) {
                        $idDemande = (int)$this->inputGet->get('xid');
                        foreach ($demandesOrientations as $key=>$value){
                            if($value['eto_ident']==$idDemande){
                                $paiement = $value;
                                $paiement['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Orientations/'.$value['eto_dossier'];
                                break;
                            }
                        }
                        $paiement['fichiers'] = array();
                        if(sizeof($paiement)>0 && isset($paiement['dossier']) && is_dir(__DIR__.'/../'.$paiement['dossier'])){
                            $scan_arr = scandir(__DIR__.'/../'.$paiement['dossier']);
                            $paiement['fichiers'] = array_diff($scan_arr, array('.','..') );
                        }
                        $paiement['operation'] = $this->inputGet->get('operation');
                        $paiement = (object)$paiement;
                    }
                    $app->getRoute()->getViews()->pushVar('Dossier',$paiement);
                    break;
                case "demandes-logements":
                    $demandesLogements = $app->getRoute()->db_get()->list_demandes_logements();
                    $app->getRoute()->getViews()->pushVar('demandesLogements',$demandesLogements);
                    $app->getRoute()->getViews()->pushVar('Titre','Demandes de logement');
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> 'Demandes de logements',  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    $paiement = null;
                    if((int)$this->inputGet->get('xid')>0) {
                        $idDemande = (int)$this->inputGet->get('xid');
                        foreach ($demandesLogements as $key=>$value){
                            if($value['etl_ident']==$idDemande){
                                $paiement = $value;
                                $paiement['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Logements/'.$value['etl_dossier'];
                                break;
                            }
                        }
                        $paiement['fichiers'] = array();
                        if(sizeof($paiement)>0 && isset($paiement['dossier']) && is_dir(__DIR__.'/../'.$paiement['dossier'])){
                            $scan_arr = scandir(__DIR__.'/../'.$paiement['dossier']);
                            $paiement['fichiers'] = array_diff($scan_arr, array('.','..') );
                        }
                        $paiement['operation'] = $this->inputGet->get('operation');
                        $paiement = (object)$paiement;
                    }
                    $app->getRoute()->getViews()->pushVar('Dossier',$paiement);
                    break;
                case "demandes-preinscriptions":
                    $demandesPreinscriptions = $app->getRoute()->db_get()->list_demandes_preinscriptions();
                    $app->getRoute()->getViews()->pushVar('demandesPreinscriptions',$demandesPreinscriptions);
                    $app->getRoute()->getViews()->pushVar('Titre','Demandes de préinscription');
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> 'Préinscription',  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    $paiement = null;
                    if((int)$this->inputGet->get('xid')>0) {
                        $listIdsPays = $listIdsNiveaux = array();
                        $data = array('table'=>'etudes_paiements','ident'=>0,'pkident'=>(int)$this->inputGet->get('xid'),'email'=>'','operation'=>'Preinscriptions','reference'=>'');
                        $Preinscription = $app->getRoute()->db_get()->get_all_paiement_candidat((object)$data);
                        if (sizeof($Preinscription)>0){
                            $paiement = $Preinscription[0];
                            $paiement['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Preinscriptions/'.$Preinscription[0]['epc_dossier'];
                        }
                        //echo '<pre/>';
                        //var_dump($Preinscription);die;
                        $PKeys = array('epc_origine','epc_pays','epc_delivre_par','epn_pays_diplome','epd_pays_destination','epd_pays_destination2','epc_souscripteur_pays');
                        $NKeys = array('epn_niveau_actuel','epd_niveau_etude');
                        foreach ($paiement as $key=>$value){
                            if(in_array($key, $PKeys)){
                                array_push($listIdsPays, (int)$paiement[$key]);
                            }
                            if(in_array($key, $NKeys)){
                                array_push($listIdsNiveaux, (int)$paiement[$key]);
                            }
                        }
                        $LPays = $app->getRoute()->db_get()->get_pays_by_ids($listIdsPays);
                        $LNiveaux = $app->getRoute()->db_get()->get_nivaux_etudes_by_ids($listIdsNiveaux);
                        foreach ($LPays as $key=>$value){
                            if($paiement['epc_origine']==$value['pay_ident'])
                                $paiement['epc_origine'] = $value['pay_libelle'];
                            if($paiement['epc_pays']==$value['pay_ident'])
                                $paiement['epc_pays'] = $value['pay_libelle'];
                            if($paiement['epc_delivre_par']==$value['pay_ident'])
                                $paiement['epc_delivre_par'] = $value['pay_libelle'];
                            if($paiement['epn_pays_diplome']==$value['pay_ident'])
                                $paiement['epn_pays_diplome'] = $value['pay_libelle'];
                            if($paiement['epd_pays_destination']==$value['pay_ident'])
                                $paiement['epd_pays_destination'] = $value['pay_libelle'];
                            if($paiement['epd_pays_destination2']==$value['pay_ident'])
                                $paiement['epd_pays_destination2'] = $value['pay_libelle'];
                            if($paiement['epc_souscripteur_pays']==$value['pay_ident'])
                                $paiement['epc_souscripteur_pays'] = $value['pay_libelle'];
                        }
                        foreach ($LNiveaux as $key=>$value){
                            if($paiement['epn_niveau_actuel']==$value['niv_ident'])
                                $paiement['epn_niveau_actuel'] = $value['niv_libelle'];
                            if($paiement['epd_niveau_etude']==$value['niv_ident'])
                                $paiement['epd_niveau_etude'] = $value['niv_libelle'];
                        }
                        $paiement['fichiers'] = array();
                        if(sizeof($paiement)>0 && isset($paiement['dossier']) && is_dir(__DIR__.'/../'.$paiement['dossier'])){
                            $scan_arr = scandir(__DIR__.'/../'.$paiement['dossier']);
                            $paiement['fichiers'] = array_diff($scan_arr, array('.','..') );
                        }
                        
                        $paiement['operation'] = $this->inputGet->get('operation');
                        $paiement = (object)$paiement;
                    }
                    $app->getRoute()->getViews()->pushVar('Dossier',$paiement);
                    break;
                case "demandes-visas":
                    $demandesVisas = $app->getRoute()->db_get()->list_demandes_visas();
                    $app->getRoute()->getViews()->pushVar('demandesVisas',$demandesVisas);
                    $app->getRoute()->getViews()->pushVar('Titre','Demandes de visas');
                    
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> 'Visas',  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    $paiement = null;
                    if((int)$this->inputGet->get('xid')>0) {
                        $idDemande = (int)$this->inputGet->get('xid');
                        foreach ($demandesVisas as $key=>$value){
                            if($value['vov_ident']==$idDemande){
                                $paiement = $value;
                                $paiement['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Visas/'.$value['vov_dossier'];
                                break;
                            }
                        }
                        $paiement['fichiers'] = array();
                        if(sizeof($paiement)>0 && isset($paiement['dossier']) && is_dir(__DIR__.'/../'.$paiement['dossier'])){
                            $scan_arr = scandir(__DIR__.'/../'.$paiement['dossier']);
                            $paiement['fichiers'] = array_diff($scan_arr, array('.','..') );
                        }
                        $paiement['operation'] = $this->inputGet->get('operation');
                        $paiement = (object)$paiement;
                    }
                    $app->getRoute()->getViews()->pushVar('Dossier',$paiement);
                    break;
                case "demandes-billets":
                    $demandesBillets = $app->getRoute()->db_get()->list_demandes_billets();
                    $app->getRoute()->getViews()->pushVar('demandesBillets',$demandesBillets);
                    $app->getRoute()->getViews()->pushVar('Titre','Demandes de billets d\'avion');
                    
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> 'Billets',  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    $paiement = null;
                    if((int)$this->inputGet->get('xid')>0) {
                        $idDemande = (int)$this->inputGet->get('xid');
                        foreach ($demandesBillets as $key=>$value){
                            if($value['vob_ident']==$idDemande){
                                $paiement = $value;
                                $paiement['dossier'] = $app->InputConfigs()->get('directories')['tmp'].'Billets/'.$value['vob_dossier'];
                                break;
                            }
                        }
                        $paiement['fichiers'] = array();
                        if(sizeof($paiement)>0 && isset($paiement['dossier']) && is_dir(__DIR__.'/../'.$paiement['dossier'])){
                            $scan_arr = scandir(__DIR__.'/../'.$paiement['dossier']);
                            $paiement['fichiers'] = array_diff($scan_arr, array('.','..') );
                        }
                        $paiement['operation'] = $this->inputGet->get('operation');
                        $paiement = (object)$paiement;
                    }
                    $app->getRoute()->getViews()->pushVar('Dossier',$paiement);
                    break;
                case "contact-utilisateurs":
                    $contactForm = $app->getRoute()->db_get()->list_contact_utilisateurs();
                    $app->getRoute()->getViews()->pushVar('ContactUtilisateurs',$contactForm);
                    $app->getRoute()->getViews()->pushVar('Titre','Liste des mails utilisateurs');
                    break;
                case "demandes-partenaires":
                    $part = new \forms\PartenaireContactForm();
                    $partenariatForm = $app->getRoute()->db_get()->list_contact_partenariat($part);
                    $app->getRoute()->getViews()->pushVar('DemandesPartenariat',$partenariatForm);
                    $app->getRoute()->getViews()->pushVar('Titre','Demandes de partenariat');
                    $Bredcrum['Tableau de bord'][] = array('route'=>'admin', 'view'=>'espace-admin','label'=> 'Partenariat',  'PParam'=>array($application,$typeObjet), 'RParam'=>array());
                    $Dossier = null;
                    if((int)$this->inputGet->get('xid')>0) {
                        $idDemande = (int)$this->inputGet->get('xid');
                        foreach ($partenariatForm as $key=>$value){
                            if($value['cpa_ident']==$idDemande){
                                $Dossier = (object)$value;
                                break;
                            }
                        }
                        //Passage de la demande au statut LU
                        if(!is_null($Dossier) && $Dossier->cpa_lu==0){
                            $part->setIdent($Dossier->cpa_ident);
                            $part->setLu(1);
                            $maj = $app->getRoute()->db_get()->update_contact_partenariat($part);
                            if($maj==0){
                                $app->setAppMessage('warning', 'Le passage à l\'état lu à échoé');
                            }
                        }
                    }
                    //echo '<pre/>';  
                    //print_r($Dossier);die;
                    $app->getRoute()->getViews()->pushVar('Dossier',$Dossier);
                    break;
                default :
                    break;
            }
            $app->getRoute()->getViews()->pushVar('Bredcrum',$Bredcrum);
        }
        if($app->getRoute()->isViewNameEquals('immobiliers-dashboard')) {
            $action = $this->inputGet->get('action');
            $app->getRoute()->getViews()->pushVar('action',$action);
            $app->getRoute()->getViews()->pushVar('titre','Panneau de contrôle');
            switch ($action){
                case "utilisateurs":
                    $utilisateurs = $app->getRoute()->db_get()->list_utilisateurs_immobiliers();
                    $app->getRoute()->getViews()->pushVar('Utilisateurs',$utilisateurs);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des utilisateurs');
                    break;
                case "type-immobiliers":
                    $typeImmobiliers = $app->getRoute()->db_get()->get_type_immobiliers_all(new \forms\ImmobiliersTypeAnnonces);
                    $app->getRoute()->getViews()->pushVar('typeImmobiliers',$typeImmobiliers);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des types de biens immobiliers');
                    break;
                case "type-annonces":
                    $typeAnnonces = $app->getRoute()->db_get()->get_liste_operations();
                    $app->getRoute()->getViews()->pushVar('typeAnnonces',$typeAnnonces);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des types d\'annonces');
                    break;
                case "annonces-bailleurs":
                    $annoncesBailleurs = $app->getRoute()->db_get()->get_liste_annonces_bailleurs();
                    $app->getRoute()->getViews()->pushVar('annoncesBailleurs',$annoncesBailleurs);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des annonces de bailleurs');
                    break;
                case "annonces-clients":
                    $annoncesClients = $app->getRoute()->db_get()->get_liste_annonces_clients();
                    $app->getRoute()->getViews()->pushVar('annoncesClients',$annoncesClients);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des annonces de clients');
                    break;
                case "nature-de-terrains":
                    $natureTerrains = $app->getRoute()->db_get()->list_nature_terrains();
                    $app->getRoute()->getViews()->pushVar('natureTerrains',$natureTerrains);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des natures de terrains');
                    break;
                case "type-de-proprietes":
                    $proprieteTerrains = $app->getRoute()->db_get()->list_type_propriete_terrains();
                    $app->getRoute()->getViews()->pushVar('proprieteTerrains',$proprieteTerrains);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des types de propriété de terrains');
                    break;
                case "type-de-valorisations":
                    $valorisationTerrains = $app->getRoute()->db_get()->list_type_valorisation_terrains();
                    $app->getRoute()->getViews()->pushVar('valorisationTerrains',$valorisationTerrains);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des types de valorisations de terrains');
                    break;
                case "declaration-de-biens":
                    $declarationBiens = $app->getRoute()->db_get()->list_declaration_biens();
                    $app->getRoute()->getViews()->pushVar('declarationBiens',$declarationBiens);
                    $app->getRoute()->getViews()->pushVar('Titre','Gestion des declartion de biens immobiliers');
                    break;
                case "materiels-en-location":
                    $materielLocation = $app->getRoute()->db_get()->list_materiels_location();
                    $app->getRoute()->getViews()->pushVar('materielLocation',$materielLocation);
                    $app->getRoute()->getViews()->pushVar('Titre','Metériels en location');
                    break;
                case "demandes-de-materiels":
                    $demandesMateriels = $app->getRoute()->db_get()->list_demandes_materiels_location();
                    $app->getRoute()->getViews()->pushVar('demandesMateriels',$demandesMateriels);
                    $app->getRoute()->getViews()->pushVar('Titre','Demandes de location de matériels');
                    break;
                case "pays":
                    $listePays = $app->getRoute()->db_get()->get_all_liste_pays();
                    $app->getRoute()->getViews()->pushVar('Pays',$listePays);
                    $app->getRoute()->getViews()->pushVar('Titre','Liste des pays actifs');
                    break;
                case "regions":
                    $idPays = ((int)$this->inputGet->get('pid')==0 ? 1 : (int)$this->inputGet->get('pid'));
                    $listeRegions = $app->getRoute()->db_get()->get_liste_regions_by_pays($idPays);
                    $app->getRoute()->getViews()->pushVar('Regions',$listeRegions);
                    if(sizeof($listeRegions)>0) {
                        $app->getRoute()->getViews()->pushVar('Titre','Liste des régions pour '.$listeRegions[0]['pay_libelle']);
                    } else {
                        $app->getRoute()->getViews()->pushVar('Titre','Liste des régions, "Pays inconnu"');
                    }
                    break;
                case "villes":
                    $idRegion = ((int)$this->inputGet->get('rid')==0 ? 1 : (int)$this->inputGet->get('rid'));
                    $listeVilles = $app->getRoute()->db_get()->get_liste_villes_by_region($idRegion);
                    $app->getRoute()->getViews()->pushVar('Villes',$listeVilles);
                    $app->getRoute()->getViews()->pushVar('Titre','Liste des villes, "Région inconnue"');
                    if(sizeof($listeVilles)>0) {
                        $app->getRoute()->getViews()->pushVar('Titre','Villes pour la région de '.$listeVilles[0]['reg_libelle']);
                    }
                    break;
                case "mails-envoyes":
                    $Mails = $app->getRoute()->db_get()->list_mails_envoyes();
                    $app->getRoute()->getViews()->pushVar('Mails',$Mails);
                    $app->getRoute()->getViews()->pushVar('Titre','Liste des mails envoyés');
                    break;
                case "alertes-utilisateurs":
                    $AlertesImmo = $app->getRoute()->db_get()->list_immobiliers_alertes();
                    $app->getRoute()->getViews()->pushVar('AlertesImmobiliers',$AlertesImmo);
                    $app->getRoute()->getViews()->pushVar('Titre','Liste des inscrits aux alertes annonces');
                    break;
                case "contact-utilisateurs":
                    $contactForm = $app->getRoute()->db_get()->list_contact_utilisateurs();
                    $app->getRoute()->getViews()->pushVar('ContactUtilisateurs',$contactForm);
                    $app->getRoute()->getViews()->pushVar('Titre','Liste des mails utilisateurs');
                    break;
                default :
                    break;
            }
        }
    }
}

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
class Immobiliers extends \controllers\Application {
    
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
            if(
                $this->validatedForm instanceof \forms\ImmobiliersFiltreAppartements || 
                $this->validatedForm instanceof \forms\ImmobiliersFiltreChambres || 
                $this->validatedForm instanceof \forms\ImmobiliersFiltreStudios ||
                $this->validatedForm instanceof \forms\ImmobiliersFiltreVillas ||
                $this->validatedForm instanceof \forms\ImmobiliersFiltreTerrains ||
                $this->validatedForm instanceof \forms\ImmobiliersFiltreBureaux
            ) {
                $app->getRoute()->getViews()->pushVar('Filter', $this->validatedForm);
                $this->persisteSearchFormValues($searchForm, $this->validatedForm);
                $app->getRoute()->getViews()->pushVar('ImmobiliersSearchForm',$searchForm);
            }
            
            if($this->validatedForm instanceof \forms\ImmobiliersAlerteForm) {
                if(sizeof($this->validatedForm->getValidator()->getErrors())==0){
                    $insert = true;
                    $modified = false;
                    $record = $app->getRoute()->db_get()->get_alerte_member($this->validatedForm);
                    if(sizeof($record)>0){
                        foreach ($record as $key=>$value){
                            $rs = (object)$value;
                            if($this->validatedForm->getOperation()==$rs->ale_nature &&
                                $this->validatedForm->getImmobilier()==$rs->ale_type &&
                                $this->validatedForm->getRegion()==$rs->ale_region && 
                                $this->validatedForm->getVille()==$rs->ale_ville && 
                                $this->validatedForm->getQuartier()==$rs->ale_quartier)
                            {
                                $app->setAppMessage('danger', 'Vous avez déja une alerte existante avec les mêmes options');
                                $insert = false;
                                break;
                            }
                        }
                    }
                    if($insert){
                        $modified = $app->getRoute()->db_get()->record_alerte_member($this->validatedForm);
                    }
                    if($modified){
                        $emailParams = $app->getRoute()->db_get()->get_mail_params($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['immoAlerteAnnonceTpl']);
                        $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['immoAlerteAnnonceTpl']);
                        if((int)$this->inputGet->get('recordId')>0){
                            $this->reload_announce_item($app, $this->inputGet->get('recordId'));
                        }
                        $confs = $app->InputConfigs()->get('mail');
                        $confs['DestEmail'] = $this->validatedForm->getEmail();
                        $annonce = (array)$app->getRoute()->getViews()->Annonce;
                        $contacts = (array)$app->getRoute()->getViews()->FContacts;
                        $datas = array_merge($annonce, $contacts);
                        $datas['nom_user'] = $this->validatedForm->getPseudo();
                        $datas['var_app'] = $app->getRoute()->getRouteName();
                        $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                        $datas['domaine_name'] = $app->InputConfigs()->get('factory_headers')['Base'];
                        if(isset($datas['ann_ident'])){
                            $datas['var_immo_lien_Ann'] = $app->getLink('immobiliers','details-annonce',array('RParam'=>array($datas['ann_ident'])));
                        }
                        if(isset($datas['ann_region'])){
                            $datas['var_immo_lien_reg'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('regionId'=>$datas['ann_region'])));
                        }
                        if(isset($datas['ann_ville'])){
                            $datas['var_immo_lien_vil'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('villeId'=>$datas['ann_ville'])));
                        }
                        if(isset($datas['ann_quartier'])){
                            $datas['var_immo_lien_qua'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('quartierId'=>$datas['ann_quartier'])));
                        }
                        if(isset($datas['ann_vignettes']) && sizeof($datas['ann_vignettes'])>0){
                            $datas['var_immo_image'] = '/'.$app->InputConfigs()->get('directories')['public'].'images/'.$datas['ann_vignettes'][0]['bib_nom_objet'];
                        }

                        $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);
                        $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['immoAlerteAnnonceTpl']);
                        $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                        $objMail = '';
                        $msgMail = '';
                        if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                            $SMail = new \forms\Stat_mails();
                            $SMail->setOperation('Immobiliers : Activation d\'une alerte');
                            $SMail->setEmailExp($emailParams['epa_email_envoi']);
                            $SMail->setEmailDest($confs['DestEmail']);
                            $SMail->setEmailObjet($objMail);
                            $SMail->setEmailContenu($msgMail);
                            $SMail->setEmailCopie('');
                            $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                            $app->getRoute()->getViews()->pushVar($this->formName, new \forms\MemberInscriptionForm());
                            $app->setAppMessage('success', 'Merci pour votre confiance, votre alerte mail à été prise en compte');
                            $app->addLogs('Envoi d\'une alerte mail immobiliere à un utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                        }
                        else {
                            $app->setAppMessage('danger', 'Erreur survenue lors de l\'envoi du mail');
                        }
                    }
                }
                else {
                    $this->reload_announce_item($app, $this->inputGet->get('recordId'));
                }
            }
            if($this->validatedForm instanceof \forms\ImmobiliersFormFicheDeclaration) {
                if(sizeof($this->validatedForm->getValidator()->getErrors())==0){
                    $inserted = $app->getRoute()->db_get()->record_declaration_immobiliers($this->validatedForm);
                    if($inserted){
                        //Envois du message à l'administrateur pour activation de l'annonce
                        $confs = $app->InputConfigs()->get('mail');
                        $emailParams['epa_login'] = $confs['EpaLogin'];
                        $emailParams['epa_password'] = $confs['EpaPassword'];
                        $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                        $emailParams['epa_nom_envoi'] = 'Boubane Services';
                        $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                        $emailTemplates['ete_html']= $confs['EpaHtml'];
                        $emailTemplates['ete_objet']= 'Declaration de bien immobilier';
                        $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> l\'utilisteur <b>'.$this->validatedForm->getDec_bailleur_prenom().' '.$this->validatedForm->getDec_bailleur_nom().'</b> vient de vous envoyer une déclaration de bien immobilier dans le site. </p><p> Veuillez vous connecter à la plateforme en cliquant sur : <a href="'.$app->getLink('admin','declaration-immobiliere',array('PParam'=>array($app->getRoute()->getRouteName(),$inserted))).'">Traitement déclaration</a> pour poursuivre le traitement du dossier.</p><p>Cordialement<br/>Boubane Services</p>';
                        $confs['DestEmail'] = $confs['EpaDestImmo'];
                        $confs['DestName'] = 'Boubane services';
                        $objMail = '';
                        $msgMail = '';
                        if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                            $SMail = new \forms\Stat_mails();
                            $SMail->setOperation('Immobiliers : Declaration de bien immobiliers');
                            $SMail->setEmailExp($this->validatedForm->getDec_bailleur_adresse_email());
                            $SMail->setEmailDest($confs['DestEmail']);
                            $SMail->setEmailObjet($objMail);
                            $SMail->setEmailContenu($msgMail);
                            $SMail->setEmailCopie('');
                            $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                            $app->getRoute()->getViews()->pushVar($this->formName, new \forms\ImmobiliersFormFicheDeclaration());
                            $app->setAppMessage('success', 'Merci pour votre confiance, votre déclaration à été envoyée, nous allons vous contacter');
                            $app->addLogs('Envoi d\'une déclaration de bien immobilier', \constantes\Constantes::LOG_INFO, __FILE__);
                        } else {
                                $app->addLogs('Erreur d\'envoi de la fiche de déclaration à l\'administrateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                        }
                    }
                }
            }
            if($this->validatedForm instanceof \forms\ImmobiliersFormMateriels && sizeof($this->validatedForm->getValidator()->getErrors())==0) {
                $inserted = $app->getRoute()->db_get()->insert_location_materiels($this->validatedForm);
                if($inserted){
                    //Envois du message à l'administrateur pour notification de la demande de location
                    $confs = $app->InputConfigs()->get('mail');
                    $emailParams['epa_login'] = $confs['EpaLogin'];
                    $emailParams['epa_password'] = $confs['EpaPassword'];
                    $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                    $emailParams['epa_nom_envoi'] = 'Boubane Services';
                    $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                    $emailTemplates['ete_html']= $confs['EpaHtml'];
                    $emailTemplates['ete_objet']= 'Location de matériels immobiliers';
                    $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> La société <b>'.$this->validatedForm->getLocation_societe().' représentée par '.$this->validatedForm->getLocation_personne_contact().'</b> vient de vous envoyer une intention de location de matériel immobilier à travers le site. </p><p> Veuillez vous connecter à la plateforme en cliquant sur : <a href="'.$app->getLink('admin','location-materiels',array('PParam'=>array($app->getRoute()->getRouteName(),$inserted))).'">Traitement location de matériel</a> pour poursuivre le traitement du dossier.</p><p>Cordialement<br/>Boubane Services</p>';
                    $confs['DestEmail'] = $confs['EpaDestImmo'];
                    $confs['DestName'] = 'Boubane services';
                    $objMail = '';
                    $msgMail = '';
                    if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                        $SMail = new \forms\Stat_mails();
                        $SMail->setOperation('Immobiliers : Demande de location matériel');
                        $SMail->setEmailExp($this->validatedForm->getLocation_societe_email());
                        $SMail->setEmailDest($confs['DestEmail']);
                        $SMail->setEmailObjet($objMail);
                        $SMail->setEmailContenu($msgMail);
                        $SMail->setEmailCopie('');
                        $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                        $app->getRoute()->getViews()->pushVar($this->formName, new \forms\ImmobiliersFormMateriels());
                        $app->setAppMessage('success', 'Merci pour votre confiance, votre besoin de location à été bien recue, nous allons vous contacter');
                        $app->addLogs('Envoi d\'un besoin de localtion', \constantes\Constantes::LOG_INFO, __FILE__);
                    } else {
                            $app->addLogs('Erreur d\'envoi de votre demande de location à l\'administrateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                    }
                }
            }
            if(
                $this->validatedForm instanceof \forms\ImmobiliersFormChambre || 
                $this->validatedForm instanceof \forms\ImmobiliersFormStudio || 
                $this->validatedForm instanceof \forms\ImmobiliersFormAppartement || 
                $this->validatedForm instanceof \forms\ImmobiliersFormBureau || 
                $this->validatedForm instanceof \forms\ImmobiliersFormVillas ||
                $this->validatedForm instanceof \forms\ImmobiliersFormTerrains ||
                $this->validatedForm instanceof \forms\ImmobiliersFormClients
            ){
                $typImmo = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_type_immobiliers_actif());
                $app->getRoute()->getViews()->pushVar('typeImmobiliers', $typImmo);
                
                if(sizeof($this->validatedForm->getValidator()->getErrors())==0){
                    $annonceForm = new \forms\ImmobiliersFormAnnonce();
                    $annonceForm->setValues($this->inputGet,$this->inputPost);
                    $annonceForm->validate();
                    
                    
                    $typeBien = $this->inputGet->get('typeBien');
                    if($this->inputGet->get('typeBien')=='autres'){
                        $typeBien = $this->validatedForm->getCli_libelle();
                    }
                    
                    $objTypeBien = $app->getRoute()->db_get()->get_type_immobiliers_actif(0,$typeBien);
                    if(sizeof($objTypeBien)==0){
                        $objTypeBien = $app->getRoute()->db_get()->get_type_immobiliers_actif(0,$typeBien,0);
                    }
                    if(sizeof($objTypeBien)>0){
                        $annonceForm->setAnn_type($objTypeBien[0]['typ_ident']);
                        if(!is_null($this->inputGet->get('typeUser')) && !is_null($this->inputGet->get('typeAnn')) && in_array($this->inputGet->get('typeUser'), array('client')) && in_array($this->inputGet->get('typeAnn'), array('achat','location'))){
                            $annonceForm->setImage($objTypeBien[0]['typ_image']);
                            $annonceForm->setAnn_publication(date('Y-m-d H:m:i'));
                            if($this->inputGet->get('typeUser')=='client'){
                                $annonceForm->setImage('client-recherche.gif');
                            }
                        }
                    } else {
                        $typeBienObj = new \forms\ImmobiliersTypeAnnonces();
                        $typeBienObj->setTyp_libelle($this->validatedForm->getCli_libelle());
                        $typeBienObj->setTyp_image('client-recherche.gif');
                        $typeBienObj->setTyp_commentaires('Réalisez avec facilité toutes vos annonces de la catégorie '.$this->validatedForm->getCli_libelle());
                        $ident = $app->getRoute()->db_get()->record_immobiliers_type_annonce($typeBienObj);
                        $annonceForm->setAnn_type($ident);
                        $annonceForm->setImage($typeBienObj->getTyp_image());
                        $annonceForm->setAnn_publication(date('Y-m-d H:m:i'));
                    }

                    $app->getRoute()->getViews()->pushVar('annonceForm',$annonceForm);
                    if(sizeof($annonceForm->getValidator()->getErrors())>0){
                        $app->getRoute()->getViews()->pushVar('currentForm',$annonceForm);
                    }
                    elseif(sizeof($this->validatedForm->getValidator()->getErrors())>0){
                        $app->getRoute()->getViews()->pushVar('currentForm',$this->validatedForm);
                    }
                    else {
                        $autorise = false;
                        if(!is_null($app->getRoute()->getService()->getSessionMemberId())){
                            $annonceForm->setAnn_member($app->getRoute()->getService()->getSessionMemberId());
                            $autorise = true;
                        }
                        
                        if($autorise) {
                            
                            $mainFolder = $app->InputConfigs()->get('directories')['tmp'].'Immobiliers/';
                            $subFolder = 'MEM'.$app->getRoute()->getService()->getSessionMemberId();
                            //Création du répertoire principal pour l'immobilier
                            if (!is_dir($mainFolder)) {
                                mkdir($mainFolder, 0777, true);
                                $app->addLogs('Création du répertoire principal ', \constantes\Constantes::LOG_INFO, __FILE__);
                            }
                            //On crée le sous dossier temporaire s'il n'existe pas
                            if (!is_dir($mainFolder.$subFolder)) {
                                mkdir($mainFolder.$subFolder, 0777, true);
                                $app->addLogs('Création du sous répertoire de stokage '.$subFolder, \constantes\Constantes::LOG_INFO, __FILE__);
                            }
                            //On vide le dossier temporaire
                            if (is_dir($mainFolder.$subFolder)) {
                                $fileList = glob($mainFolder.$subFolder . '/*');
                                $app->addLogs('On vide le dossier '.$subFolder.' de son contenu', \constantes\Constantes::LOG_INFO, __FILE__);
                                foreach ($fileList as $item) {
                                    if (is_file($item)) {
                                       unlink($item);
                                    }
                                }
                            }
                            //Telechargement de l'image d'illutation
                            if(isset($_FILES["fileToUpload"])){
                                $uploadOK = 0;
                                $key = 'fileToUpload';
                                $files = array_filter($_FILES[$key]['name']);
                                if(!is_null($files) && !empty($files)){
                                    $app->addLogs('Début du téléchargement des pieces jointes pour la vignette', \constantes\Constantes::LOG_INFO, __FILE__);
                                    for($i=0; $i<sizeof($files); $i++){
                                        $rs = $app->getRoute()->getFunction()->uploadMultiFiles ($app, $annonceForm, $i, $key, $mainFolder, $subFolder, 'main_');
                                        if($rs==0){
                                            $app->addLogs('Erreur lors du techargement du fichier'.$files[$i], \constantes\Constantes::LOG_ERROR, __FILE__);
                                        } else {
                                            $annonceForm->setAnn_image($files[$i]);
                                            $uploadOK++;
                                        }
                                    }
                                    if($uploadOK<1){
                                        $app->setAppMessage('danger', 'Erreur de traitement !');
                                        $annonceForm->getValidator()->addError('Chargement', 'L\'image illustrative n\'a pas pus être chargée');
                                    }
                                }
                            }
                            //Telechargement des vignettes
                            if(isset($_FILES["vignetteToUpload"])){
                                $uploadOK = 0;
                                $key = 'vignetteToUpload';
                                $files = array_filter($_FILES[$key]['name']);
                                if(!is_null($files) && !empty($files)){
                                    $app->addLogs('Début du téléchargement des pieces jointes pour la vignette', \constantes\Constantes::LOG_INFO, __FILE__);
                                    for($i=0; $i<sizeof($files); $i++){
                                        $rs = $app->getRoute()->getFunction()->uploadMultiFiles ($app, $annonceForm, $i, $key, $mainFolder, $subFolder, 'vignette_');
                                        if($rs==0){
                                            $app->addLogs('Erreur lors du techargement du fichier'.$files[$i], \constantes\Constantes::LOG_ERROR, __FILE__);
                                        } else {
                                            $uploadOK++;
                                        }
                                    }
                                    if($uploadOK<sizeof($files)){
                                        $app->setAppMessage('warning', 'Attention, toutes les images vignetes n\'ont pas pus être chargées !');
                                    }
                                    if($uploadOK<1){
                                        $app->setAppMessage('danger', 'Erreur de traitement !');
                                        $annonceForm->getValidator()->addError('Chargement', 'Les images vignetes n\'ont pas pus être chargées');
                                    }
                                }
                            }
                            //Telechargement des documents
                            if(isset($_FILES["documentToUpload"])){
                                $uploadOK = 0;
                                $key = 'documentToUpload';
                                $files = array_filter($_FILES[$key]['name']);
                                if(!is_null($files) && !empty($files)){
                                    $app->addLogs('Début du téléchargement des pieces jointes pour la vignette', \constantes\Constantes::LOG_INFO, __FILE__);
                                    for($i=0; $i<sizeof($files); $i++){
                                        $rs = $app->getRoute()->getFunction()->uploadMultiFiles ($app, $annonceForm, $i, $key, $mainFolder, $subFolder, 'document_');
                                        if($rs==0){
                                            $app->addLogs('Erreur lors du techargement du fichier'.$files[$i], \constantes\Constantes::LOG_ERROR, __FILE__);
                                        } else {
                                            $uploadOK++;
                                        }
                                    }
                                    if($uploadOK<sizeof($files)){
                                        $app->setAppMessage('warning', 'Attention, tous les documents n\'ont pas pus être chargées !');
                                    }
                                    if($uploadOK<1){
                                        $app->setAppMessage('danger', 'Erreur de traitement !');
                                        $annonceForm->getValidator()->addError('Chargement', 'Les documents n\'ont pas pus être chargés');
                                    }
                                }
                            }
                            
                            if(sizeof($annonceForm->getValidator()->getErrors())>0){
                                $app->setAppMessage('danger', 'Il y a des erreurs dans le formulaire saisi');
                                $app->getRoute()->getViews()->pushVar('currentForm',$annonceForm);
                            }
                            else {
                                $annonceForm->setAnn_objet_annonce($this->validatedForm);
                                //Enregistrement d'une nouvelle ville
                                if(!empty($annonceForm->getAnn_nouvelle_ville()) && (int)$annonceForm->getAnn_ville()==0){
                                    $ville = new \forms\Ville();
                                    $ville->setVil_region($annonceForm->getAnn_region());
                                    $ville->setVil_libelle($annonceForm->getAnn_nouvelle_ville());
                                    $id_ville = $app->getRoute()->db_get()->record_immobiliers_ville($ville);
                                    if($id_ville>0){
                                        $annonceForm->setAnn_ville($id_ville);
                                    }
                                }
                                //Enregistrement d'un nouveau quartier
                                if(!empty($annonceForm->getAnn_nouveau_quartier()) && (int)$annonceForm->getAnn_ville()>0){
                                    $quartier = new \forms\Quartiers();
                                    $quartier->setQua_ville($annonceForm->getAnn_ville());
                                    $quartier->setQua_libelle($annonceForm->getAnn_nouveau_quartier());
                                    $id_quartier = $app->getRoute()->db_get()->record_immobiliers_region($quartier);
                                    if($id_quartier>0){
                                        $annonceForm->setAnn_quartier($id_quartier);
                                    }
                                }

                                //Enregistrement de l'annonce
                                if((int)$annonceForm->getAnn_region()>0 && (int)$annonceForm->getAnn_ville()>0 && (int)$annonceForm->getAnn_quartier()>0){
                                    if(empty($annonceForm->getAnn_image()) && !empty($annonceForm->getImage())){
                                        $annonceForm->setAnn_image($annonceForm->getImage());
                                    }
                                    $record = $app->getRoute()->db_get()->record_immobiliers_announce($annonceForm);
                                    if(sizeof($record)>0 && $record[0]>0){
                                        //On déplace puis on enregistre les images dans la bibliothèque
                                        $bibliotheque = array();
                                        if (is_dir($mainFolder.$subFolder) && $dh = opendir($mainFolder.$subFolder)) {
                                            $memFolder = $app->InputConfigs()->get('directories')['uploads'].'/MEM'.$app->getRoute()->getService()->getSessionMemberId();
                                            while (($fichier = readdir($dh)) !== false) {
                                                if ($fichier == "." || $fichier == "..") {
                                                    continue;
                                                }
                                                $name = $fichier;
                                                $bibObj = new \forms\BibliothequeMembre();
                                                if(str_starts_with($fichier, 'main_')){
                                                    $name = substr($fichier, 5);
                                                    $bibObj->setBib_main(1);
                                                }
                                                if(str_starts_with($fichier, 'vignette_')){
                                                    $name = substr($fichier, 9);
                                                    $bibObj->setBib_vignette(1);
                                                }
                                                if(str_starts_with($fichier, 'document_')){
                                                    $name = substr($fichier, 9);
                                                    $bibObj->setBib_document(1);
                                                }
                                                if (!rename($mainFolder.$subFolder.'/'.$fichier, $memFolder.'/'.$name)){
                                                    $app->addLogs('Le fichier '.$name.' n\a pas pus être déplacé ', \constantes\Constantes::LOG_ERROR, __FILE__);
                                                } else {
                                                    $bibObj->setBib_type_objet((is_array($objTypeBien) && sizeof($objTypeBien)>0) ? $typeBien[0]['typ_libelle'] : ucfirst($typeBien));
                                                    $bibObj->setBib_ident_objet($record[0]);
                                                    $bibObj->setBib_membre($app->getRoute()->getService()->getSessionMemberId());
                                                    $bibObj->setBib_nom_objet($name);
                                                    $bibObj->setBib_creation(date('Y-m-d'));
                                                    array_push($bibliotheque, $bibObj);
                                                }
                                            }
                                        }
                                        //On enregistre les fichiers de la bibliotheque
                                        if(sizeof($bibliotheque)>0){
                                            foreach ($bibliotheque as $k=>$v) {
                                                $bibRecord = $app->getRoute()->db_get()->save_bibliotheque($v);
                                            }
                                        }
                                        //Envois du message à l'administrateur pour activation de l'annonce
                                        $confs = $app->InputConfigs()->get('mail');
                                        $emailParams['epa_login'] = $confs['EpaLogin'];
                                        $emailParams['epa_password'] = $confs['EpaPassword'];
                                        $emailParams['epa_email_envoi'] = $confs['ReplyEmail'];
                                        $emailParams['epa_nom_envoi'] = 'Boubane Services';
                                        $emailParams['epa_email_copie'] = $confs['EpaCopie']; 
                                        $emailTemplates['ete_html']= $confs['EpaHtml'];
                                        $emailTemplates['ete_objet']= 'Validation nouvelle annonce';
                                        $emailTemplates['ete_message']= 'Bonjour Administrateur, <p> l\'utilisteur <b>'.$app->getRoute()->getService()->getSessionMemberPrenom().' '.$app->getRoute()->getService()->getSessionMemberNom().'</b> vient de publier une nouvelle annonce immobiliere dans le site. </p><p> Veuillez vous connecter à la plateforme en cliquant sur : <a href="'.$app->getLink('admin','traitement-annonces',array('PParam'=>array($typeBien,$annonceForm->getAnn_ident()))).'">Traitement annonces</a> pour valider l\'annonce et autoriser sa mise en ligne.</p><p>Cordialement<br/>Boubane Services</p>';
                                        $confs['DestEmail'] = $confs['EpaDestImmo'];
                                        $confs['DestName'] = 'Boubane services';
                                        $objMail = '';
                                        $msgMail = '';
                                        if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                            $SMail = new \forms\Stat_mails();
                                            $SMail->setOperation('Immobiliers : Activation annonce');
                                            $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                            $SMail->setEmailDest($confs['DestEmail']);
                                            $SMail->setEmailObjet($objMail);
                                            $SMail->setEmailContenu($msgMail);
                                            $SMail->setEmailCopie('');
                                            $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                            $app->setAppMessage('success', 'Votre publication à été bien recue, si elle respect les condition, nous allons la mettre en ligne');
                                            $app->addLogs('Message envoyé à l\'administrateur pour la création de l\'annonce', \constantes\Constantes::LOG_INFO, __FILE__);
                                        } else {
                                            $app->addLogs('Erreur d\'envoi du message à l\'administrateur pour la création de l\'annonce', \constantes\Constantes::LOG_ERROR, __FILE__);
                                        }

                                        //Envoi du mail de notification de création d'annonce
                                        $emailParams = $app->getRoute()->db_get()->get_mail_params($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['immoNotifCreationTpl']);
                                        $emailTemplates = $app->getRoute()->db_get()->get_mail_templates($app->getRoute()->getRouteName(),$app->InputConfigs()->get('mail')['immoNotifCreationTpl']);
                                        $user = new \forms\MemberUserForm();
                                        $user->setIdent($app->getRoute()->getService()->getSessionMemberId()); 
                                        $member = $app->getRoute()->db_get()->get_member($user);
                                        if(sizeof($emailParams)>0 && sizeof($emailTemplates)>0 && $member->count()>0){
                                            $confs = $app->InputConfigs()->get('mail');                                        
                                            $annonce = $app->getRoute()->db_get()->get_annonce_by_id($annonceForm->getAnn_ident());
                                            $contacts = (array)$app->getRoute()->getViews()->FContacts;
                                            $datas = array_merge($annonce, $contacts);
                                            $usr = $member->first()->getObject();
                                            $confs['DestEmail'] = $usr->mem_email;
                                            $datas['nom_user'] = $confs['DestName'] = $usr->mem_nom.' '.$usr->mem_prenom;
                                            $datas['var_app'] = ucfirst($app->getRoute()->getRouteName());
                                            $datas['site_color'] = $this->domaine[0]['dom_couleur'];
                                            $datas['domaine_name'] = $app->InputConfigs()->get('factory_headers')['Base'];
                                            $datas = $app->getRoute()->getFunction()->getEmailParams($app->InputConfigs(),$datas);

                                            if(isset($datas['ann_ident'])){
                                                $datas['var_immo_lien_Ann'] = $app->getLink('immobiliers','details-annonce',array('RParam'=>array($annonceForm->getAnn_ident())));
                                            }
                                            if(isset($datas['ann_region'])){
                                                $datas['var_immo_lien_reg'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('regionId'=>$annonceForm->getAnn_region())));
                                            }
                                            if(isset($datas['ann_ville'])){
                                                $datas['var_immo_lien_vil'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('villeId'=>$annonceForm->getAnn_ville())));
                                            }
                                            if(isset($datas['ann_quartier'])){
                                                $datas['var_immo_lien_qua'] = $app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('quartierId'=>$annonceForm->getAnn_quartier())));
                                            }
                                            $datas['var_immo_image'] = '/'.$app->InputConfigs()->get('directories')['uploads'].'MEM'.$usr->mem_ident.'/'.$annonceForm->getAnn_image();
                                            $datas['var_image_logo'] = '/'.$app->InputConfigs()->get('directories')['public'].'images/logo.jpg';
                                            $emailTemplates = $app->getRoute()->getFunction()->convertEmail($emailTemplates, $datas, $app->InputConfigs()->get('directories')['functions'], $app->InputConfigs()->get('mail')['immoNotifCreationTpl']);
                                            $emailTemplates ['Base'] = $app->getRoute()->getViews()->Headers->Base;
                                            $objMail = '';
                                            $msgMail = '';
                                            //Le telechargement n'a pas marché, on met l'image par defaut pour ce type d'immobilier
                                            if(!file_exists($datas['var_immo_image'])){
                                                $annonceForm->setAnn_image($app->getImage((is_array($objTypeBien) && sizeof($objTypeBien)>0) ? $objTypeBien[0]['typ_image'] : 'client-recherche.gif'));
                                            }
                                            if($app->getRoute()->getFunction()->sendMail($confs, $emailParams, $emailTemplates, $objMail, $msgMail)){
                                                $SMail = new \forms\Stat_mails();
                                                $SMail->setOperation('Immobiliers : Création d\'une annonce');
                                                $SMail->setEmailExp($emailParams['epa_email_envoi']);
                                                $SMail->setEmailDest($confs['DestEmail']);
                                                $SMail->setEmailObjet($objMail);
                                                $SMail->setEmailContenu($msgMail);
                                                $SMail->setEmailCopie('');
                                                $rlt = $app->getRoute()->db_get()->record_mails_sent($SMail);
                                                
                                                if($this->validatedForm instanceof \forms\ImmobiliersFormChambre){
                                                    $app->getRoute()->getViews()->pushVar($this->formName, new \forms\ImmobiliersFormChambre());
                                                } 
                                                if($this->validatedForm instanceof \forms\ImmobiliersFormStudio){
                                                    $app->getRoute()->getViews()->pushVar($this->formName, new \forms\ImmobiliersFormStudio());
                                                } 
                                                if($this->validatedForm instanceof \forms\ImmobiliersFormAppartement){
                                                    $app->getRoute()->getViews()->pushVar($this->formName, new \forms\ImmobiliersFormAppartement());
                                                } 
                                                if($this->validatedForm instanceof \forms\ImmobiliersFormBureau){
                                                    $app->getRoute()->getViews()->pushVar($this->formName, new \forms\ImmobiliersFormBureau());
                                                } 
                                                if($this->validatedForm instanceof \forms\ImmobiliersFormVillas){
                                                    $app->getRoute()->getViews()->pushVar($this->formName, new \forms\ImmobiliersFormVillas());
                                                } 
                                                if($this->validatedForm instanceof \forms\ImmobiliersFormTerrains){
                                                    $app->getRoute()->getViews()->pushVar($this->formName, new \forms\ImmobiliersFormTerrains());
                                                } 
                                                if($this->validatedForm instanceof \forms\ImmobiliersFormClients){
                                                    $app->getRoute()->getViews()->pushVar($this->formName, new \forms\ImmobiliersFormClients());
                                                } 
                                                $app->addLogs('Publication annonces, Succès de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_INFO, __FILE__);
                                                $app->setAppMessage('success', 'Votre publication à été bien recue, aprés vérificaton, l\'annonce sera mise en ligne par l\'administrateur');
                                            }
                                            else {
                                                $app->addLogs('Publication annonces, Echec de l\'envoi du mail à l\'utilisateur', \constantes\Constantes::LOG_ERROR, __FILE__);
                                                $app->setAppMessage('warning', 'Votre publication à été bien recue, mais il y a eu des erreurs lors de la transmission du mail de confirmation');
                                            }
                                        }

                                        if($this->validatedForm instanceof \forms\ImmobiliersFormChambre){
                                            $app->getRoute()->getViews()->pushVar('ImmobiliersFormChambre',new \forms\ImmobiliersFormChambre());
                                        }
                                        if($this->validatedForm instanceof \forms\ImmobiliersFormStudio){
                                            $app->getRoute()->getViews()->pushVar('ImmobiliersFormStudio',new \forms\ImmobiliersFormStudio());
                                        }
                                        if($this->validatedForm instanceof \forms\ImmobiliersFormAppartement){
                                            $app->getRoute()->getViews()->pushVar('ImmobiliersFormAppartement',new \forms\ImmobiliersFormAppartement());
                                        }
                                        if($this->validatedForm instanceof \forms\ImmobiliersFormBureau){
                                            $app->getRoute()->getViews()->pushVar('ImmobiliersFormBureau',new \forms\ImmobiliersFormBureau());
                                        }
                                        $app->getRoute()->getViews()->pushVar('annonceForm',new \forms\ImmobiliersFormAnnonce());
                                    }
                                    else{
                                        $app->getRoute()->getViews()->pushVar('currentForm',$annonceForm);
                                        $app->setAppMessage('success', 'Une erreur est survenue lors de la création de l\'annonce');
                                    }
                                }
                            }
                        }
                        else {
                            $this->validatedForm->getValidator()->addError('BD','Erreur d\enregistrement de l\'annonce');
                            $app->getRoute()->getViews()->pushVar('currentForm',$this->validatedForm);
                            $app->setAppMessage('danger', 'Une erreur est survenue lors de la création de l\'annonce');
                            
                        }
                    }
                } else {
                    $annonceForm = new \forms\ImmobiliersFormAnnonce();
                    $annonceForm->setValues($this->inputGet,$this->inputPost);
                    $typeBien = $app->getRoute()->db_get()->get_type_immobiliers_actif(0,$this->inputGet->get('typeBien'));
                    if(sizeof($typeBien)>0){
                        $annonceForm->setAnn_type($typeBien[0]['typ_ident']);
                    }
                    $app->getRoute()->getViews()->pushVar('annonceForm',$annonceForm);
                    $app->getRoute()->getViews()->pushVar('currentForm',$this->validatedForm);
                    $app->setAppMessage('danger', 'Il existe des erreurs dans votre formulaires, veuillez saisir les valeurs attendues');
                }
            }
        } 
        else {
            if(!is_null($this->inputGet->get('regionId'))){
                $searchForm->setRegion($this->inputGet->get('regionId'));
            }
            if(!is_null($this->inputGet->get('villeId'))){
                $searchForm->setVille($this->inputGet->get('villeId'));
            }
            if(!is_null($this->inputGet->get('quartierId'))){
                $searchForm->setQuartier($this->inputGet->get('quartierId'));
            }
            if(!is_null($this->inputGet->get('recordId'))){
                $this->reload_announce_item($app, $this->inputGet->get('recordId'));
            }
            if(!is_null($this->inputGet->get('operation')) && !empty($this->inputGet->get('operation')) && $this->inputGet->get('operation')!='-'){
                foreach ($this->listOperations as $k=>$v){
                    if($v['nat_libelle']== ucfirst($this->inputGet->get('operation'))){
                        $searchForm->setOperation($v['nat_ident']);
                        break;
                    }
                }
            }
            if(!is_null($app->getRoute()->getViews()->__get('typeAnnonnces'))){
                $searchForm->setImmobilier($this->typeAnnonnces[0]['typ_ident']);
            }
            if($app->getRoute()->isViewNameEquals('demande-de-services')){
                if(empty($this->inputGet->get('action'))){
                    $listMeteriels = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_liste_materiels_immobiliers());
                    $app->getRoute()->getViews()->pushVar('listMateriels', $listMeteriels);
                }
                //if(in_array($this->inputGet->get('action'),array('location','gerance','transaction'))){
                    //$natureOps = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_liste_operations());
                    //$typImmo = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_type_immobiliers_actif());
                    //$regions = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_liste_regions_by_pays());
                    //$app->getRoute()->getViews()->pushVar('ImmobiliersType', $typImmo);
                    //$app->getRoute()->getViews()->pushVar('OperationType', $natureOps);
                    //$app->getRoute()->getViews()->pushVar('Regions', $regions);
                //}
            }
            if(!is_null($searchForm->getOperation()) || !is_null($searchForm->getImmobilier()) || !is_null($searchForm->getRegion()) || !is_null($searchForm->getVille()) || !is_null($searchForm->getQuartier())) {
                $app->getRoute()->getViews()->pushVar('ImmobiliersSearchForm',$searchForm);
            }
        }
        if($app->getRoute()->isViewNameEquals('publier-une-annonce')){
            $typeUser = $this->inputGet->get('typeUser');
            $typeAnn = $this->inputGet->get('typeAnn');
            $typeBien = $this->inputGet->get('typeBien');
            $params = array();
            $lock = false;
            if(is_null($typeUser) || empty($typeUser) || !in_array($typeUser, array('bailleur','client'))){
                $lock = true;
            } else {
                $params[] = $typeUser;
                $app->getRoute()->getViews()->pushVar('typeUser', $typeUser);
            }
            if(is_null($typeAnn) || empty($typeAnn) || !in_array($typeAnn, array('location','achat','vente'))){
                $lock = true;
            } else {
                $params[] = $typeAnn;
                $app->getRoute()->getViews()->pushVar('typeAnn', $typeAnn);
            }

            //Chargement des images temporaires
            $images = array('m-image'=>'','v-image'=>array(),'d-image'=>array());
            $imgDir = $app->InputConfigs()->get('directories')['tmp'].'Immobiliers/MEM'.$app->getRoute()->getService()->getSessionMemberId();
            if(is_dir($imgDir)){
                $files = scandir($imgDir);
                foreach ($files as $key=>$value){
                    if(str_starts_with($value, 'main_')){
                        $images['m-image'] = '/'.$imgDir.'/'.$value;
                    }
                    if(str_starts_with($value, 'vignette_')){
                        $images['v-image'][] = '/'.$imgDir.'/'.$value;
                    }
                    if(str_starts_with($value, 'document_')){
                        $images['d-image'][] = '/'.$imgDir.'/'.$value;
                    }
                }

            }
            $typImmo = $app->getRoute()->db_get()->get_type_immobiliers_actif();
            $listImmo = array('autres');
            foreach ($typImmo as $k=>$v){
                array_push($listImmo, strtolower($v['typ_libelle']));
            }
            $app->getRoute()->getViews()->pushVar('typeImmobiliers', $app->getRoute()->getFunction()->map_array_to_object($typImmo));
            $app->getRoute()->getViews()->pushVar('listImmobiliers', $listImmo);
            $app->getRoute()->getViews()->pushVar('imagesAnnonces', $images);
            $app->getRoute()->getViews()->pushVar('pparams', $params);
            $app->getRoute()->getViews()->pushVar('lock', $lock);
            $app->getRoute()->getViews()->pushVar('typeUser', $typeUser);

        }
        if($app->getRoute()->isViewNameEquals('location-de-materiels')){
            $materiel = $listMeteriels = array();
            if(!empty($this->inputGet->get('materiel_id'))){
                $ids['mat_ident'] = $this->inputGet->get('materiel_id');
                $materiel = $ids = $app->getRoute()->db_get()->get_materiels_immobiliers_by_ids($ids)[0];
                $ids['mat_ident'] = 0;
                $listMeteriels = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_materiels_immobiliers_by_ids($ids));
            }
            $app->getRoute()->getViews()->pushVar('Materiel', sizeof($materiel)>0 ? (object)$materiel : $materiel);
            $app->getRoute()->getViews()->pushVar('listMateriels', $listMeteriels);
        }
        if(!is_null($this->inputGet->get('typeBien')) && !empty($this->inputGet->get('typeBien')) && $this->inputGet->get('typeBien')=='terrains'){
            $nature = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_global_records('immobiliers_terrains_nature'));
            $propriete = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_global_records('immobiliers_terrains_proprietes'));
            $valeur = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_global_records('immobiliers_terrains_valeurs'));
            $app->getRoute()->getViews()->pushVar('natureTer', $nature);
            $app->getRoute()->getViews()->pushVar('proprieteTer', $propriete);
            $app->getRoute()->getViews()->pushVar('valeurTer', $valeur);
        }
    }
    
    function persisteSearchFormValues (&$searchForm, $validatedFilter) {
        if(!empty($validatedFilter->getOperation()) && (int)$validatedFilter->getOperation()>0){
            $searchForm->setOperation($validatedFilter->getOperation());
        }
        if(!empty($validatedFilter->getImmobilier()) && (int)$validatedFilter->getImmobilier()>0){
            $searchForm->setImmobilier($validatedFilter->getImmobilier());
        }
        if(!empty($validatedFilter->getRegion()) && (int)$validatedFilter->getRegion()>0){
            $searchForm->setRegion($validatedFilter->getRegion());
        }
        if(!empty($validatedFilter->getVille()) && (int)$validatedFilter->getVille()>0){
            $searchForm->setVille($validatedFilter->getVille());
        }
        if(!empty($validatedFilter->getQuartier()) && (int)$validatedFilter->getQuartier()>0){
            $searchForm->setQuartier($validatedFilter->getQuartier());
        }
        if(!empty($validatedFilter->getMntMax()) && (int)$validatedFilter->getMntMax()>0){
            $searchForm->setMntMax($validatedFilter->getMntMax());
        }
        if(!empty($validatedFilter->getMntMin()) && (int)$validatedFilter->getMntMin()>0){
            $searchForm->setMntMin($validatedFilter->getMntMin());
        }
    }
    
    function reload_announce_item (&$app , $targetitem){
        $Annonce = $app->getRoute()->db_get()->get_annonce_by_id($targetitem);
        $searchForm = new \forms\ImmobiliersSearchForm();
        $Resultats = array();
        if(sizeof($Annonce)>0){
            $searchForm->setRegion($Annonce['ann_region']);
            $searchForm->setVille($Annonce['ann_ville']);
            $searchForm->setQuartier($Annonce['ann_quartier']);
            $Annonce['expiration'] = 0;
            $Annonce['percent'] = 100;
            $Annonce['dateFin'] = $app->getRoute()->getFunction()->reverseDate(date('Y-m-d'));
            if(isset($Annonce['stu_expiration']) && ($Annonce['stu_expiration'] >= date('Y-m-d H:i:s'))){
                $Annonce['expiration'] = $app->getRoute()->getFunction()->dateDiff(date('Y-m-d'), $Annonce['stu_expiration'])->days;
                $nbrJours = $app->getRoute()->getFunction()->dateDiff(date_format(date_create($Annonce['ann_publication']), 'Y-m-d'), date_format(date_create($Annonce['stu_expiration']), 'Y-m-d'))->days;
                $Annonce['percent'] = floor(($nbrJours-$Annonce['expiration'])*100/$nbrJours);
                $Annonce['dateFin'] = $app->getRoute()->getFunction()->reverseDate(date_format(date_create($Annonce['stu_expiration']), 'Y-m-d'));
            }
            if(isset($Annonce['app_expiration']) && ($Annonce['app_expiration'] >= date('Y-m-d H:i:s'))){
                $Annonce['expiration'] = $app->getRoute()->getFunction()->dateDiff(date('Y-m-d'), $Annonce['app_expiration'])->days;
                $nbrJours = $app->getRoute()->getFunction()->dateDiff(date_format(date_create($Annonce['ann_publication']), 'Y-m-d'), date_format(date_create($Annonce['app_expiration']), 'Y-m-d'))->days;
                $Annonce['percent'] = floor(($nbrJours-$Annonce['expiration'])*100/$nbrJours);
                $Annonce['dateFin'] = $app->getRoute()->getFunction()->reverseDate(date_format(date_create($Annonce['app_expiration']), 'Y-m-d'));
            }
            if(isset($Annonce['cha_expiration']) && ($Annonce['cha_expiration'] >= date('Y-m-d H:i:s'))){
                $Annonce['expiration'] = $app->getRoute()->getFunction()->dateDiff(date('Y-m-d'), $Annonce['cha_expiration'])->days;
                $nbrJours = $app->getRoute()->getFunction()->dateDiff(date_format(date_create($Annonce['ann_publication']), 'Y-m-d'), date_format(date_create($Annonce['cha_expiration']), 'Y-m-d'))->days;
                $Annonce['percent'] = floor(($nbrJours-$Annonce['expiration'])*100/$nbrJours);
                $Annonce['dateFin'] = $app->getRoute()->getFunction()->reverseDate(date_format(date_create($Annonce['cha_expiration']), 'Y-m-d'));
            }
            if(isset($Annonce['vill_expiration']) && ($Annonce['vill_expiration'] >= date('Y-m-d H:i:s'))){
                $Annonce['expiration'] = $app->getRoute()->getFunction()->dateDiff(date('Y-m-d'), $Annonce['vill_expiration'])->days;
                $nbrJours = $app->getRoute()->getFunction()->dateDiff(date_format(date_create($Annonce['ann_publication']), 'Y-m-d'), date_format(date_create($Annonce['vill_expiration']), 'Y-m-d'))->days;
                $Annonce['percent'] = floor(($nbrJours-$Annonce['expiration'])*100/$nbrJours);
                $Annonce['dateFin'] = $app->getRoute()->getFunction()->reverseDate(date_format(date_create($Annonce['vill_expiration']), 'Y-m-d'));
            }
            if(isset($Annonce['bur_expiration']) && ($Annonce['bur_expiration'] >= date('Y-m-d H:i:s'))){
                $Annonce['expiration'] = $app->getRoute()->getFunction()->dateDiff(date('Y-m-d'), $Annonce['bur_expiration'])->days;
                $nbrJours = $app->getRoute()->getFunction()->dateDiff(date_format(date_create($Annonce['ann_publication']), 'Y-m-d'), date_format(date_create($Annonce['bur_expiration']), 'Y-m-d'))->days;
                $Annonce['percent'] = floor(($nbrJours-$Annonce['expiration'])*100/$nbrJours);
                $Annonce['dateFin'] = $app->getRoute()->getFunction()->reverseDate(date_format(date_create($Annonce['bur_expiration']), 'Y-m-d'));
            }
            if(isset($Annonce['ter_expiration']) && ($Annonce['ter_expiration'] >= date('Y-m-d H:i:s'))){
                $Annonce['expiration'] = $app->getRoute()->getFunction()->dateDiff(date('Y-m-d'), $Annonce['ter_expiration'])->days;
                $nbrJours = $app->getRoute()->getFunction()->dateDiff(date_format(date_create($Annonce['ann_publication']), 'Y-m-d'), date_format(date_create($Annonce['ter_expiration']), 'Y-m-d'))->days;
                $Annonce['percent'] = floor(($nbrJours-$Annonce['expiration'])*100/$nbrJours);
                $Annonce['dateFin'] = $app->getRoute()->getFunction()->reverseDate(date_format(date_create($Annonce['ter_expiration']), 'Y-m-d'));
            }
            if(isset($Annonce['cli_expiration']) && ($Annonce['cli_expiration'] >= date('Y-m-d H:i:s'))){
                $Annonce['expiration'] = $app->getRoute()->getFunction()->dateDiff(date('Y-m-d'), $Annonce['cli_expiration'])->days;
                $nbrJours = $app->getRoute()->getFunction()->dateDiff(date_format(date_create($Annonce['ann_publication']), 'Y-m-d'), date_format(date_create($Annonce['cli_expiration']), 'Y-m-d'))->days;
                $Annonce['percent'] = floor(($nbrJours-$Annonce['expiration'])*100/$nbrJours);
                $Annonce['dateFin'] = $app->getRoute()->getFunction()->reverseDate(date_format(date_create($Annonce['cli_expiration']), 'Y-m-d'));
                //$Annonce['typ_libelle'] = 'Clients';
                //$Annonce['typ_ident'] = 9999999;
            }
            $Annonce['dateDebut'] = $app->getRoute()->getFunction()->reverseDate(date_format(date_create($Annonce['ann_publication']), 'Y-m-d'));
            //On recupere les annonce de la meme region peut importe leur nature
            $searchForm->setVille('');
            $searchForm->setQuartier('');
            $Resultats = $app->getRoute()->db_get()->get_liste_resultas_annonces($searchForm);
        }
        if(sizeof($Annonce)>0 && isset($Annonce['typ_libelle']) && $Annonce['typ_libelle']=='Terrains'){
            $valeures = $app->getRoute()->db_get()->get_annonce_valeurs_terrain($Annonce['ter_ident']);
            $Annonce['ter_nature_libelle']=$valeures['itn_libelle'];
            $Annonce['ter_type_propriete_libelle']=$valeures['itp_libelle'];
            $Annonce['ter_valeurs_libelle']=$valeures['itv_libelle'];
        }
        
        $Annonce['client'] = false;
        if(isset($Annonce['cli_ident'])){
            $Annonce['client'] = true;
        }
        /*echo '<pre/>';
        var_dump($Annonce);die;*/
        $app->getRoute()->getViews()->pushVar('Annonce', (object)$Annonce);
        $rs = $app->getRoute()->getFunction()->map_array_to_object($Resultats);
        $app->getRoute()->getViews()->pushVar('titreFragment', 'Les dernières publications');
        $app->getRoute()->getViews()->pushVar('listeAnnonces', $app->getRoute()->getFunction()->agregate('nat_libelle',$rs));
    }
    
}

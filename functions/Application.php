<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace functions;

/**
 * Description of Application
 *
 * @author A621267
 */
class Application extends \functions\Functions{
    
    function __construct() {
        parent::__construct();
    }
    
    function dateSimple () {
        return date('Y-m-d');
    }
    function dateComplet () {
        return date('Y-m-d H:i:s');
    }
    function generateTocken () {
        return (md5(date('Y-m-d H:i:s')));
    }
    function generatePassword($password){
        return (sha1(md5($password)));
    }
    //Fonction permettant de renverser une date du format anglais vers le format francais
    function reverseDate ($dateString){
        $input = '';
        if(strpos($dateString, '-')!==false){
            $input = explode('-', $dateString);
        }
        if(strpos($dateString, '/')!==false){
            $input = explode('/', $dateString);
        }
        $input = $input[2].'-'.$input[1].'-'.$input[0];
        return $input;
    }
    //Fonction permettant de récupérer les information de session d'un utilisateur connecté
    public function getMember (\http\Session $membre){
        $data = array();
        $data ['ident'] = $membre->get('ident');
        $data ['prenom'] = $membre->get('prenom');
        $data ['nom'] = $membre->get('nom');
        $data ['login'] = $membre->get('login');
        return (Object)$data;
    }
    //Fonction permettant de renvoyer la différence entre deux date ->d, ->m
    function dateDiff ($dateOne, $dateTwo) {
        $datetime1 = new \DateTime($dateOne);
        $datetime2 = new \DateTime($dateTwo);
        $difference = $datetime1->diff($datetime2);
        return $difference;
    }
    //Fonction permettant d'uploader une image vers le serveur
    function uploadImage (\app\App $app, &$validatedForm){
        
        if (!is_dir($app->InputConfigs()->get('directories')['uploads'].'MEM'.$app->InputSessions()->get('ident'))) {
            mkdir($app->InputConfigs()->get('directories')['uploads'].'MEM'.$app->InputSessions()->get('ident'), 0777, true);
        }

        $target_dir = $app->InputConfigs()->get('directories')['uploads'].'MEM'.$app->InputSessions()->get('ident').'/';
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        $uploadOk = 1;

        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));                
        $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
        if($check === false) {
            $validatedForm->getValidator()->addError('fileUpLoad', 'File is not an image.');
            $uploadOk = 0;
        }

        // Check if file already exists
        if (file_exists($target_file)) {
            $validatedForm->setAnn_image(basename($_FILES["fileToUpload"]["name"]));
            $uploadOk = 1;
            return $uploadOk;
        }

        // Check file size
        if ($_FILES["fileToUpload"]["size"] > 500000) {
            $validatedForm->getValidator()->addError('fileUpLoad', 'Sorry, your file is too large.');
            $uploadOk = 0;
        }

        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
            $validatedForm->getValidator()->addError('fileUpLoad', 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.');
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            $validatedForm->getValidator()->addError('fileUpLoad', 'Sorry, your file was not uploaded.');
        } 
        else {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                $validatedForm->setAnn_image(basename($_FILES["fileToUpload"]["name"]));
            } 
            else {
                $uploadOk = 0;
                $validatedForm->getValidator()->addError('fileUpLoad', 'Erreur survenu lors du telechargement de l\'image.');
            }
        }
        
        return $uploadOk;
    }
    //Fonction permettant d'uploader certains types de fichier vers le serveur
    function uploadMultiFiles (\app\App $app, &$validatedForm, $id, $key, $mainFolder, $subFolder, $trigram=''){
        
        if (!is_dir($mainFolder.$subFolder)) {
            mkdir($mainFolder.$subFolder, 0777, true);
        }

        $target_dir = $mainFolder.$subFolder.'/';
        $target_file = $target_dir . $trigram . basename($_FILES[$key]["name"][$id]);
        $uploadOk = 1;

        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));   
        
        // Check if file already exists
        if (file_exists($target_file)) {
            $uploadOk = 0;
        }

        // Check file size
        if ($_FILES[$key]["size"][$id] > 500000) {
            $validatedForm->getValidator()->addError('fileUpLoad', 'Sorry, your file is too large.');
            $uploadOk = 0;
        }

        // Allow certain file formats
        if(!in_array($imageFileType, array('jpg','png','pdf','jpeg'))) {
            $validatedForm->getValidator()->addError('fileUpLoad', 'Sorry, only jpg, jpeg, png, pdf files are allowed.');
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES[$key]["tmp_name"][$id], $target_file)) {
                $uploadOk = 1;
            } 
            else {
                $uploadOk = 0;
                $validatedForm->getValidator()->addError('fileUpLoad', 'Erreur survenu lors du telechargement de l\'image.');
            }
        }
        
        return $uploadOk;
    }
    //Permet de charger les indicateurs qui ne changent pas souvents
    function get_temp_datas ($dossier, $route, $fichier) {
        $file_data = file_get_contents($dossier.$route.'/'.$fichier.'.json');
        $datas = array();
        if($file_data !== false){
            $datas = json_decode($file_data, true);
        }
        return $datas;
    }
    //Prend un tableau à deux dimension pour le convertir en tableau d'objet
    function map_array_to_object($arr){
        if(is_array($arr)){
            foreach ($arr as $key=>$value){
                if(is_array($value)){
                    $arr[$key] = (object)$value;
                }
            }
        }
        return $arr;
    }
    //Annonce invalide
    function get_unknown_announce ($idAnnonce=0){
        $ann['ann_ident'] = $idAnnonce;
        $ann['ann_image'] = 'unknowon.jpg';
        $ann['typ_image'] = 'unknowon=jpg';
        $ann['typ_libelle'] = 'Inconnu';
        $ann['ann_montant_max'] = 0;
        $ann['ann_libelle'] = 'Annonce invalide';
        $ann['ann_region'] = 0;
        $ann['reg_libelle'] = 'Inconnu';
        $ann['ann_ville'] = 0;
        $ann['vil_libelle'] = 'Inconnu';
        $ann['ann_quartier'] = 0;
        $ann['qua_libelle'] = 'Inconnu';
        $Annonce[0] = (object)$ann;
        return $Annonce;
    }
    //Fonction de chargement des image de la bibli0theque
    function loadImagesBibliotheque ($path='', $id_membre = 0){
        $imgFiles = array();
        $dir = $path.'MEM'.$id_membre;
        if(!empty($path) && (int)$id_membre>0) {
            if (file_exists($dir) && is_dir($dir) ) {
                // Get the files of the directory as an array
                $scan_arr = scandir($dir);
                $files_arr = array_diff($scan_arr, array('.','..') );
                // echo "<pre>"; print_r( $files_arr ); echo "</pre>";
                // Get each files of our directory with line break
                foreach ($files_arr as $file) {
                  //Get the file path
                  $file_path = $dir."/".$file;
                  // Get the file extension
                  $file_ext = pathinfo($file_path, PATHINFO_EXTENSION);
                  if ($file_ext=="jpeg" || $file_ext=="png" || $file_ext=="jpg" || $file_ext=="gif") {
                      $imgFiles[$file] = $file_path;
                  }
                }
            }
        }
        return $imgFiles;
    }
    //Fonction de chargement de la liste des fichier d'un dossier
    function loadFilesBibliotheque ($path='', $id_membre = 0){
        $imgFiles = array();
        $dir = $path.'MEM'.$id_membre;
        if(!empty($path) && (int)$id_membre>0) {
            if (file_exists($dir) && is_dir($dir) ) {
                // Get the files of the directory as an array
                $scan_arr = scandir($dir);
                $files_arr = array_diff($scan_arr, array('.','..') );
                // echo "<pre>"; print_r( $files_arr ); echo "</pre>";
                // Get each files of our directory with line break
                foreach ($files_arr as $file) {
                    //Get the file path
                    $file_path = $dir."/".$file;
                    // Get the file extension
                    $imgFiles[$file] = $file_path;
                }
            }
        }
        return $imgFiles;
    }
    //Fonction permettant d'envoyer un message whatsapp via le site
    function send_whasapp_messages(&$app){
        $params=array(
        'token' => $app->InputConfigs()->get('whatsapp')['token'],
        'to' => $app->InputConfigs()->get('whatsapp')['to'],
        'body' => $app->InputPosts()->get('msg'));
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $app->InputConfigs()->get('whatsapp')['endpoint'],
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
        
        return $err;
    }
    //Immobilier, fonction permettant de conter le nombr de résultats pour chaque nature d'opération
    function countTypesOperations($annonces = array()){
        $rsNbre = array("Location"=>array(),"Vente"=>array(),"Achat"=>array());
        foreach ($annonces as $key=>$value){
            //$data = array_count_values($value);
            if($value->nat_libelle =='Vente'){
               $rsNbre['Vente'][]=$value;
            }
            if($value->nat_libelle =='Location'){
               $rsNbre['Location'][]=$value;
            }
            if($value->nat_libelle =='Achat'){
               $rsNbre['Achat'][]=$value;
            }
        }
        /*echo '<pre/>';
        var_dump($annonces);
        die;*/
        return $rsNbre;
    }
    //Permet de conter le nombr de résultats pour chaque nature d'opération
    function countTypesImmobiliers($annonces = array()){
        $rsNbre = array("Maisons"=>0,"Appartements"=>0,"Chambres"=>0,"Studios"=>0,"Terrains"=>0,"Bureaux"=>0);
        foreach ($annonces as $key=>$value){
            $data = array_count_values($value);
            if(isset($data['Maisons & Immeubles'])){
               $rsNbre['Maisons']  += $data['Maisons & Immeubles'];
            }
            if(isset($data['Appartements'])){
               $rsNbre['Appartements']  += $data['Appartements'];
            }
            if(isset($data['Chambres'])){
               $rsNbre['Chambres']  += $data['Chambres'];
            }
            if(isset($data['Studios'])){
               $rsNbre['Studios']  += $data['Studios'];
            }
            if(isset($data['Terrains'])){
               $rsNbre['Terrains']  += $data['Terrains'];
            }
            if(isset($data['Bureaux'])){
               $rsNbre['Bureaux']  += $data['Bureaux'];
            }
        }
        return (object)$rsNbre;
    }
    
    function agregate ($colName='', $targetArray=array()){
        $agregate = array();
        if(!empty($colName)) {
            foreach ($targetArray as $key=>$value){
                $toArr = (array)$value;
                if(isset($toArr[$colName])){
                    $agregate[$toArr[$colName]][] = $value;
                }
            }
        }
        return (sizeof($agregate)>0 ? $agregate : $targetArray);
    }
    
    //Fonction de formatage du mail
    function convertEmail ($template, $datas, $path, $obj){
        if(sizeof($template)){
            $mtpl = file_get_contents($path.'/emails/mail_templates.html');
            $tmp = file_get_contents($path.'/emails/'.$obj.'.html');
            $tmp = str_replace('[current_template]', $tmp, $mtpl);
            $sections = explode(';', $template['ete_sections']);
            foreach ($sections as $k=>$v){
                $star = strpos($template['ete_message'], '[start'.$v.']');
                $end = strpos($template['ete_message'], '[end'.$v.']');
                if($star!==false && $end!==false){
                    $star = $star + strlen('[start'.$v.']');
                    $sbtring = substr($template['ete_message'], $star, ($end-$star));
                    if(strpos($sbtring, 'var_nom_user')){
                        $sbtring = str_replace('[var_nom_user]', $datas['nom_user'], $sbtring);
                    }
                    if(strpos($sbtring, 'var_message')){
                        $sbtring = str_replace('[var_message]', $datas['var_message'], $sbtring);
                    }
                    if(strpos($sbtring, 'var_code_dossier')){
                        $sbtring = str_replace('[var_code_dossier]', $datas['code_dossier'], $sbtring);
                    }
                    if(strpos($sbtring, 'var_type_dossier')){
                        $sbtring = str_replace('[var_type_dossier]', $datas['type_dossier'], $sbtring);
                    }
                    
                    if(strpos($sbtring, 'var_mnt_paiement')){
                        $sbtring = str_replace('[var_mnt_paiement]', $datas['mnt_paiement'], $sbtring);
                    }
                    if(strpos($sbtring, 'var_num_paiement')){
                        $sbtring = str_replace('[var_num_paiement]', $datas['num_paiement'], $sbtring);
                    }
                    
                    if(strpos($sbtring, 'var_moyen_paiement')){
                        $sbtring = str_replace('[var_moyen_paiement]', $datas['moyen_paiement'], $sbtring);
                    }
                    if(strpos($sbtring, 'var_ref_paiement')){
                        $sbtring = str_replace('[var_ref_paiement]', $datas['ref_paiement'], $sbtring);
                    }
                    
                    if(strpos($sbtring, 'var_lien_dossier')){
                        $sbtring = str_replace('[var_lien_dossier]', $datas['lien_dossier'], $sbtring);
                    }
                    if(strpos($sbtring, 'desinscription-alertes')){
                        $sbtring = str_replace('[desinscription-alertes]', $datas['domaine_name'].'/immobiliers/desinscription-alertes.xhtml', $sbtring);
                    }
                    if(strpos($sbtring, 'activation-inscription-membre')){
                        $sbtring = str_replace('[activation-inscription-membre]', $datas['domaine_name'].'/authentification/'. strtolower($datas['var_app']) .'/'.$datas['var_activation'].'/'.$datas['var_ident'].'/activation-inscription-membre.xhtml', $sbtring);
                    }
                    if(strpos($sbtring, 'update-password-membre')){
                        $sbtring = str_replace('[update-password-membre]', $datas['domaine_name'].'/authentification/'. strtolower($datas['var_app']) .'/'.$datas['var_activation'].'/'.$datas['var_ident'].'/update-password.xhtml', $sbtring);
                    }
                    if(strpos($sbtring, 'update-password-new-membre') && isset($datas['update_pwd']) && $datas['update_pwd']){
                        $str = '<p>Un compte utilisateur vous a été attribué pour vous permettre de suivre l\'avancement du dossier.';
                        $str .= ' Pour accéder à ce compte, vous devez <a href="'.$datas['domaine_name'].'/authentification/'. strtolower($datas['var_app']) .'/'.$datas['var_activation'].'/'.$datas['var_ident'].'/update-password.xhtml">cliquez ici.</a> et renseigner un mot de passe.</p>';
                        $sbtring = str_replace('[update-password-new-membre]', $str , $sbtring);
                    }
                    else {
                        $sbtring = str_replace('[update-password-new-membre]', '' , $sbtring);
                    }
                    if(strpos($sbtring, 'desinscription-membre')){
                        $sbtring = str_replace('[desinscription-membre]', $datas['domaine_name'].'/authentification/'. strtolower($datas['var_app']).'/desinscription-membre.xhtml', $sbtring);
                    }
                    if(strpos($sbtring, 'modification-alertes')){
                        $sbtring = str_replace('[modification-alertes]', $datas['domaine_name'].'/immobiliers/modification-alertes.xhtml', $sbtring);
                    }
                    if(strpos($sbtring, 'contrat-service')){
                        $sbtring = str_replace('[contrat-service]', $datas['domaine_name'].'/immobiliers/contrat-de-service.xhtml', $sbtring);
                    }
                    $tmp = str_replace('['.$v.']', $sbtring, $tmp);
                }
            }
            if(isset($template['ete_message']) && $tmp!==false){
                if(strpos($tmp, 'var_app')){
                    $tmp = str_replace('[var_app]', $datas['var_app'], $tmp);
                }
                if(strpos($tmp, 'titre_mail')){
                    $tmp = str_replace('[titre_mail]', $template['ete_objet'], $tmp);
                }
                if(strpos($tmp, 'var_email')){
                    $tmp = str_replace('[var_email]', $datas['Email'], $tmp);
                }
                if(strpos($tmp, 'var_skype')){
                    $tmp = str_replace('[var_skype]', $datas['Skype'], $tmp);
                }
                if(strpos($tmp, 'var_tel_fixe')){
                    $tmp = str_replace('[var_tel_fixe]', $datas['Fixe'], $tmp);
                }
                if(strpos($tmp, 'var_tel_mobile')){
                    $tmp = str_replace('[var_tel_mobile]', $datas['Mobile'], $tmp);
                }
                if(strpos($tmp, 'var_tel_whatsapp')){
                    $tmp = str_replace('[var_tel_whatsapp]', $datas['Whatsapp'], $tmp);
                }
                
                if(strpos($tmp, 'var_immo_type')){
                    $tmp = str_replace('[var_immo_type]', $datas['typ_libelle'], $tmp);
                }
                if(strpos($tmp, 'var_immo_montant')){
                    $tmp = str_replace('[var_immo_montant]', $datas['ann_montant_max'], $tmp);
                }
                if(strpos($tmp, 'var_immo_titre_Ann')){
                    $tmp = str_replace('[var_immo_titre_Ann]', $datas['ann_libelle'], $tmp);
                }
                if(strpos($tmp, 'var_immo_text_reg')){
                    $tmp = str_replace('[var_immo_text_reg]', $datas['reg_libelle'], $tmp);
                }
                if(strpos($tmp, 'var_immo_text_vil')){
                    $tmp = str_replace('[var_immo_text_vil]', $datas['vil_libelle'], $tmp);
                }
                if(strpos($tmp, 'var_immo_text_qua')){
                    $tmp = str_replace('[var_immo_text_qua]', $datas['qua_libelle'], $tmp);
                }
                if(strpos($tmp, 'var_immo_image')){
                    $tmp = str_replace('[var_immo_image]', 'cid:var_immo_image', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_immo_image'],'marqueur'=>'var_immo_image');
                }
                
                if(strpos($tmp, 'var_image_logo')){
                    $tmp = str_replace('[var_image_logo]', 'cid:var_image_logo', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_image_logo'],'marqueur'=>'var_image_logo');
                }
                if(strpos($tmp, 'var_icon_enveloppe')){
                    $tmp = str_replace('[var_icon_enveloppe]', 'cid:var_icon_enveloppe', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_icon_enveloppe'],'marqueur'=>'var_icon_enveloppe');
                }
                if(strpos($tmp, 'var_icon_skype')){
                    $tmp = str_replace('[var_icon_skype]', 'cid:var_icon_skype', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_icon_skype'],'marqueur'=>'var_icon_skype');
                }
                if(strpos($tmp, 'var_icon_fixe')){
                    $tmp = str_replace('[var_icon_fixe]', 'cid:var_icon_fixe', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_icon_fixe'],'marqueur'=>'var_icon_fixe');
                }
                if(strpos($tmp, 'var_icon_mobile')){
                    $tmp = str_replace('[var_icon_mobile]', 'cid:var_icon_mobile', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_icon_mobile'],'marqueur'=>'var_icon_mobile');
                }
                if(strpos($tmp, 'var_icon_whatsapp')){
                    $tmp = str_replace('[var_icon_whatsapp]', 'cid:var_icon_whatsapp', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_icon_whatsapp'],'marqueur'=>'var_icon_whatsapp');
                }
                
                if(strpos($tmp, 'var_icon_twitter')){
                    $tmp = str_replace('[var_icon_twitter]', 'cid:var_icon_twitter', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_icon_twitter'],'marqueur'=>'var_icon_twitter');
                }
                if(strpos($tmp, 'var_icon_facebook')){
                    $tmp = str_replace('[var_icon_facebook]', 'cid:var_icon_facebook', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_icon_facebook'],'marqueur'=>'var_icon_facebook');
                }
                if(strpos($tmp, 'var_icon_linkedin')){
                    $tmp = str_replace('[var_icon_linkedin]', 'cid:var_icon_linkedin', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_icon_linkedin'],'marqueur'=>'var_icon_linkedin');
                }
                if(strpos($tmp, 'var_icon_instagram')){
                    $tmp = str_replace('[var_icon_instagram]', 'cid:var_icon_instagram', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_icon_instagram'],'marqueur'=>'var_icon_instagram');
                }
                if(strpos($tmp, 'var_icon_youtube')){
                    $tmp = str_replace('[var_icon_youtube]', 'cid:var_icon_youtube', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_icon_youtube'],'marqueur'=>'var_icon_youtube');
                }
                
                if(strpos($tmp, 'var_image_wave')){
                    $tmp = str_replace('[var_image_wave]', 'cid:var_image_wave', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_image_wave'],'marqueur'=>'var_image_wave');
                }
                if(strpos($tmp, 'var_image_omoney')){
                    $tmp = str_replace('[var_image_omoney]', 'cid:var_image_omoney', $tmp);
                    $template['embedded'][] = array('chemin'=>$datas['var_image_omoney'],'marqueur'=>'var_image_omoney');
                }
                
                if(strpos($tmp, 'var_immo_lien_Ann')){
                    $tmp = str_replace('[var_immo_lien_Ann]', $datas['var_immo_lien_Ann'], $tmp);
                }
                if(strpos($tmp, 'var_immo_lien_reg')){
                    $tmp = str_replace('[var_immo_lien_reg]', $datas['var_immo_lien_reg'], $tmp);
                }
                if(strpos($tmp, 'var_immo_lien_vil')){
                    $tmp = str_replace('[var_immo_lien_vil]', $datas['var_immo_lien_vil'], $tmp);
                }
                if(strpos($tmp, 'var_immo_lien_qua')){
                    $tmp = str_replace('[var_immo_lien_qua]', $datas['var_immo_lien_qua'], $tmp);
                }
                if(strpos($tmp, 'expediteur_nom')){
                    $tmp = str_replace('[expediteur_nom]', $datas['expediteur_nom'], $tmp);
                }
                if(strpos($tmp, 'expediteur_prenom')){
                    $tmp = str_replace('[expediteur_prenom]', $datas['expediteur_prenom'], $tmp);
                }
                if(strpos($tmp, 'expediteur_email')){
                    $tmp = str_replace('[expediteur_email]', $datas['expediteur_email'], $tmp);
                }
                
                //Couleur principale
                $tmp = str_replace('site_color', $datas['site_color'], $tmp);
                $template['ete_message'] = $tmp;
            }
            return $template;
        }
    }
    
    function getEmailParams ($configs,$datas){
        $datas['var_image_logo'] = '/'.$configs->get('directories')['public'].'images/logo.jpg';
        $datas['var_icon_enveloppe'] = '/'.$configs->get('directories')['public'].'images/icon_enveloppe.png';
        $datas['var_icon_skype'] = '/'.$configs->get('directories')['public'].'images/icon_skype.png';
        $datas['var_icon_fixe'] = '/'.$configs->get('directories')['public'].'images/icon_fixe.png';
        $datas['var_icon_mobile'] = '/'.$configs->get('directories')['public'].'images/icon_mobile.png';
        $datas['var_icon_whatsapp'] = '/'.$configs->get('directories')['public'].'images/icon_whatsapp.png';
        $datas['var_icon_twitter'] = '/'.$configs->get('directories')['public'].'images/icon_twitterx.png';
        $datas['var_icon_facebook'] = '/'.$configs->get('directories')['public'].'images/icon_facebook.png';
        $datas['var_icon_linkedin'] = '/'.$configs->get('directories')['public'].'images/icon_linkedin.png';
        $datas['var_icon_instagram'] = '/'.$configs->get('directories')['public'].'images/icon_instagram.png';
        $datas['var_icon_youtube'] = '/'.$configs->get('directories')['public'].'images/icon_youtube.png';
        $datas['domaine_name'] = $configs->get('factory_headers')['Base'];
        return $datas;
    }
    
    //Fonction d'envoi du mai
    function sendMail ($confs, $param, $template, &$objMail,&$msgMail, $attach=array()){ 
        $params = (object)$param;
        $configs = (object)$confs;
        $templates = (object)$template;
        
        $destinataire = $configs->DestEmail;
        $expediteur   = $params->epa_email_envoi;
        $reponse      = $expediteur;
        $subject = $templates->ete_objet;
        
        $semi_rand     = md5(time());
        $mime_boundary = "==Multipart_Boundary_x{$semi_rand}x";
        $message = "--$mime_boundary\r\n" .
        "Content-Type: text/html; charset=\"utf-8\"\r\n" .
        "Content-Transfer-Encoding: 8bit\r\n\r\n" .
        $templates->ete_message."\r\n\r\n" ;
        
        if(!is_null($templates) && isset($templates->embedded)){
            foreach ($templates->embedded as $key=>$value){
                $ext = substr($value['chemin'], -4);
                if(in_array($ext, array('.jpg','.png','.gif','.jpeg'))){
                    $message = str_replace('cid:'.$value['marqueur'],$templates->Base.$value['chemin'], $message);
                }
            }
        }
        
        /*To send HTML mail, the Content-type header must be set*/
        $headers[] = "MIME-Version: 1.0";
        $headers[] = "Content-type: multipart/related; boundary=\"$mime_boundary\"";
        $headers[] = "Reply-To: $expediteur";
        $headers[] = "From: $params->epa_nom_envoi <$expediteur>";
        $headers[] = "X-Mailer: PHP/" . phpversion();
        
        //prise en compte des mail en copie
        if(!empty($params->epa_email_copie)){
            $cc = str_replace(';', ',', $params->epa_email_copie);
            $headers[] = "Cc: $cc";
        }
        
        //Attachments des fichiers
        if(sizeof($attach)>0) {
            foreach ($attach as $key=>$value){
                $fp      = fopen(dirname(__DIR__) ."/". $value, "rb");
                $data = fread($fp, filesize(dirname(__DIR__) ."/". $value));
                fclose($fp);
                $fichierAttache = chunk_split(base64_encode($data));
                $ext = substr($value, -3) ; 
                $path = explode('/', $value);
                $fichier = $path[sizeof($path)-1];
                // attach pdf to email
                $message .= "--$mime_boundary\r\n" .
                  "Content-Type: application/$ext; " .
                  "name=\"$fichier\"\r\n" .
                  "Content-Disposition: attachment; " .
                  "filename=\"$fichier\"\r\n" .
                  "Content-Transfer-Encoding: base64\r\n" .
                  "\r\n" .
                  $fichierAttache . "\r\n" ;
            }
        }
        $message .= "--$mime_boundary--";
        $objMail = $subject;
        $msgMail = $message;
        return mail($destinataire, $subject, $message, implode("\r\n", $headers));
    }
    
    //Fonction d'envoi du mai
    function sendAdminMail ($datas){ 
        
        $destinataire = $datas['mai_destinataire'];
        $expediteur   = $datas['mai_expediteur'];
        $reponse      = $expediteur;
        $subject = empty($datas['mai_objet']) ? $datas['mai_operation'] : $datas['mai_objet'];
        
        $semi_rand     = md5(time());
        $mime_boundary = "==Multipart_Boundary_x{$semi_rand}x";
        /*$message = "--$mime_boundary\r\n" .
        "Content-Type: text/html; charset=\"utf-8\"\r\n" .
        "Content-Transfer-Encoding: 8bit\r\n\r\n" .
        addslashes($datas['mai_contenu'])."\r\n\r\n" ;*/
        
        /*To send HTML mail, the Content-type header must be set*/
        $headers[] = "MIME-Version: 1.0";
        $headers[] = "Content-type: multipart/related; boundary=\"$mime_boundary\"";
        $headers[] = "Reply-To: $expediteur";
        $headers[] = "From: Boubane services <$expediteur>";
        $headers[] = "X-Mailer: PHP/" . phpversion();
        
        //$message .= "--$mime_boundary--";
        return mail($destinataire, $subject, addslashes($datas['mai_contenu']), implode("\r\n", $headers));
    }
}

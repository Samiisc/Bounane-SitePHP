<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace databases;

/**
 * Description of main
 *
 * @author Mathias
 */
class Application extends \databases\Database{
    
    function __construct() {
        parent::__construct();
    }

    public function getUserBySession($sessionId) {
        ;
    }

    //******** FROM HERE ********//
    //****PUT YOUR CODE BELOW****//
    
    //Headers HTML en BDD
    function get_factory_headers () {
        return $this->db->select()->from('factory')->results()->first()->getArray();
    }
    
    //Contacts factory en BDD
    function get_factory_contacts (){
        return $this->db->select()->from('factorycontact')->results()->first()->getObject();
    }
    
    //SQL1 : Statistique de visite
    function get_visited_page (\forms\Stat_visitedpageForm $frm){
        $clause = $this->db->whereClause(array('routes','=',$frm->getRoutes()))->_and(array('vues','=',$frm->getVues()))->_and(array('dateVisit','=',$frm->getDateVisit()));
        return $this->db->select()->from($frm->getTable())->where($clause)->results();
    }
    function create_visited_page (\forms\Stat_visitedpageForm $frm){
        $data = array($frm->getIdent(),$frm->getRoutes(),$frm->getVues(),$frm->getDateVisit(),$frm->getWithSession(),$frm->getWithoutSession());
        return $this->db->insert($data)->into(array($frm->getTable()))->execute();
    }
    function update_visited_page (\forms\Stat_visitedpageForm $frm){
        $clause = $this->db->whereClause(array('ident','=',$frm->getIdent()));
        return $this->db->update($frm->getTable())->set(array('withSession'=>$frm->getWithSession(),'withoutSession'=>$frm->getWithoutSession()))->where($clause)->execute();
    }
    //Permet de charger les image du slider sselon la route et la vue chargées
    function get_slider_by_route_and_view ($routeName, $viewName=''){
        $clause = $this->db->whereClause(array('sli_routes','=',$routeName));
        if(!empty($viewName)){
            $clause->_or(array('sli_vues','=',$viewName));
        }
        return $this->db->select()->from('slider')->where($clause)->results()->all()->getArray();
    }
    //Type operation : Permet de charger les types d'annonces (chambres, studio...)
    function get_liste_operations(){
        return $this->db->select()->from('immobiliers_natureannonce')->results()->all()->getArray();
    }
    function get_global_records ($table, $clause=array()){
        if(sizeof($clause)>0){
            $clause = $this->db->whereClause($clause);
            return $this->db->select()->from($table)->where($clause)->results()->all()->getArray();
        }
        return $this->db->select()->from($table)->results()->all()->getArray();
    }
    function get_cycles_by_id ($id=0){
        $clause = $this->db->whereClause(array('etc_ident ', '=', (int)$id));
        $request = $this->db->select()->from('etudes_cycles')->where($clause)->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    //Type immobilier : Permet de charger les types un type de bien immobilier
    function get_type_immobiliers_actif($id=0, $libelle = '', $actif = 1){
        $clause = $this->db->whereClause(array('typ_actif','=',$actif));
        if($id>0){
            $clause->_and(array('typ_ident','=',(int)$id));
        }
        if(!empty($libelle)){
            $clause->_and(array('typ_libelle','=',$libelle));
        }
        $rs = $this->db->select()->from('immobiliers_typeannonces')->where($clause)->results();
        return ($rs->count() > 0 ? $rs->all()->getArray() : array());
    }
    //Type immobilier : Permet de charger tous les types de biens immobiliers
    function get_type_immobiliers_all(\forms\ImmobiliersTypeAnnonces $form){
        $rs = $this->db->select()->from($form->getTable())->results();
        return ($rs->count() > 0 ? $rs->all()->getArray() : array());
    }
    //Mise à jour d'un nouveau type d'immobilier
    function update_type_immobiliers (\forms\ImmobiliersTypeAnnonces $form){
        $datas = array();
        $clause = $this->db->whereClause(array('typ_ident','=',(int)$form->getTyp_ident()));
        if(!is_null($form->getTyp_libelle())        && !empty($form->getTyp_libelle())){        $datas['typ_libelle'] = $form->getTyp_libelle();}
        if(!is_null($form->getTyp_image())          && !empty($form->getTyp_image())){          $datas['typ_image'] = $form->getTyp_image();}
        if(!is_null($form->getTyp_table())          && !empty($form->getTyp_table())){          $datas['typ_table'] = $form->getTyp_table();}
        if(!is_null($form->getTyp_commentaires())   && !empty($form->getTyp_commentaires())){   $datas['typ_commentaires'] = addslashes($form->getTyp_commentaires());}
        if(!is_null($form->getTyp_actif())          && !empty($form->getTyp_actif())){          $datas['typ_actif'] = (int)$form->getTyp_actif();}
        return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
    }
    //Création d'un nouveau type d'immobilier
    function insert_type_immobiliers (\forms\ImmobiliersTypeAnnonces $form){
        $data = array($form->getTyp_ident(),$form->getTyp_libelle(), $form->getTyp_image(), $form->getTyp_table(), addslashes($form->getTyp_commentaires()),(int)$form->getTyp_actif());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    

    //Immobilier : Permet de charger la liste des demandes de location de materiels
    function get_liste_locations_immobiliers(\forms\ImmobiliersFormMateriels $form){
        return $this->db->select()->from($form->getTable())->results()->all()->getArray();
    }
    //Immobilier : Permet de charger la liste des matériels en vente/location
    function get_location_immobiliers_by_ids(\forms\ImmobiliersFormMateriels $form){
        if(!is_null($form->getLocation_ident()) && (int)$form->getLocation_ident()>0){
            $clause = $this->db->whereClause(array('loc_ident','=',(int)$form->getLocation_ident()));
        }
        if(!is_null($form->getMateriel_ident()) && (int)$form->getMateriel_ident()>0){
            $clause = $this->db->whereClause(array('loc_materiel','=',$form->getMateriel_ident()));
        }
        if(isset($clause)) {
            $request = $this->db->select(array($form->getTable().'.* '))
                ->join(array($form->getTable(),'regions'),array('loc_region','reg_ident'),array('reg_libelle'))
                ->join(array($form->getTable(),'villes'),array('loc_ville','vil_ident'),array('vil_libelle'))
                ->join(array($form->getTable(),'immobiliers_materiels'),array('loc_materiel','mat_ident'),array('mat_libelle','mat_type'))
                ->from($form->getTable())->where($clause)->results();
            return ($request->count()>0 ? $request->all()->getArray() : array());
        }
        return array();
    }
    //Immobilier : Permet de charger la liste des matériels en vente/location
    function get_liste_materiels_immobiliers(){
        return $this->db->select()->from('immobiliers_materiels')->results()->all()->getArray();
    }
    //Immobilier : Permet de charger la liste des matériels en vente/location
    function get_materiels_immobiliers_by_ids($materiel = array()){
        if(isset($materiel['mat_ident']) && (int)$materiel['mat_ident']>0){
            $clause = $this->db->whereClause(array('mat_ident','=',(int)$materiel['mat_ident']));
        }
        if(isset($materiel['mat_type']) && !empty(trim($materiel['mat_type']))){
            $clause = $this->db->whereClause(array('mat_type','=',$materiel['mat_type']));
        }
        if(isset($clause)) {
            $request = $this->db->select()->from('immobiliers_materiels')->where($clause)->results();
            return ($request->count()>0 ? $request->all()->getArray() : array());
        }
        return array();
    }
    //demande de location de maeriels immobilier
    function insert_location_materiels (\forms\ImmobiliersFormMateriels $form){
        $data = array(
            (int)$form->getLocation_ident(),
            (int)$form->getMateriel_ident(), 
            addslashes($form->getLocation_societe()), 
            $form->getLocation_societe_email(), 
            $form->getLocation_societe_telephone(), 
            addslashes($form->getLocation_societe_adresse()),
            $form->getLocation_personne_contact(),
            $form->getLocation_personne_contact_telephone(),
            addslashes($form->getLocation_materiel()),
            $form->getLocation_region(),
            addslashes($form->getLocation_ville()),
            $form->getLocation_date_debut(),
            $form->getLocation_date_fin(),
            addslashes($form->getLocation_commentaires()),
            date('Y-m-d')
        );
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    
    function get_liste_regions_by_pays($pays = 1){
        $clause = $this->db->whereClause(array('reg_pays','=',$pays));
        return $this->db->select()->from('regions')->where($clause)->results()->all()->getArray();
    }
    //Chargement des villes d'une région via son ID Région
    function get_liste_villes_by_region($regionId){
        $clause = $this->db->whereClause(array('vil_region','=',$regionId));
        return $this->db->select()->from('villes')->where($clause)->results()->all()->getArray();
    }
    //Permet de charge la liste des pays autorisés par rapport au module en parametre
    function get_liste_pays ($module = ''){
        if(!empty($module) && in_array($module, array('immobiliers','emplois','etudes','voyages'))){
            $clause = $this->db->whereClause(array('pay_'.$module,'=',1));
            return $this->db->select()->from('pays')->where($clause)->results()->all()->getArray();
        }
        else {
            return $this->db->select()->from('pays')->results()->all()->getArray();
        }
        
    }
    //Recupere le titre déja indiqué d'un utilisateur existant
    function get_titre_titre ($email){
        $request = $this->db->select(array('etb_titre as "titre"'))->from('etudes_bourses')->where($this->db->whereClause(array('etb_email','=',$email)))
                ->union(array('etl_titre as "titre"'))->from('etudes_logements')->where($this->db->whereClause(array('etl_ident','=',$email)))
                ->union(array('eto_titre as "titre"'))->from('etudes_orientations')->where($this->db->whereClause(array('eto_email','=',$email)))
                ->union(array('epc_titre as "titre"'))->from('etudes_preinscription_civilite')->where($this->db->whereClause(array('epc_email','=',$email)))
                ->union(array('vob_titre as "titre"'))->from('voyages_billets')->where($this->db->whereClause(array('vob_email','=',$email)))
                ->union(array('vov_titre as "titre"'))->from('voyages_visas')->where($this->db->whereClause(array('vov_email','=',$email)));
        return $request->results()->all()->getArray();
    }
    //Liste des compagnie aérienne
    function get_compagnies (){
        return $this->db->select()->from('voyages_compagnies')->results()->all()->getArray();
    }
    //Permet de un pays par son libelle
    function get_pays_by_libelle ($module='', $libelle = ''){
        $clause = $this->db->whereClause(array('pay_libelle','=',$libelle))->_and(array('pay_'.$module,'=',1));
        return $this->db->select()->from('pays')->where($clause)->results()->all()->getArray();
    }
    //Permet de un pays par son libelle
    function get_pays_by_id ($id=0){
        $clause = $this->db->whereClause(array('pay_ident','=',(int)$id));
        return $this->db->select()->from('pays')->where($clause)->results()->all()->getArray();
    }
    //Permet de un pays par son libelle
    function get_region_by_id ($id=0){
        $clause = $this->db->whereClause(array('reg_ident','=',(int)$id));
        return $this->db->select()->from('regions')->where($clause)->results()->all()->getArray();
    }
    //Permet de un pays par son libelle
    function get_ville_by_id ($id=0){
        $clause = $this->db->whereClause(array('vil_ident','=',(int)$id));
        return $this->db->select()->from('villes')->where($clause)->results()->all()->getArray();
    }
    //Permet de recuperer une liste de pays par les id
    function get_pays_by_ids ($id=array()){
        $clause = $this->db->whereClause(array('pay_ident','IN',$id));
        return $this->db->select()->from('pays')->where($clause)->results()->all()->getArray();
    }
    //Chargement des quartiers d'une ville
    function get_quartiers_by_ville($villeId =0 ){
        $clause = $this->db->whereClause(array('qua_ville','=',(int)$villeId));
        return $this->db->select()->from('quartiers')->where($clause)->results()->all()->getArray();
    }
    //Permet de recuperer les nom des champs d'une table
    function get_table_column_name_and_type ($tableName){
        $clause = $this->db->whereClause(array('TABLE_NAME','=',$tableName));
        return $this->db->select(array('COLUMN_NAME', 'COLUMN_TYPE'))->from('INFORMATION_SCHEMA.COLUMNS')->where($clause)->results()->all()->getArray();
    }
    //Fonction de chargement des parametres de mail
    function get_mail_params($routeName, $mailType = null){
        $clause = $this->db->whereClause(array('epa_nature','=',$mailType))->_and(array('epa_application','=',$routeName));
        return $this->db->select()->from('email_params')->where($clause)->results()->first()->getArray();
    }
    //Fonction de chargement des templates de mail
    function get_mail_templates($routeName, $mailType = null){
        $clause = $this->db->whereClause(array('ete_nature','=',$mailType))->_and(array('ete_application','=',$routeName));
        return $this->db->select()->from('email_templates')->where($clause)->results()->first()->getArray();
    }
    //Chargement des message d'information de la plateforme
    function getAlertesInformations($cible){
        $clause = $this->db->whereClause(array('inf_cible','=',$cible))->_and(array('inf_actif','=',1));
        return $this->db->select()->from('informations')->where($clause)->results()->all()->getArray();
    }
    //Authen
    function get_member(\forms\MemberUserForm $form){
        $clause = $this->db->whereClause(array('mem_actif','=',(int)$form->getActif()));
        if((int)$form->getIdent()>0){
            $clause->_and(array('mem_ident','=',(int)$form->getIdent()));
        } 
        if(!empty($form->getLogin())){
            $clause->_and(array('mem_email','=',$form->getLogin()));
        }
        if(!empty($form->getPassword())){
            $clause->_and(array('mem_password','=',$form->getPassword()));
        }
        return $this->db->select(array('mem_ident','mem_nom','mem_prenom','mem_email','mem_code_activation'))->from($form->getTable())->where($clause)->results();
    }
    function get_member_by_id (\forms\MemberUserForm $form){
        $clause = $this->db->whereClause(array('mem_ident','=',(int)$form->getIdent()));
        if(!empty($form->getLogin())){
            $clause = $this->db->whereClause(array('mem_email','=',$form->getLogin()));
        }
        $rs = $this->db->select(array('mem_ident','mem_nom','mem_prenom','mem_email','mem_actif'))->from($form->getTable())->where($clause)->results();
        return ($rs->count()>0 ? $rs->all()->getArray() : array());
    }
    function get_member_profil_by_id (\forms\MemberProfilForm $form){
        $clause = $this->db->whereClause(array('mpr_ident','=',(int)$form->getIdent()));
        if(!empty($form->getEmail()) && $form->getEmail()!='NULL'){
            $clause = $this->db->whereClause(array('mpr_email','=',$form->getEmail()));
        }
        if((int)$form->getMembre()>0){
            $clause = $this->db->whereClause(array('mpr_membre','=',(int)$form->getMembre()));
        }
        $rs = $this->db->select()
                ->join(array($form->getTable(),'membres'),array('mpr_membre','mem_ident'),array('mem_dateins','mem_nom','mem_prenom'))
                ->from($form->getTable())->where($clause)->results();
        return ($rs->count()>0 ? $rs->all()->getArray() : array());
    }
    //Création du compte membre
    function insert_member (\forms\MemberInscriptionForm $form){
        $data = array($form->getIdent(),$form->getDateops(), $form->getNom(), $form->getPrenom(), $form->getLogin(),$form->getPassword(),$form->getCodeactivation(), $form->getActif());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Création du profil du compte membre
    function insert_member_profil (\forms\MemberProfilForm $form){
        $data = array(
            $form->getIdent(),
            $form->getMembre(), 
            $form->getPrenom(), 
            $form->getNom(), 
            $form->getTitre(), 
            $form->getPaysorigine(), 
            $form->getPaysresidence(),
            $form->getVille(),
            $form->getAdresse(),
            $form->getEmail(), 
            $form->getTelephone(), 
            $form->getDatenaissance(), 
            $form->getLieunaissance(), 
            $form->getPapiertype(), 
            $form->getPapiernumero(), 
            $form->getPapierpays(), 
            $form->getPapierdebut(), 
            $form->getPapierfin(), 
            $form->getPassportfin(), 
            $form->getBacannee(), 
            $form->getBacserie(), 
            $form->getBactentatives(), 
            $form->getDernierdiplome(), 
            $form->getNiveau(), 
            $form->getSpecialite(),
            $form->getDiplomeannee(),
            $form->getDiplomepays(),
            $form->getDiplomeville(),
            $form->getDiplomedomaine(),
            $form->getDiplomeetablissement(),
            $form->getActiviteactuelle(),
            date('Y-m-d'));
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Mise à jour du membre
    function update_member (\forms\MemberInscriptionForm $form){
        $datas = array();
        $clause = $this->db->whereClause(array('mem_ident','=',(int)$form->getIdent()));
        if(!is_null($form->getNom())        && !empty($form->getNom())){        $datas['mem_nom'] = $form->getNom();}
        if(!is_null($form->getDateops())    && !empty($form->getDateops())){    $datas['mem_dateins'] = $form->getDateops();}
        if(!is_null($form->getPrenom())     && !empty($form->getPrenom())){     $datas['mem_prenom'] = $form->getPrenom();}
        if(!is_null($form->getLogin())      && !empty($form->getLogin())){      $datas['mem_email'] = $form->getLogin();}
        if(!is_null($form->getPassword())   && !empty($form->getPassword())){   $datas['mem_password'] = $form->getPassword();}
        if(!is_null($form->getCodeactivation()) && !empty($form->getCodeactivation())){ $datas['mem_code_activation'] = $form->getCodeactivation();}
        if(!is_null($form->getActif())          && !empty($form->getActif())){          $datas['mem_actif'] = (int)$form->getActif();}
        return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
    }
    //Mise à jour du profil membre
    function update_member_profil (\forms\MemberProfilForm $form){
        $datas = array();
        $clause = $this->db->whereClause(array('mpr_membre','=',(int)$form->getMembre()));
        if(!is_null($form->getEmail()) && !empty($form->getEmail())){
            $clause->_and(array('mpr_email','=',$form->getEmail()));
        }
        if(!is_null($form->getTitre()) && !empty($form->getTitre()) && $form->getTitre() != 'NULL'){        $datas['mpr_titre'] = $form->getTitre();}
        if(!is_null($form->getPrenom()) && !empty($form->getPrenom()) && $form->getPrenom() != 'NULL'){        $datas['mpr_prenom'] = $form->getPrenom();}
        if(!is_null($form->getNom()) && !empty($form->getNom()) && $form->getNom() != 'NULL'){        $datas['mpr_nom'] = $form->getNom();}
        if(!is_null($form->getPaysorigine()) && !empty($form->getPaysorigine()) && $form->getPaysorigine() != 'NULL'){        $datas['mpr_paysorigine'] = $form->getPaysorigine();}
        if(!is_null($form->getPaysresidence()) && !empty($form->getPaysresidence()) && $form->getPaysresidence() != 'NULL'){        $datas['mpr_paysresidence'] = $form->getPaysresidence();}
        if(!is_null($form->getVille()) && !empty($form->getVille()) && $form->getVille() != 'NULL'){        $datas['mpr_ville'] = addslashes($form->getVille());}
        if(!is_null($form->getAdresse()) && !empty($form->getAdresse()) && $form->getAdresse() != 'NULL'){        $datas['mpr_adresse'] = addslashes($form->getAdresse());}
        if(!is_null($form->getTelephone()) && !empty($form->getTelephone()) && $form->getTelephone() != 'NULL'){        $datas['mpr_telephone'] = $form->getTelephone();}
        if(!is_null($form->getDatenaissance()) && !empty($form->getDatenaissance()) && $form->getDatenaissance() != 'NULL'){        $datas['mpr_datenaissance'] = $form->getDatenaissance();}
        if(!is_null($form->getLieunaissance()) && !empty($form->getLieunaissance()) && $form->getLieunaissance() != 'NULL'){        $datas['mpr_lieunaissance'] = addslashes($form->getLieunaissance());}
        if(!is_null($form->getPapiertype()) && !empty($form->getPapiertype()) && $form->getPapiertype() != 'NULL'){        $datas['mpr_papiertype'] = $form->getPapiertype();}
        if(!is_null($form->getPapiernumero()) && !empty($form->getPapiernumero()) && $form->getPapiernumero() != 'NULL'){        $datas['mpr_papiernumero'] = $form->getPapiernumero();}
        if(!is_null($form->getPapierpays()) && !empty($form->getPapierpays()) && $form->getPapierpays() != 'NULL'){        $datas['mpr_papierpays'] = $form->getPapierpays();}
        if(!is_null($form->getPapierdebut()) && !empty($form->getPapierdebut()) && $form->getPapierdebut() != 'NULL'){        $datas['mpr_papierdebut'] = $form->getPapierdebut();}
        if(!is_null($form->getPapierfin()) && !empty($form->getPapierfin()) && $form->getPapierfin() != 'NULL'){        $datas['mpr_papierfin'] = $form->getPapierfin();}
        if(!is_null($form->getPassportfin()) && !empty($form->getPassportfin()) && $form->getPassportfin() != 'NULL'){        $datas['mpr_passportfin'] = $form->getPassportfin();}
        if(!is_null($form->getBacannee()) && !empty($form->getBacannee()) && $form->getBacannee() != 'NULL'){        $datas['mpr_bacannee'] = $form->getBacannee();}
        if(!is_null($form->getBacserie()) && !empty($form->getBacserie()) && $form->getBacserie() != 'NULL'){        $datas['mpr_bacserie'] = $form->getBacserie();}
        if(!is_null($form->getBactentatives()) && !empty($form->getBactentatives()) && $form->getBactentatives() != 'NULL'){        $datas['mpr_bactentatives'] = $form->getBactentatives();}
        if(!is_null($form->getDernierdiplome()) && !empty($form->getDernierdiplome()) && $form->getDernierdiplome() != 'NULL'){        $datas['mpr_dernierdiplome'] = addslashes($form->getDernierdiplome());}
        if(!is_null($form->getNiveau()) && !empty($form->getNiveau()) && $form->getNiveau() != 'NULL'){        $datas['mpr_niveau'] = $form->getNiveau();}
        if(!is_null($form->getSpecialite()) && !empty($form->getSpecialite()) && $form->getSpecialite() != 'NULL'){        $datas['mpr_specialite'] = addslashes($form->getSpecialite());}
        if(!is_null($form->getDiplomeannee()) && !empty($form->getDiplomeannee()) && $form->getDiplomeannee() != 'NULL'){        $datas['mpr_diplomeannee'] = $form->getDiplomeannee();}
        if(!is_null($form->getDiplomepays()) && !empty($form->getDiplomepays()) && $form->getDiplomepays() != 'NULL'){        $datas['mpr_diplomepays'] = $form->getDiplomepays();}
        if(!is_null($form->getDiplomeville()) && !empty($form->getDiplomeville()) && $form->getDiplomeville() != 'NULL'){        $datas['mpr_diplomeville'] = $form->getDiplomeville();}
        if(!is_null($form->getDiplomedomaine()) && !empty($form->getDiplomedomaine()) && $form->getDiplomedomaine() != 'NULL'){        $datas['mpr_diplomedomaine'] = addslashes($form->getDiplomedomaine());}
        if(!is_null($form->getDiplomeetablissement()) && !empty($form->getDiplomeetablissement()) && $form->getDiplomeetablissement() != 'NULL'){        $datas['mpr_diplomeetablissement'] = addslashes($form->getDiplomeetablissement());}
        if(!is_null($form->getActiviteactuelle()) && !empty($form->getActiviteactuelle()) && $form->getActiviteactuelle() != 'NULL'){        $datas['mpr_activiteactuelle'] = addslashes($form->getActiviteactuelle());}
        if(sizeof($datas)>0) { $datas['mpr_modification'] = date('Y-m-d');}
        return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
    }
    //Contact
    function insert_contact (\forms\MemberContactForm $form){
        $data = array($form->getIdent(),$form->getMembre(), $form->getPseudo(), $form->getEmail(), $form->getDatecontact(),$form->getSujet(),$form->getMessage());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Contact
    function insert_partenaire (\forms\PartenaireContactForm $form){
        $data = array($form->getIdent(),$form->getNom(), $form->getSociete(), (int)$form->getSecteur(), $form->getMotif(),$form->getTelephone(),$form->getEmail(),$form->getPoste(),$form->getDatecontact(),$form->getMessage(),0,0);
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Permet de recuperer les nom des champs d'une table
    function get_orientations (\forms\EtudesFormOrientation $frm){
        if($frm->getIdent()==0 && $frm->getEmail()==''){
            return $this->db->select(array('eto_ident','eto_pays','eto_annee_bac','eto_serie_bac','eto_tentative_bac','eto_niveau','eto_diplome','eto_specialite','eto_date_rv','eto_canal','eto_dossier','eto_traite'))
            ->join(array('etudes_orientations','pays'),array('eto_pays','pay_ident'),array('pay_libelle'))
            ->join(array('etudes_orientations','etudes_niveaux'),array('eto_niveau','niv_ident'),array('niv_libelle'))
            ->from($frm->getTable())->results()->all()->getArray();
        }
        if($frm->getIdent()>0 || $frm->getEmail()!=''){
            $clause = null;
            if($frm->getIdent()>0)
                $clause = $this->db->whereClause(array('eto_ident','=',$frm->getIdent()));
            if($frm->getEmail()!='' && is_null($clause))
                $clause = $this->db->whereClause(array('eto_email','=',$frm->getEmail()));
            if($frm->getEmail()!='' && !is_null($clause))
                $clause->_and(array('eto_email','=',$frm->getEmail()));
            return $this->db->select(array('eto_ident','eto_pays','eto_annee_bac','eto_serie_bac','eto_tentative_bac','eto_niveau','eto_diplome','eto_specialite','eto_date_rv','eto_canal','eto_dossier','eto_traite'))
            ->join(array('etudes_orientations','pays'),array('eto_pays','pay_ident'),array('pay_libelle'))
            ->join(array('etudes_orientations','etudes_niveaux'),array('eto_niveau','niv_ident'),array('niv_libelle'))
            ->from($frm->getTable())->where($clause)->results()->all()->getArray();
        }
    }
    //Demande orientation
    function insert_orientation (\forms\EtudesFormOrientation $form){
        $data = array(
            $form->getIdent(),
            $form->getTitre(), 
            $form->getNom(), 
            $form->getPrenom(), 
            $form->getEmail(), 
            $form->getTelephone(),
            (int)$form->getAnneebac(),
            (string)$form->getSeriebac(),
            (int)$form->getNombrebac(),
            (int)$form->getNiveau(),
            (int)$form->getPays(),
            addslashes($form->getDiplome()),
            addslashes($form->getSpecialite()),
            addslashes($form->getCommentaire()),
            $form->getDatecreation(),
            $form->getDaterendezvous(),
            $form->getCanal(),
            $form->getDossier(),
            $form->getTraite());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Chargement des demandes d'orientation by id et dossier
    function get_accueil_orientation($form){
        $clause = null;
        $orientations = array();
        if(!empty($form->ident) && (int)$form->ident>0){
            $clause = $this->db->whereClause(array('eto_ident','=',$form->ident));
        }
        if(!is_null($form->dossier) && $form->dossier != ''){
            if(!is_null($clause)){
                $clause->_or(array('eto_dossier','=',$form->dossier));
            } else {
                $clause = $this->db->whereClause(array('eto_dossier','=',$form->dossier));
            }
        }
        if(!is_null($form->email) && $form->email != ''){
            if(!is_null($clause)){
                $clause->_or(array('eto_email','=',$form->email));
            } else {
                $clause = $this->db->whereClause(array('eto_email','=',$form->email));
            }
        }
        if(!is_null($form->telephone) && (int)$form->telephone>0){
            if(!is_null($clause)){
                $clause->_or(array('eto_telephone','=',$form->telephone));
            } else {
                $clause = $this->db->whereClause(array('eto_telephone','=',$form->telephone));
            }
        }
        if(!is_null($clause)){
            $orientations = $this->db->select(array('eto_ident','eto_titre','eto_nom','eto_prenom','eto_email','eto_telephone','eto_annee_bac','eto_serie_bac','eto_tentative_bac','eto_niveau','eto_pays','eto_diplome','eto_specialite','eto_commentaire','eto_date_creation','eto_date_rv','eto_canal','eto_dossier','eto_traite'))
            ->join(array($form->table,'pays'),array('eto_pays','pay_ident'),array('pay_libelle'))
            ->join(array($form->table,'etudes_niveaux'),array('eto_niveau','niv_ident'),array('niv_libelle'))
            ->from($form->table)->where($clause)->results()->all()->getArray();
         }
         else {
             $orientations = $this->db->select(array('eto_ident','eto_titre','eto_nom','eto_prenom','eto_email','eto_telephone','eto_annee_bac','eto_serie_bac','eto_tentative_bac','eto_niveau','eto_pays','eto_diplome','eto_specialite','eto_commentaire','eto_date_creation','eto_date_rv','eto_canal','eto_dossier','eto_traite'))
            ->join(array($form->table,'pays'),array('eto_pays','pay_ident'),array('pay_libelle'))
            ->join(array($form->table,'etudes_niveaux'),array('eto_niveau','niv_ident'),array('niv_libelle'))
            ->from($form->table)->results()->all()->getArray();
         }
        return $orientations;
    }
    //Demande preinscription - candidat - civilite
    function insert_civilite_candidat (\forms\EtudesFormPreinscription $form){
        $data = array(
            $form->getIdent(),
            $form->getTitre(),
            $form->getPrenom(),
            $form->getNom(), 
            $form->getDatenaissance(), 
            $form->getLieunaissance(),
            $form->getTelephone1(),
            $form->getTelephone2(),
            $form->getEmail(),
            $form->getTypepapier(),
            $form->getDatedelivrance(),
            $form->getDateexpiration(),
            (int)$form->getPays(),
            $form->getVille(), 
            addslashes($form->getAdresse()),
            $form->getNumero(), 
            (int)$form->getDelivrepar(),
            (int)$form->getOrigine(),
            $form->getDatecreation(),
            $form->getDossier()
        );
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Demande preinscription - candidat - niveau
    function insert_niveau_candidat (\forms\EtudesFormPreinscription $form, $candidat){
        $data = array(
            $form->getIdent(), 
            $candidat, 
            (int)$form->getAnneebac(), 
            addslashes($form->getSeriebac()), 
            (int)$form->getNombrebac(), 
            (int)$form->getAnneedernierdiplome(),
            addslashes($form->getNomdiplome()),
            addslashes($form->getSpecialitediplome()),
            addslashes($form->getEtablissementdiplome()),
            (int)$form->getNiveauactuel(), 
            addslashes($form->getActiviteactuelle()), 
            addslashes($form->getDomainediplome()),
            (int)$form->getPaysdiplome(), 
            addslashes($form->getVillediplome()));
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Demande preinscription - candidat - destination
    function insert_destination_candidat (\forms\EtudesFormPreinscription $form, $candidat){
        $data = array(
            $form->getIdent(), 
            $candidat, 
            (int)$form->getPaysdestination(),
            addslashes($form->getVilledestination()), 
            addslashes($form->getUniversitedestination()),
            (int)$form->getPaysdestination2(),
            addslashes($form->getVilledestination2()), 
            addslashes($form->getUniversitedestination2()), 
            (int)$form->getNiveauetude(),
            addslashes($form->getSpecialiteetude()),
            $form->getMultidepots(),
            (int)$form->getNbrmultidepots(),
            addslashes($form->getConclusiondepots()));
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Demande preinscription - candidat - complements
    function insert_complements_candidat (\forms\EtudesFormPreinscription $form, $candidat){
        $data = array(
            $form->getIdent(), 
            $candidat, 
            $form->getDejasouscripteur(),
            (int)$form->getSouscripteurannee(), 
            (int)$form->getSouscripteurpays(), 
            $form->getBesoinorientation(),
            $form->getCanalprefere(),
            addslashes($form->getCommentaires()),
            $form->getGarant(),
            $form->getEnquetebs(),
            addslashes($form->getConnugracea()),
        );
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //recupere l'année académique en cours
    function get_annee_academique_courante(){
        return $this->db->select(array('eaa_annee_prec','eaa_annee_suiv','max(eaa_ident)'))->from('etudes_annees_academiques')->results()->first()->getArray();
    }
    //Demande preinscription - candidat - initialisation du paiement
    function insert_paiement_candidat (\forms\EtudesFormPreinscription $form, $candidat, $operation, $codeEdit){
        $data = array(0,$candidat,$operation,'','',0,$form->getParenttel(),$form->getRepresentantnom(),$form->getRepresentanttel(),0,0,0,$codeEdit,'0000-00-00');
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Chargement des domaines by id
    function get_all_paiement_candidat($form){
        $niveaux = array();
        $clause = $this->db->whereClause(array('epa_operation','=',$form->operation));
        if(!empty($form->ident) && (int)$form->ident >0){
            $clause->_and(array('epa_ident','=',(int)$form->ident));
        }
        if(!empty($form->pkident) && (int)$form->pkident>0){
            $clause->_and(array('epa_pk_ident','=',(int)$form->pkident));
        }
        
        if(!is_null($form->reference) && $form->reference != ''){
            $clause->_and(array('epa_reference','=',$form->reference));
        }
        if($form->operation == 'Preinscriptions'){
            $niveaux = $this->db->select(array('epa_ident','epa_pk_ident','epa_operation','epa_type_paiement','epa_reference','epa_montant','epa_parent_tel','epa_representant_nom','epa_representant_tel','epa_approuve','epa_recu_imprime','epa_engagement_imprime','epa_code_edit','epa_date'))
                ->join(array($form->table,'etudes_preinscription_civilite'),array('epa_pk_ident','epc_ident'),array('epc_ident','epc_titre','epc_prenom','epc_nom','epc_date_naissance','epc_lieu_naissance','epc_telephone1','epc_email','epc_type_papier','epc_date_delivrance','epc_date_expiration','epc_pays','epc_ville','epc_adresse','epc_numero','epc_delivre_par','epc_origine','epc_date_creation','epc_dossier'))
                ->join(array($form->table,'etudes_preinscription_niveau'),array('epa_pk_ident','epn_civilite'),array('epn_ident','epn_civilite','epn_annee_bac','epn_serie_bac','epn_nombre_bac','epn_annee_dernier_diplome','epn_nom_diplome','epn_specialite_diplome','epn_etablissement_diplome','epn_niveau_actuel','epn_activite_actuelle','epn_domaine_diplome','epn_pays_diplome','epn_ville_diplome'))
                ->join(array($form->table,'etudes_preinscription_destination'),array('epa_pk_ident','epd_civilite'),array('epd_ident','epd_civilite','epd_pays_destination','epd_ville_destination','epd_universite_destination','epd_pays_destination2','epd_ville_destination2','epd_universite_destination2','epd_niveau_etude','epd_specialite_etude','epd_multi_depots','epd_nbr_multi_depots','epd_conclusion_depots'))
                ->join(array($form->table,'etudes_preinscription_complements'),array('epa_pk_ident','epc_civilite'),array('epc_ident2','epc_civilite','epc_deja_souscripteur','epc_souscripteur_annee','epc_souscripteur_pays','epc_besoin_orientation','epc_canal_prefere','epc_commentaires','epc_garant','epc_enquete_bs','epc_connu_grace_a'))
                ->from($form->table)->where($clause)->results()->all()->getArray();
        }
        return $niveaux;
    }
    
    //Chargement des demandes d'orientation by id et dossier
    function get_demande_preinscription($form){
        $clause = null;
        $preinscriptions = array();
        if(!is_null($form->ident) && $form->ident != '' && (int)$form->ident>0){
            $clause = $this->db->whereClause(array('epc_ident','=',$form->ident));
        }
        if(!is_null($form->dossier) && $form->dossier != ''){
            if(is_null($clause)){
                $clause = $this->db->whereClause(array('epc_dossier','=',$form->dossier));
            } else {
                $clause->_or(array('epc_dossier','=',$form->dossier));
            }
        }
        if(!is_null($form->email) && $form->email != ''){
            if(is_null($clause)){
                $clause = $this->db->whereClause(array('epc_email','=',$form->email));
            } else {
                $clause->_or(array('epc_email','=',$form->email));
            }
        }
        if(!is_null($form->telephone) && (int)$form->telephone>0){
            if(!is_null($clause)){
                $clause->_or(array('epc_telephone1','=',$form->telephone));
            } else {
                $clause = $this->db->whereClause(array('epc_telephone1','=',$form->telephone));
            }
        }
        if(!is_null($form->numero) && (int)$form->numero>0){
            if(!is_null($clause)){
                $clause->_or(array('epc_numero','=',$form->numero));
            } else {
                $clause = $this->db->whereClause(array('epc_numero','=',$form->numero));
            }
        }
        if(!is_null($clause)){
            $preinscriptions = $this->db->select(array('epc_ident','epc_telephone1','epc_date_creation','epc_dossier'))
                    ->join(array($form->table,'etudes_preinscription_destination'),array('epc_ident','epd_civilite'),array('epd_pays_destination','epd_ville_destination','epd_universite_destination','epd_niveau_etude'))
                    ->join(array('etudes_preinscription_destination','pays'),array('epd_pays_destination','pay_ident'),array('pay_libelle'))
                    ->join(array('etudes_preinscription_destination','etudes_niveaux'),array('epd_niveau_etude','niv_ident'),array('niv_libelle'))
                    ->join(array($form->table,'etudes_paiements'),array('epc_ident','epa_pk_ident'),array('epa_operation','epa_reference','epa_montant','epa_approuve','epa_recu_imprime','epa_engagement_imprime'))
                    ->from($form->table)->where($clause)->results()->all()->getArray();
            //$preinscriptions = $this->db->select()->from($form->table)->where($clause)->results()->all()->getArray();
         }
         else {
             $preinscriptions = $this->db->select(array('epc_ident','epc_telephone1','epc_date_creation','epc_dossier'))
                    ->join(array($form->table,'etudes_preinscription_destination'),array('epc_ident','epd_civilite'),array('epd_pays_destination','epd_ville_destination','epd_universite_destination','epd_niveau_etude'))
                    ->join(array('etudes_preinscription_destination','pays'),array('epd_pays_destination','pay_ident'),array('pay_libelle'))
                    ->join(array('etudes_preinscription_destination','etudes_niveaux'),array('epd_niveau_etude','niv_ident'),array('niv_libelle'))
                    ->join(array($form->table,'etudes_paiements'),array('epc_ident','epa_pk_ident'),array('epa_operation','epa_reference','epa_montant','epa_approuve','epa_recu_imprime','epa_engagement_imprime'))
                    ->from($form->table)->results()->all()->getArray();
            //$preinscriptions = $this->db->select()->from($form->table)->results()->all()->getArray();
         }
        return $preinscriptions;
    }
    function get_single_preinscription($form){
         $clause = null;
        $preinscriptions = array();
        if(!is_null($form->ident) && $form->ident != '' && (int)$form->ident>0){
            $clause = $this->db->whereClause(array('epc_ident','=',(int)$form->ident));
        }
        if(!is_null($form->dossier) && $form->dossier != ''){
            if(is_null($clause)){
                $clause = $this->db->whereClause(array('epc_dossier','=',$form->dossier));
            } else {
                $clause->_or(array('epc_dossier','=',$form->dossier));
            }
        }
        if(!is_null($form->email) && $form->email != ''){
            if(is_null($clause)){
                $clause = $this->db->whereClause(array('epc_email','=',$form->email));
            } else {
                $clause->_or(array('epc_email','=',$form->email));
            }
        }
        if(!is_null($form->telephone) && (int)$form->telephone>0){
            if(!is_null($clause)){
                $clause->_or(array('epc_telephone1','=',$form->telephone));
            } else {
                $clause = $this->db->whereClause(array('epc_telephone1','=',$form->telephone));
            }
        }
        if(!is_null($form->numero) && (int)$form->numero>0){
            if(!is_null($clause)){
                $clause->_or(array('epc_numero','=',$form->numero));
            } else {
                $clause = $this->db->whereClause(array('epc_numero','=',$form->numero));
            }
        }
        if(!is_null($clause)){
            $preinscriptions = $this->db->select()
                    ->join(array($form->table,'etudes_preinscription_destination'),array('epc_ident','epd_civilite'),array('*'))
                    ->join(array($form->table,'etudes_preinscription_niveau'),array('epc_ident','epn_civilite'),array('*'))
                    ->join(array($form->table,'etudes_preinscription_complements'),array('epc_ident','epc_civilite'),array('*'))
                    ->join(array($form->table,'etudes_paiements'),array('epc_ident','epa_pk_ident'),array('*'))
                    ->from($form->table)->where($clause)->limits(1)->results();
         }
         else {
             $preinscriptions = $this->db->select()
                    ->join(array($form->table,'etudes_preinscription_destination'),array('epc_ident','epd_civilite'),array())
                    ->join(array($form->table,'etudes_preinscription_niveau'),array('epc_ident','epn_civilite'),array())
                    ->join(array($form->table,'etudes_preinscription_complements'),array('epc_ident','epc_civilite'),array())
                    ->join(array($form->table,'etudes_paiements'),array('epc_ident','epa_pk_ident'),array())
                    ->from($form->table)->limits(1)->results();
         }
        return ($preinscriptions->count()>0 ? $preinscriptions->all()->getArray() : array());
    }
    //Chargement des demandes d'orientation by id et dossier
    function get_demande_visa($form){
        $clause = null;
        $visas = array();
        if(!empty($form->ident) && (int)$form->ident>0){
            $clause = $this->db->whereClause(array('vov_ident','=',$form->ident));
        }
        if(!is_null($form->dossier) && $form->dossier != ''){
            if(!is_null($clause)){
                $clause->_and(array('vov_dossier','=',$form->dossier));
            } else {
                $clause = $this->db->whereClause(array('vov_dossier','=',$form->dossier));
            }
        }
        if(!is_null($form->email) && $form->email != ''){
            if(!is_null($clause)){
                $clause->_and(array('vov_email','=',$form->email));
            } else {
                $clause = $this->db->whereClause(array('vov_email','=',$form->email));
            }
        }
        if(!is_null($form->telephone) && (int)$form->telephone>0){
            if(!is_null($clause)){
                $clause->_or(array('vov_telephone','=',$form->telephone));
            } else {
                $clause = $this->db->whereClause(array('vov_telephone','=',$form->telephone));
            }
        }
        if(!is_null($clause)){
            $visas = $this->db->select(array('vov_ident','vov_titre','vov_nom','vov_prenom','vov_email','vov_telephone','vov_pays','vov_ville','vov_universite','vov_prise_encharge','vov_logement','vov_passeport','vov_expiration_passeport','vov_commentaire','vov_date_creation','vov_dossier','vov_traite'))
            ->join(array($form->table,'pays'),array('vov_pays','pay_ident'),array('pay_libelle'))
            ->from($form->table)->where($clause)->results()->all()->getArray();
         }
         else {
             $visas = $this->db->select(array('vov_ident','vov_titre','vov_nom','vov_prenom','vov_email','vov_telephone','vov_pays','vov_ville','vov_universite','vov_prise_encharge','vov_logement','vov_passeport','vov_expiration_passeport','vov_commentaire','vov_date_creation','vov_dossier','vov_traite'))
            ->join(array($form->table,'pays'),array('vov_pays','pay_ident'),array('pay_libelle'))
            ->from($form->table)->results()->all()->getArray();
         }
        return $visas;
    }
    //Chargement des demandes d'orientation by id et dossier
    function get_demande_billet($form){
        $clause = null;
        $billets = array();
        if(!empty($form->ident) && (int)$form->ident>0){
            $clause = $this->db->whereClause(array('vob_ident','=',$form->ident));
        }
        if(!is_null($form->dossier) && $form->dossier != ''){
            if(!is_null($clause)){
                $clause->_and(array('vob_dossier','=',$form->dossier));
            } else {
                $clause = $this->db->whereClause(array('vob_dossier','=',$form->dossier));
            }
        }
        if(!is_null($form->email) && $form->email != ''){
            if(!is_null($clause)){
                $clause->_and(array('vob_email','=',$form->email));
            } else {
                $clause = $this->db->whereClause(array('vob_email','=',$form->email));
            }
        }
        if(!is_null($form->telephone) && (int)$form->telephone>0){
            if(!is_null($clause)){
                $clause->_or(array('vob_telephone','=',$form->telephone));
            } else {
                $clause = $this->db->whereClause(array('vob_telephone','=',$form->telephone));
            }
        }
        if(!is_null($clause)){
            $billets = $this->db->select(array('vob_ident','vob_titre','vob_nom','vob_prenom','vob_email','vob_telephone','vob_pays','vob_ville','vob_date_voyage','vob_date_retour','vob_escale','vob_accueil','vob_compagnie','vob_type_voyage','vob_assurance','vob_visite_medicale','vob_commentaire','vob_date_creation','vob_dossier','vob_traite'))
            ->join(array($form->table,'pays'),array('vob_pays','pay_ident'),array('pay_libelle'))
            ->join(array($form->table,'voyages_compagnies'),array('vob_compagnie','voc_ident'),array('voc_libelle'))
            ->from($form->table)->where($clause)->results()->all()->getArray();
         }
         else {
             $billets = $this->db->select(array('vob_ident','vob_titre','vob_nom','vob_prenom','vob_email','vob_telephone','vob_pays','vob_ville','vob_date_voyage','vob_date_retour','vob_escale','vob_accueil','vob_compagnie','vob_type_voyage','vob_assurance','vob_visite_medicale','vob_commentaire','vob_date_creation','vob_dossier','vob_traite'))
            ->join(array($form->table,'pays'),array('vob_pays','pay_ident'),array('pay_libelle'))
            ->join(array($form->table,'voyages_compagnies'),array('vob_compagnie','voc_ident'),array('voc_libelle'))
            ->from($form->table)->results()->all()->getArray();
         }
        return $billets;
    }
    //Chargement des demandes d'orientation by id et dossier
    function get_demande_logement($form){
        $clause = null;
        $logements = array();
        if(!empty($form->ident) && (int)$form->ident>0){
            $clause = $this->db->whereClause(array('etl_ident','=',$form->ident));
        }
        if(!is_null($form->dossier) && $form->dossier != ''){
            if(!is_null($clause)){
                $clause->_and(array('etl_dossier','=',$form->dossier));
            } else {
                $clause = $this->db->whereClause(array('etl_dossier','=',$form->dossier));
            }
        }
        if(!is_null($form->email) && $form->email != ''){
            if(!is_null($clause)){
                $clause->_and(array('etl_email','=',$form->email));
            } else {
                $clause = $this->db->whereClause(array('etl_email','=',$form->email));
            }
        }
        if(!is_null($form->telephone) && (int)$form->telephone>0){
            if(!is_null($clause)){
                $clause->_or(array('etl_telephone','=',$form->telephone));
            } else {
                $clause = $this->db->whereClause(array('etl_telephone','=',$form->telephone));
            }
        }
        if(!is_null($clause)){
            $logements = $this->db->select(array('etl_ident','etl_titre','etl_nom','etl_prenom','etl_email','etl_telephone','etl_pays','etl_ville','etl_universite','etl_niveau','etl_commentaire','etl_date_creation','etl_dossier','etl_traite'))
                ->join(array($form->table,'pays'),array('etl_pays','pay_ident'),array('pay_libelle'))
                ->join(array($form->table,'etudes_niveaux'),array('etl_niveau','niv_ident'),array('niv_libelle'))
                ->from($form->table)->where($clause)->results()->all()->getArray();
         }
         else {
             $logements = $this->db->select(array('etl_ident','etl_titre','etl_nom','etl_prenom','etl_email','etl_telephone','etl_pays','etl_ville','etl_universite','etl_niveau','etl_commentaire','etl_date_creation','etl_dossier','etl_traite'))
                ->join(array($form->table,'pays'),array('etl_pays','pay_ident'),array('pay_libelle'))
                ->join(array($form->table,'etudes_niveaux'),array('etl_niveau','niv_ident'),array('niv_libelle'))
                ->from($form->table)->results()->all()->getArray();
         }
        return $logements;
    }
    //Chargement des demandes d'orientation by id et dossier
    function get_demande_bourse($form){
        $clause = null;
        $bourses = array();
        if(!empty($form->ident) && (int)$form->ident>0){
            $clause = $this->db->whereClause(array('etb_ident','=',$form->ident));
        }
        if(!is_null($form->dossier) && $form->dossier != ''){
            if(!is_null($clause)){
                $clause->_and(array('etb_dossier','=',$form->dossier));
            } else {
                $clause = $this->db->whereClause(array('etb_dossier','=',$form->dossier));
            }
        }
        if(!is_null($form->email) && $form->email != ''){
            if(!is_null($clause)){
                $clause->_and(array('etb_email','=',$form->email));
            } else {
                $clause = $this->db->whereClause(array('etb_email','=',$form->email));
            }
        }
        if(!is_null($form->telephone) && (int)$form->telephone>0){
            if(!is_null($clause)){
                $clause->_or(array('etb_telephone','=',$form->telephone));
            } else {
                $clause = $this->db->whereClause(array('etb_telephone','=',$form->telephone));
            }
        }
        if(!is_null($clause)){
            $bourses = $this->db->select(array('etb_ident','etb_titre','etb_nom','etb_prenom','etb_email','etb_telephone','etb_pays','etb_ville','etb_universite','etb_niveau','etb_specialite','etb_type_bourse','etb_commentaire','etb_date_creation','etb_dossier','etb_traite'))
                ->join(array($form->table,'pays'),array('etb_pays','pay_ident'),array('pay_libelle'))
                ->join(array($form->table,'etudes_niveaux'),array('etb_niveau','niv_ident'),array('niv_libelle'))
                ->from($form->table)->where($clause)->results()->all()->getArray();
        }
        else {
            $bourses = $this->db->select(array('etb_ident','etb_titre','etb_nom','etb_prenom','etb_email','etb_telephone','etb_pays','etb_ville','etb_universite','etb_niveau','etb_specialite','etb_type_bourse','etb_commentaire','etb_date_creation','etb_dossier','etb_traite'))
                ->join(array($form->table,'pays'),array('etb_pays','pay_ident'),array('pay_libelle'))
                ->join(array($form->table,'etudes_niveaux'),array('etb_niveau','niv_ident'),array('niv_libelle'))
                ->from($form->table)->results()->all()->getArray();
        }
        return $bourses;
    }
    function get_paiement_candidat($form){
        $niveaux = array();
        $clause = $this->db->whereClause(array('epa_pk_ident','=',$form->pk_ident));
        if(!is_null($form->ident) && (int)$form->ident >0){
            $clause->_and(array('epa_ident','=',$form->ident));
        }
        if(!is_null($form->operation) && $form->operation != ''){
            $clause->_and(array('epa_operation','=',$form->operation));
        }
        if(!is_null($form->reference) && $form->reference != ''){
            $clause->_and(array('epa_reference','=',$form->reference));
        }
        if($form->operation == 'Preinscriptions'){
            $niveaux = $this->db->select(array('epa_ident','epa_operation','epa_type_paiement','epa_reference','epa_montant','epa_date','epa_parent_tel','epa_representant_nom','epa_representant_tel','epa_approuve','epa_recu_imprime','epa_engagement_imprime'))
                ->join(array('etudes_paiements','etudes_preinscription_civilite'),array('epa_pk_ident','epc_ident'),array('epc_prenom','epc_nom','epc_date_naissance','epc_lieu_naissance','epc_telephone1','epc_email','epc_adresse','epc_pays','epc_dossier'))
                ->join(array('etudes_paiements','etudes_preinscription_destination'),array('epa_pk_ident','epd_civilite'),array('epd_pays_destination','epd_ville_destination','epd_universite_destination','epd_pays_destination2','epd_ville_destination2','epd_universite_destination2','epd_niveau_etude','epd_specialite_etude'))
                ->join(array('etudes_paiements','etudes_preinscription_complements'),array('epa_pk_ident','epc_civilite'),array('epc_enquete_bs','epc_connu_grace_a'))
                ->from($form->table)->where($clause)->results()->all()->getArray();
        }
        return $niveaux;
    }
    function get_paiement_candidat_by_ids(\forms\TraitementDossierForm $form, $operaton=''){
        $clause = $this->db->whereClause(array('epa_ident','=',(int)$form->getIdent()));
        if(!is_null($form->getPkident()) && (int)$form->getPkident() >0 ){
            $clause->_and(array('epa_pk_ident','=',(int)$form->getPkident()));
        }
        if(!is_null($operaton) && trim($operaton) != ''){
            $clause->_and(array('epa_operation','=',$operaton));
        }
        return $this->db->select()->from($form->getTable())->where($clause)->results()->first()->getArray();
    }
    function update_paiement_candidat(\forms\EtudesFormEngagement $form){
        $clause = $this->db->whereClause(array('epa_ident','=',(int)$form->getIdent()));
        if(!is_null($form->getPkident()) && (int)$form->getPkident()>0){
            $clause->_and(array('epa_pk_ident','=',(int)$form->getPkident()));
        }
        if (!is_null($form->getParenttel()) && $form->getParenttel() != '' && (int) $form->getParenttel() > 0) {
            $datas['epa_parent_tel'] = $form->getParenttel();
        }
        if (!is_null($form->getRepresentantnom()) && $form->getRepresentantnom() != '') {
            $datas['epa_representant_nom'] = $form->getRepresentantnom();
        }
        if (!is_null($form->getRepresentanttel()) && $form->getRepresentanttel() != '' && (int) $form->getRepresentanttel() > 0) {
            $datas['epa_representant_tel'] = $form->getRepresentanttel();
        }
        if (!is_null($form->getApprouve()) && $form->getApprouve() == 1) {
            $datas['epa_approuve'] = $form->getApprouve();
        }
        if (!is_null($form->getRecuimprime()) && $form->getRecuimprime() == 1) {
            $datas['epa_recu_imprime'] = $form->getRecuimprime();
        }
        if (!is_null($form->getEngagementimprime()) && $form->getEngagementimprime() == 1) {
            $datas['epa_engagement_imprime'] = $form->getEngagementimprime();
        }
        if (!is_null($form->getTypepaiement()) && trim($form->getTypepaiement()) != '') {
            $datas['epa_type_paiement'] = $form->getTypepaiement();
        }
        if (!is_null($form->getReference()) && trim($form->getReference()) != '') {
            $datas['epa_reference'] = $form->getReference();
        }
        if (!is_null($form->getMontant()) && (int) $form->getMontant() > 0) {
            $datas['epa_montant'] = $form->getMontant();
        }
        if (!is_null($form->getCreation()) && $form->getCreation() != '') {
            $datas['epa_date'] = $form->getCreation();
        }
        return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
    }
    //Demande de billet
    function insert_demande_billet (\forms\EtudesFormBillet $form){
        $data = array(
            $form->getIdent(),
            $form->getTitre(), 
            $form->getNom(), 
            $form->getPrenom(), 
            $form->getEmail(), 
            $form->getTelephone(),
            (int)$form->getPays(),
            addslashes($form->getVille()),
            $form->getDatevoyage(),
            $form->getDateretour(),
            (int)$form->getEscale(),
            (int)$form->getAccueil(),
            (int)$form->getCompagnies(),
            $form->getTypevoyage(),
            $form->getAssurance(),
            $form->getVisitemedicale(),
            addslashes($form->getCommentaire()),
            $form->getDatecreation(),
            $form->getDossier(),
            (int)$form->getTraite());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //mise à jour du dossier
    function update_dossier_demande ($form) {
        if($form instanceof \forms\EtudesFormBillet){
            $clause = $this->db->whereClause(array('vob_ident','=',(int)$form->getIdent()));
            $datas['vob_dossier'] = $form->getDossier();
        }
        if($form instanceof \forms\EtudesFormVisa){
            $clause = $this->db->whereClause(array('vov_ident','=',(int)$form->getIdent()));
            $datas['vov_dossier'] = $form->getDossier();
        }
        if($form instanceof \forms\EtudesFormBourse){
            $clause = $this->db->whereClause(array('etb_ident','=',(int)$form->getIdent()));
            $datas['etb_dossier'] = $form->getDossier();
        }
        if($form instanceof \forms\EtudesFormLogement){
            $clause = $this->db->whereClause(array('etl_ident','=',(int)$form->getIdent()));
            $datas['etl_dossier'] = $form->getDossier();
        }
        if($form instanceof \forms\EtudesFormOrientation){
            $clause = $this->db->whereClause(array('eto_ident','=',(int)$form->getIdent()));
            $datas['eto_dossier'] = $form->getDossier();
        }
        if($form instanceof \forms\EtudesFormPreinscription){
            $clause = $this->db->whereClause(array('epc_ident','=',(int)$form->getIdent()));
            $datas['epc_dossier'] = $form->getDossier();
        }
        
        return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
    }
    //Mise à jour d'une demande de billet d'avion étudiant
    function update_demande_billet (\forms\EtudesFormBillet $form) {
        $datas = array();
        $clause = $this->db->whereClause(array('vob_ident','=',(int)$form->getIdent()));
        if(!is_null($form->getTitre())          && !empty($form->getTitre())){          $datas['vob_titre'] = $form->getTitre();}
        if(!is_null($form->getNom())            && !empty($form->getNom())){            $datas['vob_nom'] = $form->getNom();}
        if(!is_null($form->getPrenom())         && !empty($form->getPrenom())){         $datas['vob_prenom'] = $form->getPrenom();}
        if(!is_null($form->getEmail())          && !empty($form->getEmail())){          $datas['vob_email'] = $form->getEmail();}
        if(!is_null($form->getTelephone())      && !empty($form->getTelephone())){      $datas['vob_telephone'] = $form->getTelephone();}
        if(!is_null($form->getPays())           && !empty($form->getPays())){           $datas['vob_pays'] = $form->getPays();}
        if(!is_null($form->getVille())          && !empty($form->getVille())){          $datas['vob_ville'] = $form->getVille();}
        if(!is_null($form->getDatevoyage())     && !empty($form->getDatevoyage())){     $datas['vob_date_voyage'] = $form->getDatevoyage();}
        if(!is_null($form->getDateretour())     && !empty($form->getDateretour())){     $datas['vob_date_retour'] = $form->getDateretour();}
        if(!is_null($form->getEscale())         && !empty($form->getEscale())){         $datas['vob_escale'] = $form->getEscale();}
        if(!is_null($form->getAccueil())        && !empty($form->getAccueil())){        $datas['vob_accueil'] = $form->getAccueil();}
        if(!is_null($form->getCompagnies())     && !empty($form->getCompagnies())){     $datas['vob_compagnie'] = $form->getCompagnies();}
        if(!is_null($form->getTypevoyage())     && !empty($form->getTypevoyage())){     $datas['vob_type_voyage'] = $form->getTypevoyage();}
        if(!is_null($form->getAssurance())      && !empty($form->getAssurance())){      $datas['vob_assurance'] = $form->getAssurance();}
        if(!is_null($form->getVisitemedicale()) && !empty($form->getVisitemedicale())){ $datas['vob_visite_medicale'] = $form->getVisitemedicale();}
        if(!is_null($form->getCommentaire())    && !empty($form->getCommentaire())){    $datas['vob_commentaire'] = $form->getCommentaire();}
        if(!is_null($form->getDatecreation())   && !empty($form->getDatecreation())){   $datas['vob_date_creation'] = $form->getDatecreation();}
        if(!is_null($form->getDossier())        && !empty($form->getDossier())){        $datas['vob_dossier'] = $form->getDossier();}
        return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
    }
    //
    //Demande de visa etudes
    function insert_demande_visa (\forms\EtudesFormVisa $form){
        $data = array(
            $form->getIdent(),
            $form->getTitre(), 
            $form->getNom(), 
            $form->getPrenom(), 
            $form->getEmail(), 
            $form->getTelephone(),
            (int)$form->getPays(),
            addslashes($form->getVille()),
            addslashes($form->getUniversite()),
            (int)$form->getPriseencharge(),
            (int)$form->getLogement(),
            (int)$form->getPasseport(),
            $form->getExpirationpasseport(),
            addslashes($form->getCommentaire()),
            $form->getDatecreation(),
            $form->getDossier(),
            (int)$form->getTraite());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Demande de logement etudes
    function insert_demande_logement (\forms\EtudesFormLogement $form){
        $data = array(
            $form->getIdent(),
            $form->getTitre(), 
            $form->getNom(), 
            $form->getPrenom(), 
            $form->getEmail(), 
            $form->getTelephone(),
            (int)$form->getPays(),
            addslashes($form->getVille()),
            addslashes($form->getUniversite()),
            (int)$form->getNiveau(),
            addslashes($form->getCommentaire()),
            $form->getDatecreation(),
            $form->getDossier(),
            $form->getTraite());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Demande de bourses etudes
    function insert_demande_bourse (\forms\EtudesFormBourse $form){
        $data = array(
            $form->getIdent(),
            $form->getTitre(), 
            $form->getNom(), 
            $form->getPrenom(), 
            $form->getEmail(), 
            $form->getTelephone(),
            (int)$form->getPays(),
            addslashes($form->getVille()),
            addslashes($form->getUniversite()),
            (int)$form->getNiveau(),
            addslashes($form->getSpecialite()),
            $form->getTypebourse(),
            addslashes($form->getCommentaire()),
            $form->getDatecreation(),
            $form->getDossier(),
            $form->getTraite());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    
    //Authen
    function get_admin(\forms\MemberAdminForm $form){
        if((int)$form->getIdent()>0){
            $clause = $this->db->whereClause(array('adm_ident','=',$form->getIdent()))->_and(array('adm_actif','=',1));
        }elseif((int)$form->getMember()>0){
            $clause = $this->db->whereClause(array('adm_member','=',$form->getMember()))->_and(array('adm_actif','=',1));
        }else {
            $clause = $this->db->whereClause(array('adm_code','=',$form->getCode()))->_and(array('adm_password','=',$form->getPassword()))->_and(array('adm_actif','=',1));
        }
        return $this->db->select()->from($form->getTable())->where($clause)->results();
    }
    function get_single_admin(\forms\MemberAdminForm $form){
        $clause = $this->db->whereClause(array('adm_member','=',$form->getMember()))->_and(array('adm_password','=',$form->getPassword()))->_and(array('adm_code','=',$form->getCode()));
        return $this->db->select()->from($form->getTable())->where($clause)->results();
    }
    //Authen
    function save_stat_connexion(\forms\Stat_connexionForm $form){
        $data = array(0,$form->getMember(), $form->getDatecon(),$form->getIdsession(),'0000-00-00');
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Authent
    function save_stat_password(\forms\MemberPasswordForm $form){
        $data = array((int)$form->getIdent(),(int)$form->getMember(), $form->getDateforget(),$form->getToken(),$form->getDateactive());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Antispam
    function save_antispam(\forms\Stat_antispam $form){
        $data = array((int)$form->getIdent(),$form->getRoute(), $form->getVue(), $form->getForm(), $form->getIdfk(), $form->getIpuser(), $form->getAntispam(), $form->getDateop());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Chargement des domaines
    function get_domaines(){
        $domaine = $this->db->select()->from('domaines')->results()->all()->getArray();
        return $domaine;
    }
    //Chargement des domaines
    function get_domaines_by_id($id=0){
        $clause = $this->db->whereClause(array('dom_ident','=',(int)$id));
        $domaine = $this->db->select()->from('domaines')->where($clause)->results()->all()->getArray();
        return $domaine;
    }
    //Chargement des domaines by id
    function get_domaines_by_route($route=''){
        $clause = $this->db->whereClause(array('dom_route','=',$route));
        $domaine = $this->db->select()->from('domaines')->where($clause)->results()->all()->getArray();
        return $domaine;
    }
    //Chargement des domaines
    function get_cycles_etudes(){
        return $this->db->select()->from('etudes_cycles')->results()->all()->getArray();
    }
    //Chargement des domaines
    function get_conditions_etudes($col, $table='etudes_conditions'){
        $clause = $this->db->whereClause(array('eco_'.$col,'=',1));
        return $this->db->select(array('eco_ident','eco_libelle'))->from($table)->where($clause)->results()->all()->getArray();
    }
    //Chargement des domaines
    function get_nivaux_etudes(){
        $niveaux = $this->db->select(array('niv_ident','niv_libelle','niv_cycle','niv_code'))
                ->join(array('etudes_niveaux','etudes_cycles'),array('niv_cycle','etc_ident'),array('etc_ident','etc_libelle'))
                ->from('etudes_niveaux')->results()->all()->getArray();
        return $niveaux;
    }
    //Chargement des domaines
    function get_nivaux_etudes_by_ids($ids=array()){
        if(is_array($ids)){
            $clause = $this->db->whereClause(array('niv_ident','IN',$ids));
        } else {
            $clause = $this->db->whereClause(array('niv_ident','=',$ids));
        }
        $niveaux = $this->db->select(array('niv_ident','niv_libelle','niv_cycle','niv_code'))
                ->join(array('etudes_niveaux','etudes_cycles'),array('niv_cycle','etc_ident'),array('etc_ident','etc_libelle'))
                ->from('etudes_niveaux')->where($clause)->results()->all()->getArray();
        return $niveaux;
    }
   
    //Chargement des domaines by id
    function get_niveau_by_id($id=0){
        if(is_array($id)){
            $clause = $this->db->whereClause(array('niv_ident','IN',$id));
        } else {
            $clause = $this->db->whereClause(array('niv_ident','=',$id));
        }
        $niveaux = $this->db->select(array('niv_ident','niv_cycle','niv_libelle','niv_code'))->from('etudes_niveaux')->where($clause)->results()->all()->getArray();
        return $niveaux;
    }
    
    function get_preinscription_by_pays_niveau(\forms\EtudesFormPreinscription $form){
        $clause = $this->db->whereClause(array('etp_membre','=',(int)$form->getIdent()))->_and(array('etp_pays','=',$form->getPays()))->_and(array('etp_niveau','=',$form->getNiveau()));
        $preinscription = $this->db->select()->from($form->getTable())->where($clause)->results()->all()->getArray();
        return $preinscription;
    }
    //Etudes: Liste des representation
    function get_representants_by_Pays ($pays){
        $clause = $this->db->whereClause(array('rep_pays','=',(int)$pays));
        return $this->db->select('rep_ville')
                ->join(array('representations','personnel'),array('rep_ident','per_affectation'),array('per_affectation','per_nom','per_prenom','per_image','per_affichable','per_actif'))
                ->from('representations')->where($clause)->results()->all()->getArray();
    }
    //Etudes: Liste des representation
    function get_representants (){
        $clause = $this->db->whereClause(array('per_actif','=',1));
        return $this->db->select('rep_ville')
                ->join(array('representations','personnel'),array('rep_ident','per_affectation'),array('per_affectation','per_nom','per_prenom','per_image','per_affichable','per_actif'))
                ->from('representations')->where($clause)->results()->all()->getArray();
    }
    //Chargement des partenaires par domaine
    function get_partenaires_by_domaine($domaine_name=''){
        $clause = $this->db->whereClause(array('par_actif','=',1));
        if($domaine_name != ''){
            $clause = $this->db->whereClause(array('dom_route','=',$domaine_name))->_and(array('par_actif','=',1));
        }
        $domaine = $this->db->select(array('par_ident','par_libelle','par_lien','par_image'))
                ->join(array('partenaires','domaines'),array('par_domaine','dom_ident'),array('dom_route'))
                ->from('partenaires')->where($clause)->results()->all()->getArray();
        return $domaine;
    }
    //Chargement des contact pour partenariat par domaine
    function get_contact_partenaires_by_domaine(\forms\PartenaireContactForm $form){
        $clause = null;
        if((int)$form->getIdent()>0){
            $clause = $this->db->whereClause(array('cpa_ident','=',(int)$form->getIdent()));
        }
        if((int)$form->getSecteur()>0){
            if(is_null($clause)) {
                $clause = $this->db->whereClause(array('cpa_secteur','=',(int)$form->getSecteur()));
            } else {
                $clause->_and(array('cpa_secteur','=',(int)$form->getSecteur()));
            }
        }
        return $this->db->select()->from($form->getTable())->where($clause)->results()->all()->getArray();
    }
    //Chargement des temoignages par domaine
    function get_temoignages_by_domaine($domaine_name=''){
        $clause = $this->db->whereClause(array('tem_actif','=',1));
        if($domaine_name != ''){
            $clause = $this->db->whereClause(array('dom_route','=',$domaine_name))->_and(array('tem_actif','=',1));
        }
        $domaine = $this->db->select(array('tem_ident','tem_prenom','tem_message'))
                ->join(array('temoignages','domaines'),array('tem_domaine','dom_ident'),array('dom_route'))
                ->from('temoignages')->where($clause)->results()->all()->getArray();
        return $domaine;
    }
    //Chargement des messages whatsapp
    function get_whatsapp_messages_by_session_id (\forms\UserMessages $form){
        $clause = $this->db->whereClause(array('wha_session_id','=',$form->getWha_session_id()))->_and(array('wha_domaine','=',(int)$form->getWha_domaine()))->_and(array('wha_objet_id','=',(int)$form->getWha_objet_id()));
        $messages = $this->db->select()->from($form->getTable())->where($clause)->results()->all()->getArray();
        return $messages;
    }
    //Pre-inscription
    function record_preinscription (\forms\EtudesFormPreinscription $form){
        $data = array(
            (int)$form->getIdent()
            ,(int)$form->getMembre()
            ,$form->getEmail()
            ,(int)$form->getPays()
            ,(int)$form->getNiveau()
            ,$form->getDatesoumission()
            ,(int)$form->getStatut());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Permet d'enregistrer les messages whatsapp
    function record_whatsapp_messages (\forms\UserMessages $form){
        $data = array(
            (int)$form->getWha_ident()
            ,(int)$form->getMembre()
            ,(int)$form->getWha_domaine()
            ,$form->getWha_from()
            ,$form->getWha_session_id()
            ,(int)$form->getWha_objet_id()
            ,$form->getWha_date()
            ,$form->getWha_message()
            ,(int)$form->getWha_question()
            ,(int)$form->getWha_lu());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Permet d'enregistrer les messages whatsapp
    function record_contact_annonceur (\forms\UserMessages $form){
        $data = array(
            (int)$form->getMeu_ident()
            ,(int)$form->getMembre()
            ,(int)$form->getWha_domaine()
            ,$form->getMeu_dateRV()
            ,$form->getMeu_heureRV()
            ,(int)$form->getMeu_infoPhoto()
            ,(int)$form->getMeu_infoTexte()
            ,$form->getMeu_telephoneExp()
            ,$form->getEmail(),0);
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Permet d'enregistrer les messages whatsapp
    function record_contact_ami (\forms\UserMessages $form){
        $data = array(
            (int)$form->getMea_ident()
            ,(int)$form->getMembre()
            ,(int)$form->getWha_domaine()
            ,$form->getMea_prenomExp()
            ,$form->getMea_nomExp()
            ,$form->getEmail()
            ,$form->getMea_emailDest());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Permet d'enregistrer tous les mails envoyés
    function record_mails_sent (\forms\Stat_mails $form){
        $data = array(
            (int)$form->getIdent()
            ,$form->getOperation()
            ,$form->getDateEnvoi()
            ,$form->getEmailExp()
            ,$form->getEmailObjet()
            ,$form->getEmailDest()
            ,$form->getEmailCopie()
            ,addslashes($form->getEmailContenu()));
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Mise à jour d'un message whatsapp
    function update_whatsapp_messages (\forms\Whatsapp $form) {
        $datas = array();
        $clause = $this->db->whereClause(array('wha_ident','=',(int)$form->getWha_ident()));
        if(!is_null($form->getWha_domaine())    && !empty($form->getWha_domaine())){        $datas['wha_domaine'] = $form->getWha_domaine();}
        if(!is_null($form->getWha_from())       && !empty($form->getWha_from())){           $datas['wha_from'] = $form->getWha_from();}
        if(!is_null($form->getWha_session_id()) && !empty($form->getWha_session_id())){     $datas['wha_session_id'] = $form->getWha_session_id();}
        if(!is_null($form->getWha_objet_id())   && !empty($form->getWha_objet_id())){       $datas['wha_objet_id'] = $form->getWha_objet_id();}
        if(!is_null($form->getWha_date())       && !empty($form->getWha_date())){           $datas['wha_date'] = $form->getWha_date();}
        if(!is_null($form->getWha_message())    && !empty($form->getWha_message())){        $datas['wha_message'] = $form->getWha_message();}
        if(!is_null($form->getWha_question())   && !empty($form->getWha_question())){       $datas['wha_question'] = $form->getWha_question();}
        if(!is_null($form->getWha_lu())         && !empty($form->getWha_lu())){             $datas['wha_lu'] = $form->getWha_lu();}
        return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
    }
    //Mise à jour d'une annonce
    function update_immobilier_annonce (\forms\ImmobiliersFormAnnonce $form) {
        $datas = array();
        $clause = $this->db->whereClause(array('ann_ident','=',(int)$form->getAnn_ident()));
        $datas['ann_actif'] = (int)$form->getAnn_actif();
        $rs1 = $rs2 = 0;
        $rs1 = $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        $datas = array();
        if($rs1 || $form->getAnn_actif()){
            if($form->getAnn_objet_annonce() instanceof \forms\ImmobiliersFormVillas){
                $clause = $this->db->whereClause(array('vill_ident','=',(int)$form->getAnn_objet_annonce()->getVill_ident()));
                if(!is_null($form->getAnn_objet_annonce()->getVill_expiration())            && !empty($form->getAnn_objet_annonce()->getVill_expiration())){         $datas['vill_expiration'] = $form->getAnn_objet_annonce()->getVill_expiration();}
                if(!is_null($form->getAnn_objet_annonce()->getVill_resume())                && !empty($form->getAnn_objet_annonce()->getVill_resume())){             $datas['vill_resume'] = $form->getAnn_objet_annonce()->getVill_resume();}
                if(!is_null($form->getAnn_objet_annonce()->getVill_description())           && !empty($form->getAnn_objet_annonce()->getVill_description())){        $datas['vill_description'] = $form->getAnn_objet_annonce()->getVill_description();}
                
            }
            if($form->getAnn_objet_annonce() instanceof \forms\ImmobiliersFormAppartement){
                $clause = $this->db->whereClause(array('app_ident','=',(int)$form->getAnn_objet_annonce()->getApp_ident()));
                if(!is_null($form->getAnn_objet_annonce()->getApp_expiration())          && !empty($form->getAnn_objet_annonce()->getApp_expiration())){            $datas['app_expiration'] = $form->getAnn_objet_annonce()->getApp_expiration();}
                if(!is_null($form->getAnn_objet_annonce()->getApp_resume())                && !empty($form->getAnn_objet_annonce()->getApp_resume())){              $datas['app_resume'] = $form->getAnn_objet_annonce()->getApp_resume();}
                if(!is_null($form->getAnn_objet_annonce()->getApp_description())           && !empty($form->getAnn_objet_annonce()->getApp_description())){         $datas['app_description'] = $form->getAnn_objet_annonce()->getApp_description();}
            }
            if($form->getAnn_objet_annonce() instanceof \forms\ImmobiliersFormChambre){
                $clause = $this->db->whereClause(array('cha_ident','=',(int)$form->getAnn_objet_annonce()->getCha_ident()));
                if(!is_null($form->getAnn_objet_annonce()->getCha_expiration())          && !empty($form->getAnn_objet_annonce()->getCha_expiration())){            $datas['cha_expiration'] = $form->getAnn_objet_annonce()->getCha_expiration();}
                if(!is_null($form->getAnn_objet_annonce()->getCha_resume())                && !empty($form->getAnn_objet_annonce()->getCha_resume())){              $datas['cha_resume'] = $form->getAnn_objet_annonce()->getCha_resume();}
                if(!is_null($form->getAnn_objet_annonce()->getCha_description())           && !empty($form->getAnn_objet_annonce()->getCha_description())){         $datas['cha_description'] = $form->getAnn_objet_annonce()->getCha_description();}
            }
            if($form->getAnn_objet_annonce() instanceof \forms\ImmobiliersFormStudio){
                $clause = $this->db->whereClause(array('stu_ident','=',(int)$form->getAnn_objet_annonce()->getStu_ident()));
                if(!is_null($form->getAnn_objet_annonce()->getStu_expiration())          && !empty($form->getAnn_objet_annonce()->getStu_expiration())){          $datas['stu_expiration'] = $form->getAnn_objet_annonce()->getStu_expiration();}
                if(!is_null($form->getAnn_objet_annonce()->getStu_resume())                && !empty($form->getAnn_objet_annonce()->getStu_resume())){              $datas['stu_resume'] = $form->getAnn_objet_annonce()->getStu_resume();}
                if(!is_null($form->getAnn_objet_annonce()->getStu_description())           && !empty($form->getAnn_objet_annonce()->getStu_description())){         $datas['stu_description'] = $form->getAnn_objet_annonce()->getStu_description();}
            }
            if($form->getAnn_objet_annonce() instanceof \forms\ImmobiliersFormBureau){
                $clause = $this->db->whereClause(array('bur_ident','=',(int)$form->getAnn_objet_annonce()->getBur_ident()));
                if(!is_null($form->getAnn_objet_annonce()->getBur_expiration())          && !empty($form->getAnn_objet_annonce()->getBur_expiration())){          $datas['bur_expiration'] = $form->getAnn_objet_annonce()->getBur_expiration();}
                if(!is_null($form->getAnn_objet_annonce()->getBur_resume())                && !empty($form->getAnn_objet_annonce()->getBur_resume())){              $datas['bur_resume'] = $form->getAnn_objet_annonce()->getBur_resume();}
                if(!is_null($form->getAnn_objet_annonce()->getBur_description())           && !empty($form->getAnn_objet_annonce()->getBur_description())){         $datas['bur_description'] = $form->getAnn_objet_annonce()->getBur_description();}
            }
            if($form->getAnn_objet_annonce() instanceof \forms\ImmobiliersFormTerrains){
                $clause = $this->db->whereClause(array('ter_ident','=',(int)$form->getAnn_objet_annonce()->getTer_ident()));
                if(!is_null($form->getAnn_objet_annonce()->getTer_expiration())          && !empty($form->getAnn_objet_annonce()->getTer_expiration())){          $datas['ter_expiration'] = $form->getAnn_objet_annonce()->getTer_expiration();}
                if(!is_null($form->getAnn_objet_annonce()->getTer_resume())                && !empty($form->getAnn_objet_annonce()->getTer_resume())){              $datas['ter_resume'] = $form->getAnn_objet_annonce()->getTer_resume();}
                if(!is_null($form->getAnn_objet_annonce()->getTer_description())           && !empty($form->getAnn_objet_annonce()->getTer_description())){         $datas['ter_description'] = $form->getAnn_objet_annonce()->getTer_description();}
            }
            if($form->getAnn_objet_annonce() instanceof \forms\ImmobiliersFormClients){
                $clause = $this->db->whereClause(array('cli_ident','=',(int)$form->getAnn_objet_annonce()->getCli_ident()));
                if(!is_null($form->getAnn_objet_annonce()->getCli_expiration())          && !empty($form->getAnn_objet_annonce()->getCli_expiration())){          $datas['cli_expiration'] = $form->getAnn_objet_annonce()->getCli_expiration();}
                if(!is_null($form->getAnn_objet_annonce()->getCli_resume())                && !empty($form->getAnn_objet_annonce()->getCli_resume())){              $datas['cli_resume'] = $form->getAnn_objet_annonce()->getCli_resume();}
                if(!is_null($form->getAnn_objet_annonce()->getCli_description())           && !empty($form->getAnn_objet_annonce()->getCli_description())){         $datas['cli_description'] = $form->getAnn_objet_annonce()->getCli_description();}
            }
            $rs2 = $this->db->update($form->getAnn_objet_annonce()->getTable())->set($datas)->where($clause)->execute(1);
        }
        return ($rs2>0 ? $rs2 : $rs1);
    }
    //
    function get_stat_password(\forms\MemberPasswordForm $form){
        $clause = $this->db->whereClause(array('dateactive','=',$form->getDateactive()));
        if($form->getToken()!=''){
            $clause->_and(array('tocken','=',$form->getToken()));
        }
        if((int)$form->getIdent()>0){
            $clause->_and(array('ident','=',(int)$form->getIdent()));
        }
        if((int)$form->getMember()>0){
            $clause->_and(array('member','=',(int)$form->getMember()));
        }
        return $this->db->select()->from($form->getTable())->where($clause)->results();
    }
    function update_stat_password (\forms\MemberPasswordForm $form) {
        $datas = array();
        $clause = $this->db->whereClause(array('ident','=',(int)$form->getIdent()));
        if(!is_null($form->getDateforget())         && !empty($form->getDateforget())){        $datas['dateforget'] = $form->getDateforget();}
        if(!is_null($form->getToken())              && !empty($form->getToken())){              $datas['tocken'] = $form->getToken();}
        if(!is_null($form->getDateactive())         && !empty($form->getDateactive())){        $datas['dateactive'] = $form->getDateactive();}
        return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
    }
    //Athent
    function save_dysfonctionnement(\forms\MemberDysfonctionnementForm $form){
        $data = array((int)$form->getDys_ident(),$form->getDys_date(), $form->getDys_expediteur(),$form->getDys_message(),$form->getDys_ouvert());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Bibliotheque
    function save_bibliotheque(\forms\BibliothequeMembre $form){
        $data = array((int)$form->getBib_ident(),$form->getBib_type_objet(), (int)$form->getBib_ident_objet(),(int)$form->getBib_membre(),$form->getBib_nom_objet(),$form->getBib_creation(),(int)$form->getBib_main(),(int)$form->getBib_vignette(),(int)$form->getBib_document());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Authen
    function get_stat_connexion (\http\Session $stat){
        $clause = $this->db->whereClause(array('member','=',$stat->get('ident')))->_and(array('idsession','=',$stat->get('id')))->_and(array('datecon','=',$stat->get('initDate')->format('Y-m-d H:i:s')));
        return $this->db->select()->from('stat_connexion')->where($clause)->results()->first()->getObject();
    }
    //Authent
    function update_stat_connexion (\http\Session $stat) {
        $clause = $this->db->whereClause(array('member','=',$stat->get('ident')))->_and(array('idsession','=',$stat->get('id')))->_and(array('datecon','=',$stat->get('initDate')->format('Y-m-d H:i:s')));
        return $this->db->update('stat_connexion')->set(array('datedecon'=>$stat->get('aliveDate')->format('Y-m-d H:i:s')))->where($clause)->execute();
    }
    //Permet d'enregistrer les inscription aux alertes
    function record_alerte_member (\forms\ImmobiliersAlerteForm $form){
        $data = array(
            $form->getIdent()
            ,$form->getEmail()
            ,$form->getPseudo()
            ,$form->getDatecreation()
            ,(int)$form->getOperation()
            ,(int)$form->getImmobilier()
            ,(int)$form->getRegion()
            ,(int)$form->getVille()
            ,(int)$form->getQuartier()
            ,(int)$form->getSupprimer()
            ,$form->getDatesuppression());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //Permet d'enregistrer une déclaration de biens immobilier
    function get_declaration_immobiliers (\forms\ImmobiliersFormFicheDeclaration $form){
        $clause = $this->db->whereClause(array('dec_ident','=',$form->getDec_ident()));
        
        $request = $this->db->select(array($form->getTable().'.* '))
                    ->join(array($form->getTable(),'immobiliers_natureannonce'),array('dec_operation_type','nat_ident'),array('nat_libelle'))
                    ->join(array($form->getTable(),'immobiliers_typeannonces'),array('dec_immobilier_type','typ_ident'),array('typ_libelle'))
                    ->join(array($form->getTable(),'regions'),array('dec_operation_lieu','reg_ident'),array('reg_libelle'));
        
        return $request->from($form->getTable())->where($clause)->results()->first()->getArray();
    }
    //Permet d'enregistrer une déclaration de biens immobilier
    function record_declaration_immobiliers (\forms\ImmobiliersFormFicheDeclaration $form){
        $data = array(
            $form->getDec_ident()
            ,date('Y-m-d')
            ,$form->getDec_bailleur_prenom()
            ,$form->getDec_bailleur_nom()
            ,$form->getDec_bailleur_date_naissance()
            ,$form->getDec_bailleur_lieu_naissance()
            ,$form->getDec_bailleur_numero_identite()
            ,$form->getDec_bailleur_adresse()
            ,$form->getDec_bailleur_adresse_email()
            ,$form->getDec_bailleur_telephone()
            ,$form->getDec_bailleur_contact1_prenom()
            ,$form->getDec_bailleur_contact1_telephone()
            ,$form->getDec_bailleur_contact1_parente()
            ,$form->getDec_bailleur_contact1_adresse()
            ,$form->getDec_bailleur_contact2_prenom()
            ,$form->getDec_bailleur_contact2_telephone()
            ,$form->getDec_bailleur_contact2_parente()
            ,$form->getDec_bailleur_contact2_adresse()
            ,$form->getDec_operation_type()
            ,$form->getDec_immobilier_type()
            ,$form->getDec_immobilier_dimension()
            ,$form->getDec_immobilier_etat()
            ,$form->getDec_immobilier_autre_pieces()
            ,(int)$form->getDec_immobilier_nbr_chambre()
            ,(int)$form->getDec_immobilier_nbr_salons()
            ,(int)$form->getDec_immobilier_nbr_toilettes()
            ,(int)$form->getDec_immobilier_nbr_cuisines()
            ,(int)$form->getDec_immobilier_nbr_balcons()
            ,(int)$form->getDec_immobilier_nbr_cours()
            ,(int)$form->getDec_immobilier_nbr_piscines()
            ,(int)$form->getDec_immobilier_nbr_jardins()
            ,(int)$form->getDec_immobilier_nbr_terrasses()
            ,(int)$form->getDec_immobilier_nbr_garages()
            ,(int)$form->getDec_immobilier_nbr_parkins()
            ,(int)$form->getDec_immobilier_nbr_caves()
            ,$form->getDec_immobilier_lieu()
            ,(int)$form->getDec_immobilier_chauffage()
            ,(int)$form->getDec_immobilier_eau()
            ,(int)$form->getDec_immobilier_electricite()
            ,(int)$form->getDec_immobilier_antenne()
            ,(int)$form->getDec_immobilier_interphone()
            ,(int)$form->getDec_immobilier_ascenseur()
            ,(int)$form->getDec_immobilier_garage()
            ,(int)$form->getDec_immobilier_parking()
            ,(int)$form->getDec_immobilier_gardien()
            ,$form->getDec_immobilier_habitation()
            ,$form->getDec_immobilier_condition()
            ,$form->getDec_immobilier_cout()
            ,$form->getDec_immobilier_cout_lettre()
            ,$form->getDec_immobilier_nom_representant()
            ,$form->getDec_immobilier_nom_bailleur()
            ,$form->getDec_operation_lieu()
            ,$form->getDec_bailleur_date_op()
            ,(int)$form->getDec_bailleur_approbation());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    function get_alerte_member(\forms\ImmobiliersAlerteForm $form){
        $result=array();
        if(!is_null($form->getEmail()) && !empty($form->getEmail())){
            $clause = $this->db->whereClause(array('ale_email','=',$form->getEmail()))->_and(array('ale_supprime','=',0));
            $result = $this->db->select()->from($form->getTable())->where($clause)->results()->all()->getArray();
        }
        return $result;
    }
    //Recupere les valeurs d'un terrein
    function get_annonce_valeurs_terrain ($idTerrain=0){
        $clause = $this->db->whereClause(array('ter_ident','=',(int)$idTerrain));
        $request = $this->db->select(array('ter_ident'))
        ->join(array('immobiliers_terrains','immobiliers_terrains_nature'),array('ter_nature','itn_ident'),array('itn_libelle'))
        ->join(array('immobiliers_terrains','immobiliers_terrains_proprietes'),array('ter_type_propriete','itp_ident'),array('itp_libelle'))
        ->join(array('immobiliers_terrains','immobiliers_terrains_valeurs'),array('ter_valeurs','itv_ident'),array('itv_libelle'));
        $result = $request->from('immobiliers_terrains')->where($clause)->results()->first()->getArray();
        return $result;
    }
    //recupération d'une annonce
    function get_annonce_by_id ($recordId=0){
        $clause = $this->db->whereClause(array('ann_ident','=',(int)$recordId));
        $rs1 = $this->db->select(array('ann_ident','ann_type'))
                ->join(array('immobiliers_annonces','immobiliers_typeannonces'),array('ann_type','typ_ident'),array('typ_libelle','typ_table'))
                ->from('immobiliers_annonces')->where($clause)->results();
        $result = $rs1->count()>0 ? $rs1->first()->getArray() : array();
        if(sizeof($result)>0){
            $annonceclient = false;
            $annCli = $this->db->select()->from('immobiliers_clients')->where($this->db->whereClause(array('cli_annonce','=',(int)$recordId)))->results();
            $request = $this->db->select(array('ann_ident','ann_libelle','ann_image','ann_member','ann_nature','ann_type','ann_region','ann_ville','ann_quartier','ann_montant_min','ann_montant_max','ann_publication','ann_numero1','ann_numero2','ann_actif'))
                ->join(array('immobiliers_annonces','membres'),array('ann_member','mem_ident'),array('mem_prenom','mem_nom','mem_email'))
                ->join(array('immobiliers_annonces','immobiliers_natureannonce'),array('ann_nature','nat_ident'),array('nat_libelle'))
                ->join(array('immobiliers_annonces','immobiliers_typeannonces'),array('ann_type','typ_ident'),array('typ_libelle','typ_table','typ_image','typ_ident'))
                ->join(array('immobiliers_annonces','regions'),array('ann_region','reg_ident'),array('reg_libelle'))
                ->join(array('immobiliers_annonces','villes'),array('ann_ville','vil_ident'),array('vil_libelle'))
                ->join(array('immobiliers_annonces','quartiers'),array('ann_quartier','qua_ident'),array('qua_libelle'));
            //Annonce client
            if($annCli->count()>0){
                $annonceclient = true;
                $request->join(array('immobiliers_annonces','immobiliers_clients'),array('ann_ident','cli_annonce'),array('*'));
            }
            else {
                if($result['ann_type']==1){
                    $request->join(array('immobiliers_annonces',$result['typ_table']),array('ann_ident','vill_annonce'),array('*'));
                }
                if($result['ann_type']==2){
                    $request->join(array('immobiliers_annonces',$result['typ_table']),array('ann_ident','app_annonce'),array('*'));
                }
                if($result['ann_type']==3){
                    $request->join(array('immobiliers_annonces',$result['typ_table']),array('ann_ident','cha_annonce'),array('*'));
                }
                if($result['ann_type']==4){
                    $request->join(array('immobiliers_annonces',$result['typ_table']),array('ann_ident','stu_annonce'),array('*'));
                }
                if($result['ann_type']==5){
                    $request->join(array('immobiliers_annonces',$result['typ_table']),array('ann_ident','ter_annonce'),array('*'));
                }
                if($result['ann_type']==7){
                    $request->join(array('immobiliers_annonces',$result['typ_table']),array('ann_ident','bur_annonce'),array('*'));
                }
            }
            $rs2 = $request->from('immobiliers_annonces')->where($clause)->results();
            $result = $rs2->count()>0 ? $rs2->first()->getArray() : array();
            //Charger les vignettes de l'annonce s'il en existe,t
            if(sizeof($result)>0){
                $clause = $this->db->whereClause(array('bib_type_objet','=',$result['typ_libelle']));
                $request2 = $this->db->select(array('bib_ident','bib_nom_objet','bib_main','bib_vignette','bib_document'));
                if($annonceclient){
                    $clause->_and(array('bib_ident_objet','=',(int)$result['cli_annonce']));
                    $request2->join(array('bibliotheque','immobiliers_clients'),array('bib_ident_objet','cli_annonce'),array('cli_annonce'));
                }
                else {
                    if($result['ann_type']==1){
                        $clause->_and(array('bib_ident_objet','=',(int)$result['vill_annonce']));
                        $request2->join(array('bibliotheque',$result['typ_table']),array('bib_ident_objet','vill_annonce'),array('vill_annonce','vill_nature'));
                    }
                    if($result['ann_type']==2){
                        $clause->_and(array('bib_ident_objet','=',(int)$result['app_annonce']));
                        $request2->join(array('bibliotheque',$result['typ_table']),array('bib_ident_objet','app_annonce'),array('app_annonce'));
                    }
                    if($result['ann_type']==3){
                        $clause->_and(array('bib_ident_objet','=',(int)$result['cha_annonce']));
                        $request2->join(array('bibliotheque',$result['typ_table']),array('bib_ident_objet','cha_annonce'),array('cha_annonce'));
                    }
                    if($result['ann_type']==4){
                        $clause->_and(array('bib_ident_objet','=',(int)$result['stu_annonce']));
                        $request2->join(array('bibliotheque',$result['typ_table']),array('bib_ident_objet','stu_annonce'),array('stu_annonce'));
                    }
                    if($result['ann_type']==5){
                        $clause->_and(array('bib_ident_objet','=',(int)$result['ter_annonce']));
                        $request2->join(array('bibliotheque',$result['typ_table']),array('bib_ident_objet','ter_annonce'),array('ter_annonce'));
                    }
                    if($result['ann_type']==7){
                        $clause->_and(array('bib_ident_objet','=',(int)$result['bur_annonce']));
                        $request2->join(array('bibliotheque',$result['typ_table']),array('bib_ident_objet','bur_annonce'),array('bur_annonce'));
                    }
                }
                $imgs = $request2->from('bibliotheque')->where($clause)->results();
                $request = ($imgs->count()>0 ? $imgs->all()->getArray() : array());
                if(isset($result['ann_image']) && sizeof($request)==0){
                    $request[sizeof($request)] = array('bib_ident'=>sizeof($request)+1,'bib_nom_objet'=>$result['ann_image'],'bib_main'=>1,'bib_vignette'=>0,'bib_document'=>0,'bib_ident_objet'=>$result['ann_ident']);
                }
                elseif(isset($result['typ_image']) && sizeof($request)==0){
                    $request[sizeof($request)] = array('bib_ident'=>sizeof($request)+1,'bib_nom_objet'=>$result['typ_image'],'bib_main'=>1,'bib_vignette'=>0,'bib_document'=>0,'bib_ident_objet'=>$result['ann_ident']);
                }
                $result['ann_vignettes'] = $request;
            }
        }
        return ($result);
    }
    //recupération  des annonces de la liste des favoris
    function get_annonces_favorites_by_ids ($recordIds=array()){
        $result = array();
        if(sizeof($recordIds)>0) {
            $clause = $this->db->whereClause(array('ann_ident','IN', $recordIds));
            $request = $this->db->select(array('ann_ident','ann_libelle','ann_image','ann_member','ann_nature','ann_type','ann_region','ann_ville','ann_quartier','ann_montant_min','ann_montant_max','ann_publication','ann_numero1','ann_numero2'))
                    ->join(array('immobiliers_annonces','membres'),array('ann_member','mem_ident'),array('mem_prenom','mem_nom','mem_email'))
                    ->join(array('immobiliers_annonces','immobiliers_natureannonce'),array('ann_nature','nat_ident'),array('nat_libelle'))
                    ->join(array('immobiliers_annonces','immobiliers_typeannonces'),array('ann_type','typ_ident'),array('typ_libelle','typ_table','typ_image'))
                    ->join(array('immobiliers_annonces','regions'),array('ann_region','reg_ident'),array('reg_libelle'))
                    ->join(array('immobiliers_annonces','villes'),array('ann_ville','vil_ident'),array('vil_libelle'))
                    ->join(array('immobiliers_annonces','quartiers'),array('ann_quartier','qua_ident'),array('qua_libelle'));
            $result = $request->from('immobiliers_annonces')->where($clause)->results()->all()->getArray();
        }
        return ($result);
    }
    //Recuperes les 6 dernieres annonces publiéees
    function get_x_lats_annonces (\forms\ImmobiliersSearchForm $searchFrm, $nbr=1){
        $request = $this->db->select(array($searchFrm->getTable().'.* '))
                ->join(array('immobiliers_annonces','membres'),array('ann_member','mem_ident'),array('mem_prenom','mem_nom','mem_email'))
                ->join(array('immobiliers_annonces','immobiliers_natureannonce'),array('ann_nature','nat_ident'),array('nat_libelle'))
                ->join(array('immobiliers_annonces','immobiliers_typeannonces'),array('ann_type','typ_ident'),array('typ_libelle','typ_image'))
                ->join(array('immobiliers_annonces','regions'),array('ann_region','reg_ident'),array('reg_libelle'))
                ->join(array('immobiliers_annonces','villes'),array('ann_ville','vil_ident'),array('vil_libelle'))
                ->join(array('immobiliers_annonces','quartiers'),array('ann_quartier','qua_ident'),array('qua_libelle'));
        
        $clause = $request->whereClause(array('ann_actif','=',1));
        if(!empty($searchFrm->getOperation())){
            $clause->_and(array('ann_nature','=',(int)$searchFrm->getOperation()));
        }
        if(!empty($searchFrm->getImmobilier())){
            $clause->_and(array('ann_type','=',(int)$searchFrm->getImmobilier()));            
        }
        if(!empty($searchFrm->getRegion())){
            $clause->_and(array('ann_region','=',(int)$searchFrm->getRegion()));
        }
        if(!empty($searchFrm->getVille())){
            $clause->_and(array('ann_ville','=',(int)$searchFrm->getVille()));
        }
        if(!empty($searchFrm->getQuartier())){
            $clause->_and(array('ann_quartier','=',(int)$searchFrm->getQuartier()));
        }
        return $request->from($searchFrm->getTable())->where($clause)->orderBy('ann_ident','DESC')->limits($nbr)->results()->all()->getArray();
    }
    //recupération d'une liste annonce
    function get_annonce_by_ids ($recordIds=array()){
        $result = array();
        
        if(sizeof($recordIds)>0) {
            $clause = $this->db->whereClause(array('ann_ident','IN', $recordIds));
            $result = $this->db->select(array('ann_ident','ann_type'))
                    ->join(array('immobiliers_annonces','immobiliers_typeannonces'),array('ann_type','typ_ident'),array('typ_libelle','typ_table'))
                    ->from('immobiliers_annonces')->where($clause)->results()->all()->getArray();
            if(sizeof($result)>0){
                $request = $this->db->select(array('ann_ident','ann_libelle','ann_image','ann_member','ann_nature','ann_type','ann_region','ann_ville','ann_quartier','ann_montant_min','ann_montant_max','ann_publication','ann_numero1','ann_numero2'))
                    ->join(array('immobiliers_annonces','membres'),array('ann_member','mem_ident'),array('mem_prenom','mem_nom','mem_email'))
                    ->join(array('immobiliers_annonces','immobiliers_natureannonce'),array('ann_nature','nat_ident'),array('nat_libelle'))
                    ->join(array('immobiliers_annonces','immobiliers_typeannonces'),array('ann_type','typ_ident'),array('typ_libelle','typ_table','typ_image'))
                    ->join(array('immobiliers_annonces','regions'),array('ann_region','reg_ident'),array('reg_libelle'))
                    ->join(array('immobiliers_annonces','villes'),array('ann_ville','vil_ident'),array('vil_libelle'))
                    ->join(array('immobiliers_annonces','quartiers'),array('ann_quartier','qua_ident'),array('qua_libelle'));

                if($result[0]['ann_type']==2){
                    $request->join(array('immobiliers_annonces',$result[0]['typ_table']),array('ann_ident','app_annonce'),array());
                }
                if($result[0]['ann_type']==3){
                    $request->join(array('immobiliers_annonces',$result[0]['typ_table']),array('ann_ident','cha_annonce'),array());
                }
                if($result[0]['ann_type']==4){
                    $request->join(array('immobiliers_annonces',$result[0]['typ_table']),array('ann_ident','stu_annonce'),array('*'));
                }
                $result = $request->from('immobiliers_annonces')->where($clause)->results()->all()->getArray();
            }
        }
        return ($result);
    }
    //Liste des ident annonce lient
    function get_liste_ids_annonces_clients (){
        $Rs = $this->db->select(array('cli_annonce'))->from('immobiliers_clients')->results();
        $listIds = array();
        if($Rs->count()>0){
            foreach ($Rs->all()->getArray() as $k=>$v){
                array_push($listIds, (int)$v['cli_annonce']);
            }
        }
        return ($listIds);
    }
    //Resultats de la recherche
    function get_liste_resultas_annonces (\forms\ImmobiliersSearchForm $searchFrm, $filtre = null){

        $request = $this->db->select(array('ann_ident','ann_libelle','ann_creation','ann_image','ann_member','ann_nature','ann_type','ann_region','ann_ville','ann_quartier','ann_montant_min','ann_montant_max','ann_numero1','ann_numero2'))
                ->join(array('immobiliers_annonces','membres'),array('ann_member','mem_ident'),array('mem_prenom','mem_nom','mem_email'))
                ->join(array('immobiliers_annonces','immobiliers_natureannonce'),array('ann_nature','nat_ident'),array('nat_libelle'))
                ->join(array('immobiliers_annonces','immobiliers_typeannonces'),array('ann_type','typ_ident'),array('typ_libelle','typ_image'))
                ->join(array('immobiliers_annonces','regions'),array('ann_region','reg_ident'),array('reg_libelle'))
                ->join(array('immobiliers_annonces','villes'),array('ann_ville','vil_ident'),array('vil_libelle'))
                ->join(array('immobiliers_annonces','quartiers'),array('ann_quartier','qua_ident'),array('qua_libelle'));
        
        $clause = $request->whereClause(array('ann_actif','=',1));
       
        if(!empty($searchFrm->getOperation())){
            $clause->_and(array('ann_nature','=',(int)$searchFrm->getOperation()));
        }
        if(!empty($searchFrm->getImmobilier())){
            $clause->_and(array('ann_type','=',(int)$searchFrm->getImmobilier()));
            if($filtre instanceof \forms\ImmobiliersFiltreAppartements){
                $request->join(array('immobiliers_annonces',$filtre->getTable()),array('ann_ident','app_annonce'),array());
                if((int)$filtre->getMeuble()>0){$clause->_and(array('app_meuble','=',(int)$filtre->getMeuble()));}
                if((int)$filtre->getDisponibilite()>=0){$clause->_and(array('app_disponibilite','=',(int)$filtre->getDisponibilite()));}
                if(!is_null($filtre->getExpiration()) && !empty($filtre->getExpiration())){$clause->_and(array('app_expiration','<=',$filtre->getExpiration()));}
                if((int)$filtre->getCuisineEquipee()>0){$clause->_and(array('app_cuisine_equipee','=',(int)$filtre->getCuisineEquipee()));}
                if((int)$filtre->getEspaceFamilial()>0){$clause->_and(array('app_espace_familial','=',(int)$filtre->getEspaceFamilial()));}
                if((int)$filtre->getNombreChambres()>0){$clause->_and(array('app_nombre_chambres','=',(int)$filtre->getNombreChambres()));}
                if((int)$filtre->getNombreCuisines()>0){$clause->_and(array('app_nombre_cuisines','=',(int)$filtre->getNombreCuisines()));}
                if((int)$filtre->getNombreSalons()>0){$clause->_and(array('app_nombre_salons','=',(int)$filtre->getNombreSalons()));}
                if((int)$filtre->getNombreToilettesInternes()>0){$clause->_and(array('app_nombre_toilettes_internes','=',(int)$filtre->getNombreToilettesInternes()));}
                if((int)$filtre->getNombreToilettesPubliques()>0){$clause->_and(array('app_nombre_toilettes_publiques','=',(int)$filtre->getNombreToilettesPubliques()));}
                if((int)$filtre->getNombrePersonnes()>0){$clause->_and(array('app_nombre_personnes','=',(int)$filtre->getNombrePersonnes()));}
                if((int)$filtre->getNiveauEtage()>0){$clause->_and(array('app_niveau_etage','=',(int)$filtre->getNiveauEtage()));}
            }
            if($filtre instanceof \forms\ImmobiliersFiltreChambres){
                $request->join(array('immobiliers_annonces',$filtre->getTable()),array('ann_ident','cha_annonce'),array());
                if((int)$filtre->getMeuble()>0){$clause->_and(array('cha_meuble','=',(int)$filtre->getMeuble()));}
                if((int)$filtre->getDisponibilite()>=0){$clause->_and(array('cha_disponibilite','=',(int)$filtre->getDisponibilite()));}
                if(!is_null($filtre->getExpiration()) && !empty($filtre->getExpiration())){$clause->_and(array('cha_expiration','<=',$filtre->getExpiration()));}
                if((int)$filtre->getLongueur()>0){$clause->_and(array('cha_longueur','=',(int)$filtre->getLongueur()));}
                if((int)$filtre->getLargeur()>0){$clause->_and(array('cha_largeur','=',(int)$filtre->getLargeur()));}
                if((int)$filtre->getBalcon()>0){$clause->_and(array('cha_balcon','=',(int)$filtre->getBalcon()));}
                if((int)$filtre->getToiletteInterne()>0){$clause->_and(array('cha_toilette_interne','=',(int)$filtre->getToiletteInterne()));}
                if((int)$filtre->getDoucheInterne()>0){$clause->_and(array('cha_douche_interne','=',(int)$filtre->getDoucheInterne()));}
                if((int)$filtre->getNombrePersonnes()>0){$clause->_and(array('cha_nombre_personnes','=',(int)$filtre->getNombrePersonnes()));}
                if((int)$filtre->getNiveauEtage()>0){$clause->_and(array('cha_niveau_etage','=',(int)$filtre->getNiveauEtage()));}
            }
            if($filtre instanceof \forms\ImmobiliersFiltreStudios){
                $request->join(array('immobiliers_annonces',$filtre->getTable()),array('ann_ident','stu_annonce'),array());
                if((int)$filtre->getMeuble()>0){$clause->_and(array('stu_meuble','=',(int)$filtre->getMeuble()));}
                if((int)$filtre->getDisponibilite()>=0){$clause->_and(array('stu_disponibilite','=',(int)$filtre->getDisponibilite()));}
                if(!is_null($filtre->getExpiration()) && !empty($filtre->getExpiration())){$clause->_and(array('stu_expiration','<=',$filtre->getExpiration()));}
                if((int)$filtre->getNombrePersonnes()>0){$clause->_and(array('stu_nombre_personnes','=',(int)$filtre->getNombrePersonnes()));}
                if((int)$filtre->getNiveauEtage()>0){$clause->_and(array('stu_niveau_etage','=',(int)$filtre->getNiveauEtage()));}
                if((int)$filtre->getBalcon()>0){$clause->_and(array('stu_balcon','=',(int)$filtre->getBalcon()));}
                if((int)$filtre->getNombreChambres()>0){$clause->_and(array('stu_nombre_chambres','=',(int)$filtre->getNombreChambres()));}
                if((int)$filtre->getNombreCuisines()>0){$clause->_and(array('stu_nombre_cuisines','=',(int)$filtre->getNombreCuisines()));}
                if((int)$filtre->getCuisineEquipee()>0){$clause->_and(array('stu_cuisine_equipee','=',(int)$filtre->getCuisineEquipee()));}
                if((int)$filtre->getNombreSalons()>0){$clause->_and(array('stu_nombre_salons','=',(int)$filtre->getNombreSalons()));}
                if((int)$filtre->getNombreDouches()>0){$clause->_and(array('stu_nombre_douches','=',(int)$filtre->getNombreDouches()));}
                if((int)$filtre->getNombreToilettes()>0){$clause->_and(array('stu_nombre_toilettes','=',(int)$filtre->getNombreToilettes()));}
            }
            if($filtre instanceof \forms\ImmobiliersFiltreVillas){
                $request->join(array('immobiliers_annonces',$filtre->getTable()),array('ann_ident','vill_annonce'),array());
                if((int)$filtre->getDisponibilite()>=0){$clause->_and(array('vill_disponibilite','=',(int)$filtre->getDisponibilite()));}
                if(!is_null($filtre->getExpiration()) && !empty($filtre->getExpiration())){$clause->_and(array('vill_expiration','<=',$filtre->getExpiration()));}
                if($filtre->getTypevillas()>0){$clause->_and(array('vill_type','=',$filtre->getTypevillas()));}
                if((int)$filtre->getNombreChambres()>0){$clause->_and(array('vill_nombre_chambres','=',(int)$filtre->getNombreChambres()));}
                if((int)$filtre->getNombreSalles()>0){$clause->_and(array('vill_nombre_salles','=',(int)$filtre->getNombreSalles()));}
                if((int)$filtre->getNombreToilettes()>0){$clause->_and(array('vill_nombre_toilettes','=',(int)$filtre->getNombreToilettes()));}
                if((int)$filtre->getNombreCuisines()>0){$clause->_and(array('vill_nombre_cuisines','=',(int)$filtre->getNombreCuisines()));}
                if((int)$filtre->getDimensions()>0){$clause->_and(array('vill_dimensions_terrain','=',(int)$filtre->getDimensions()));}
                if((int)$filtre->getEspaceVert()>0){$clause->_and(array('vill_espaces_vert','=',(int)$filtre->getEspaceVert()));}
                if((int)$filtre->getNombreGarages()>0){$clause->_and(array('vill_nombre_garages','=',(int)$filtre->getNombreGarages()));}
                if((int)$filtre->getNombreMagasins()>0){$clause->_and(array('vill_nombre_magazins','=',(int)$filtre->getNombreMagasins()));}
            }
            if($filtre instanceof \forms\ImmobiliersFiltreTerrains){
                $request->join(array('immobiliers_annonces',$filtre->getTable()),array('ann_ident','ter_annonce'),array());
                if(!is_null($filtre->getExpiration()) && !empty($filtre->getExpiration())){$clause->_and(array('stu_expiration','<=',$filtre->getExpiration()));}
                if($filtre->getNature()>0){$clause->_and(array('ter_nature','=',$filtre->getNature()));}
                if((int)$filtre->getSuperficie()>0){$clause->_and(array('ter_superficie','=',(int)$filtre->getSuperficie()));}
                if((int)$filtre->getLottis()>0){$clause->_and(array('ter_lottis','=',(int)$filtre->getLottis()));}
                if($filtre->getTypePropriete()>0){$clause->_and(array('ter_type_propriete','=',$filtre->getTypePropriete()));}
                if((int)$filtre->getValeurs()>0){$clause->_and(array('ter_valeurs','!=','""'));}
                if((int)$filtre->getRouteProche()>0){$clause->_and(array('ter_route_proche','=','""'));}
                if((int)$filtre->getInstitutionProche()>0){$clause->_and(array('ter_institution_proche','=','""'));}
            }
            if($filtre instanceof \forms\ImmobiliersFiltreBureaux){
                $request->join(array('immobiliers_annonces',$filtre->getTable()),array('ann_ident','bur_annonce'),array());
                if((int)$filtre->getDisponibilite()>=0){$clause->_and(array('bur_disponibilite','=',(int)$filtre->getDisponibilite()));}
                if(!is_null($filtre->getExpiration()) && !empty($filtre->getExpiration())){$clause->_and(array('bur_expiration','<=',$filtre->getExpiration()));}
                //if((int)$filtre->getNombrePieces()>0){$clause->_and(array('bur_nombre_pieces','=',(int)$filtre->getNombrePieces()));}
                if((int)$filtre->getNiveauEtage()>0){$clause->_and(array('bur_niveau_etage','=',(int)$filtre->getNiveauEtage()));}
                if((int)$filtre->getNombreToilettes()>0){$clause->_and(array('bur_nombre_toilettes','=',(int)$filtre->getNombreToilettes()));}
                if((int)$filtre->getNombreCuisines()>0){$clause->_and(array('bur_nombre_cuisines','=',(int)$filtre->getNombreCuisines()));}
                if((int)$filtre->getCustomisable()>0){$clause->_and(array('bur_customisable','=',(int)$filtre->getCustomisable()));}
                if((int)$filtre->getSuperficie()>0){$clause->_and(array('bur_superficie','=',(int)$filtre->getSuperficie()));}
                if((int)$filtre->getSallesReunion()>0){$clause->_and(array('bur_salles_reunion','=',(int)$filtre->getSallesReunion()));}
                if((int)$filtre->getSallesConference()>0){$clause->_and(array('bur_salles_conference','=',(int)$filtre->getSallesConference()));}
            }
        }
        if(!empty($searchFrm->getRegion())){
            $clause->_and(array('ann_region','=',(int)$searchFrm->getRegion()));
        }
        if(!empty($searchFrm->getVille())){
            $clause->_and(array('ann_ville','=',(int)$searchFrm->getVille()));
        }
        if(!empty($searchFrm->getQuartier())){
            $clause->_and(array('ann_quartier','=',(int)$searchFrm->getQuartier()));
        }
        
        return $request->from('immobiliers_annonces')->where($clause)->orderBy('ann_creation','DESC')->results()->all()->getArray();
    }
    
    //get breadcrumb
    function get_breadcrumb_items (\forms\ImmobiliersSearchForm $searchFrm){
        $rs = array();
        if(!empty($searchFrm->getOperation())){
            $clause = $this->db->whereClause(array('nat_ident','=',$searchFrm->getOperation()));
            $request = $this->db->select(array('nat_ident as "ident"','nat_libelle as "libelle"'))->from('immobiliers_natureannonce')->where($clause);
        }
        if(!empty($searchFrm->getImmobilier())){
            $clause = $this->db->whereClause(array('typ_ident','=',$searchFrm->getImmobilier()));
            if(isset($request)) {
                $request->union(array('typ_ident as "ident"','typ_libelle as "libelle"'))->from('immobiliers_typeannonces')->where($clause);
            } else {
                $request = $this->db->select(array('typ_ident as "ident"','typ_libelle as "libelle"'))->from('immobiliers_typeannonces')->where($clause);
            }           
        }
        if(!empty($searchFrm->getRegion())){
            $clause = $this->db->whereClause(array('reg_ident','=',$searchFrm->getRegion()));
            if(isset($request)) {
                $request->union(array('reg_ident as "ident"','reg_libelle as "libelle"'))->from('regions')->where($clause);
            } else {
                $request = $this->db->select(array('reg_ident as "ident"','reg_libelle as "libelle"'))->from('regions')->where($clause);
            } 
        }
        if(!empty($searchFrm->getVille())){
            $clause = $this->db->whereClause(array('vil_ident','=',$searchFrm->getVille()));
            if(isset($request)) {
                $request->union(array('vil_ident as "ident"','vil_libelle as "libelle"'))->from('villes')->where($clause);
            } else {
                $request = $this->db->select(array('vil_ident as "ident"','vil_libelle as "libelle"'))->from('villes')->where($clause);
            } 
        }
        if(!empty($searchFrm->getQuartier())){
            $clause = $this->db->whereClause(array('qua_ident','=',$searchFrm->getQuartier()));
            if(isset($request)) {
                $request->union(array('qua_ident as "ident"','qua_libelle as "libelle"'))->from('quartiers')->where($clause);
            } else {
                $request = $this->db->select(array('qua_ident as "ident"','qua_libelle as "libelle"'))->from('quartiers')->where($clause);
            } 
        }
        if(isset($request)) {
            $rs = $request->results()->all()->getArray();
        }
        return $rs;
    }
    //SQL1 : Fin
}

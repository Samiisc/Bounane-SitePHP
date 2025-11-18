<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace databases;

/**
 * Description of Membres
 *
 * @author A621267
 */
class Admin extends \databases\Application{
    //put your code here
    function __construct() {
        parent::__construct();
    }
    
    function count ($form){
        $clause = null;
        if ($form instanceof \forms\EtudesFormOrientation) {
            $clause = $this->db->whereClause(array('eto_email', '=', $form->getEmail()));
        }
        if ($form instanceof \forms\EtudesFormVisa) {
            $clause = $this->db->whereClause(array('vov_email', '=', $form->getEmail()));
        }
        if ($form instanceof \forms\EtudesFormBillet) {
            $clause = $this->db->whereClause(array('vob_email', '=', $form->getEmail()));
        }
        if ($form instanceof \forms\EtudesFormBourse) {
            $clause = $this->db->whereClause(array('etb_email', '=', $form->getEmail()));
        }
        if ($form instanceof \forms\EtudesFormLogement) {
            $clause = $this->db->whereClause(array('etl_email', '=', $form->getEmail()));
        }
        if ($form instanceof \forms\EtudesFormPreinscription) {
            $clause = $this->db->whereClause(array('epc_email', '=', $form->getEmail()));
        }
        if(!is_null($clause)) {
            return $this->db->select()->from($form->getTable())->where($clause)->results()->count();
        } 
        else {
            return $this->db->select()->from($form->getTable())->results()->count();
        }
    }
    function list ($form){
        $clause = null;
        if ($form instanceof \forms\EtudesFormOrientation) {
            $clause = $this->db->whereClause(array('eto_email', '=', $form->getEmail()));
        }
        if ($form instanceof \forms\EtudesFormVisa) {
            $clause = $this->db->whereClause(array('vov_email', '=', $form->getEmail()));
        }
        if ($form instanceof \forms\EtudesFormBillet) {
            $clause = $this->db->whereClause(array('vob_email', '=', $form->getEmail()));
        }
        if ($form instanceof \forms\EtudesFormBourse) {
            $clause = $this->db->whereClause(array('etb_email', '=', $form->getEmail()));
        }
        if ($form instanceof \forms\EtudesFormLogement) {
            $clause = $this->db->whereClause(array('etl_email', '=', $form->getEmail()));
        }
        if ($form instanceof \forms\EtudesFormPreinscription) {
            $clause = $this->db->whereClause(array('epc_email', '=', $form->getEmail()));
        }
        if(!is_null($clause)) {
            return $this->db->select()->from($form->getTable())->where($clause)->results()->all()->getArray();
        } 
        else {
            return $this->db->select()->from($form->getTable())->results()->all()->getArray();
        }
    }
    function listTables (){
        return $this->db->listTables();
    } 
    function get_union($column, $tables){
        $rs = array();
        if(sizeof($column)>0 && sizeof($tables)>0) {
            $request = $this->db->select($column)->from($tables[0]);
            foreach ($tables as $k=>$v){
                if($k>0){
                    $request->union($column)->from($v);
                }
            }
            $rs = $request->results();
            return ($rs->count()>0 ? $rs->all()->getArray() : array());
        }
        return $rs;
    }
    //IMMOBILIERS
    function get_all_member (){
        $request = $this->db->select(array('mem_ident','mem_dateins','mem_nom','mem_prenom','mem_email','mem_actif'))->distinct(array('mem_ident'))
                ->from('membres')->results();
            return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function get_all_member_profils (){
        $request = $this->db->select()->from('membres_profil')->results();
            return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_utilisateurs_immobiliers (){
        $request = $this->db->select(array('mem_ident'))->distinct(array('mem_ident'))
                ->join(array('membres','immobiliers_annonces'),array('mem_ident','ann_member'),array())
                ->from('membres')->results();
            return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_utilisateurs_etudes (){
        $resultat = array();
        $request = $this->db->select(array('mem_ident'))->distinct(array('mem_ident'))
                ->join(array('membres','etudes_bourses'),array('mem_email','etb_email'),array())
                ->from('membres')->results();
        $rs1 = ($request->count()>0 ? $request->all()->getArray() : array());
        $request = $this->db->select(array('mem_ident'))->distinct(array('mem_ident'))
                ->join(array('membres','etudes_logements'),array('mem_email','etl_email'),array())
                ->from('membres')->results();
        $rs2 = ($request->count()>0 ? $request->all()->getArray() : array());
        $request = $this->db->select(array('mem_ident'))->distinct(array('mem_ident'))
                ->join(array('membres','etudes_orientations'),array('mem_email','eto_email'),array())
                ->from('membres')->results();
        $rs3 = ($request->count()>0 ? $request->all()->getArray() : array());
        $request = $this->db->select(array('mem_ident'))->distinct(array('mem_ident'))
                ->join(array('membres','etudes_preinscription_civilite'),array('mem_email','epc_email'),array())
                ->from('membres')->results();
        $rs4 = ($request->count()>0 ? $request->all()->getArray() : array());
        $request = $this->db->select(array('mem_ident'))->distinct(array('mem_ident'))
                ->join(array('membres','voyages_billets'),array('mem_email','vob_email'),array())
                ->from('membres')->results();
        $rs4 = ($request->count()>0 ? $request->all()->getArray() : array());
        $request = $this->db->select(array('mem_ident'))->distinct(array('mem_ident'))
                ->join(array('membres','voyages_visas'),array('mem_email','vov_email'),array())
                ->from('membres')->results();
        $rs5 = ($request->count()>0 ? $request->all()->getArray() : array());
        $resultat = array_merge($rs1,$rs2,$rs3,$rs4,$rs5);
        return ($resultat);
    }
    function list_nature_terrains (){
        $request = $this->db->select()->from('immobiliers_terrains_nature')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_type_propriete_terrains (){
        $request = $this->db->select()->from('immobiliers_terrains_proprietes')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_type_valorisation_terrains (){
        $request = $this->db->select()->from('immobiliers_terrains_valeurs')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_materiels_location (){
        $request = $this->db->select()->from('immobiliers_materiels')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_mails_envoyes (){
        $request = $this->db->select()->from('email_envoyes')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_immobiliers_alertes (){
        $request = $this->db->select()->from('immobiliers_alertes')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_contact_utilisateurs (){
        $request = $this->db->select()->from('contact_messages')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_contact_partenariat (\forms\PartenaireContactForm $form){
        $request = $this->db->select()
                ->join(array('contact_partenaires','domaines'),array('cpa_secteur','dom_ident'),array('dom_libelle'))
                ->from($form->getTable())->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_demandes_materiels_location (){
        $request = $this->db->select()
                ->join(array('immobiliers_materiels_locations','immobiliers_materiels'),array('loc_materiel','mat_ident'),array('mat_libelle'))
                ->from('immobiliers_materiels_locations')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_notifications_annonces (){
        $request = $this->db->select()->from('immobiliers_alertes')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_declaration_biens (){
        $request = $this->db->select(array('dec_ident','dec_creation','dec_bailleur_prenom','dec_bailleur_nom','dec_bailleur_adresse_email','dec_bailleur_telephone','dec_bailleur_contact1_telephone','dec_bailleur_approbation'))
                ->join(array('immobiliers_declarations','immobiliers_natureannonce'),array('dec_operation_type','nat_ident'),array('nat_libelle'))
                ->join(array('immobiliers_declarations','immobiliers_typeannonces'),array('dec_immobilier_type','typ_ident'),array('typ_libelle'))
                ->from('immobiliers_declarations')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function get_liste_annonces_bailleurs (){
        $request = $this->db->select(array('ann_ident','ann_libelle','ann_creation','ann_image','ann_member','ann_nature','ann_type','ann_region','ann_ville','ann_quartier','ann_montant_min','ann_montant_max','ann_numero1','ann_numero2','ann_actif'))
                ->join(array('immobiliers_annonces','membres'),array('ann_member','mem_ident'),array('mem_prenom','mem_nom','mem_email'))
                ->join(array('immobiliers_annonces','immobiliers_natureannonce'),array('ann_nature','nat_ident'),array('nat_libelle'))
                ->join(array('immobiliers_annonces','immobiliers_typeannonces'),array('ann_type','typ_ident'),array('typ_libelle','typ_image'))
                ->join(array('immobiliers_annonces','regions'),array('ann_region','reg_ident'),array('reg_libelle'))
                ->join(array('immobiliers_annonces','villes'),array('ann_ville','vil_ident'),array('vil_libelle'))
                ->join(array('immobiliers_annonces','quartiers'),array('ann_quartier','qua_ident'),array('qua_libelle'));
        $clause = $request->whereClause(array('ann_type','<=',7));
        $rs = $request->from('immobiliers_annonces')->where($clause)->results();
        return $rs->count() > 0 ? $rs->all()->getArray() : array();
    }
    function get_liste_annonces_clients (){
        $request = $this->db->select(array('ann_ident','ann_libelle','ann_creation','ann_image','ann_member','ann_nature','ann_type','ann_region','ann_ville','ann_quartier','ann_montant_min','ann_montant_max','ann_numero1','ann_numero2','ann_actif'))
                ->join(array('immobiliers_annonces','membres'),array('ann_member','mem_ident'),array('mem_prenom','mem_nom','mem_email'))
                ->join(array('immobiliers_annonces','immobiliers_natureannonce'),array('ann_nature','nat_ident'),array('nat_libelle'))
                ->join(array('immobiliers_annonces','immobiliers_typeannonces'),array('ann_type','typ_ident'),array('typ_libelle','typ_image'))
                ->join(array('immobiliers_annonces','regions'),array('ann_region','reg_ident'),array('reg_libelle'))
                ->join(array('immobiliers_annonces','villes'),array('ann_ville','vil_ident'),array('vil_libelle'))
                ->join(array('immobiliers_annonces','quartiers'),array('ann_quartier','qua_ident'),array('qua_libelle'))
                ->join(array('immobiliers_annonces','immobiliers_clients'),array('ann_ident','cli_annonce'),array());
        $rs = $request->from('immobiliers_annonces')->results();
        return $rs->count() > 0 ? $rs->all()->getArray() : array();
    }
    function get_all_liste_pays(){
        $rs = $this->db->select()->from('pays')->results();
        return ($rs->count()>0 ? $rs->all()->getArray() : array());
    }
    function get_liste_regions_by_pays($pays = 1){
        $clause = $this->db->whereClause(array('reg_pays','=',$pays));
        $rs = $this->db->select()
                ->join(array('regions','pays'),array('reg_pays','pay_ident'),array('pay_ident','pay_libelle'))
                ->from('regions')->where($clause)->results();
        return ($rs->count()>0 ? $rs->all()->getArray() : array());
    }
    function get_liste_villes_by_region($region = 1){
        $clause = $this->db->whereClause(array('vil_region','=',$region));
        $rs = $this->db->select()
                ->join(array('villes','regions'),array('vil_region','reg_ident'),array('reg_ident','reg_libelle'))
                ->join(array('regions','pays'),array('reg_pays','pay_ident'),array('pay_ident','pay_libelle'))
                ->from('villes')->where($clause)->results();
        return ($rs->count()>0 ? $rs->all()->getArray() : array());
    }
    function list_annees_academiques (){
        $request = $this->db->select()->from('etudes_annees_academiques')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_cycles_academiques (){
        $request = $this->db->select()->from('etudes_cycles')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_niveaux_academiques (){
        $request = $this->db->select()
                ->join(array('etudes_niveaux','etudes_cycles'),array('niv_cycle','etc_ident'),array('etc_ident','etc_libelle'))
                ->from('etudes_niveaux')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function get_niveaux_academique_by_cycle ($id){
        $clause = $this->db->whereClause(array('niv_cycle','=',(int)$id));
        $request = $this->db->select()
                ->join(array('etudes_niveaux','etudes_cycles'),array('niv_cycle','etc_ident'),array('etc_ident','etc_libelle'))
                ->from('etudes_niveaux')->where($clause)->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_demandes_bourses (){
        $request = $this->db->select()
                ->join(array('etudes_bourses','pays'),array('etb_pays','pay_ident'),array('pay_ident','pay_libelle'))
                ->join(array('etudes_bourses','etudes_niveaux'),array('etb_niveau','niv_ident'),array('niv_ident','niv_libelle'))
                ->join(array('etudes_niveaux','etudes_cycles'),array('niv_cycle','etc_ident'),array('etc_ident','etc_libelle'))
                ->from('etudes_bourses')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_demandes_orientations (){
        $request = $this->db->select()
                ->join(array('etudes_orientations','pays'),array('eto_pays','pay_ident'),array('pay_ident','pay_libelle'))
                ->join(array('etudes_orientations','etudes_niveaux'),array('eto_niveau','niv_ident'),array('niv_ident','niv_libelle'))
                ->from('etudes_orientations')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_demandes_logements (){
        $request = $this->db->select()
                ->join(array('etudes_logements','pays'),array('etl_pays','pay_ident'),array('pay_ident','pay_libelle'))
                ->join(array('etudes_logements','etudes_niveaux'),array('etl_niveau','niv_ident'),array('niv_ident','niv_libelle'))
                ->from('etudes_logements')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_demandes_preinscriptions (){
        $request = $this->db->select(array('epc_ident','epc_prenom','epc_nom','epc_email','epc_telephone1','epc_date_creation'))
                //->join(array('etudes_preinscription_civilite','pays'),array('epc_pays','pay_ident'),array('pay_ident','pay_libelle as "epc_pays_depart"'))
                ->join(array('etudes_preinscription_civilite','etudes_preinscription_niveau'),array('epc_ident','epn_civilite'),array('epn_niveau_actuel'))
                ->join(array('etudes_preinscription_civilite','etudes_preinscription_destination'),array('epc_ident','epd_civilite'),array('epd_pays_destination','epd_ville_destination','epd_universite_destination','epd_niveau_etude'))
                //->join(array('etudes_preinscription_niveau','etudes_niveaux'),array('epn_niveau_actuel','niv_ident'),array('niv_libelle as "epn_niveau_depart"'))
                ->join(array('etudes_preinscription_destination','pays'),array('epd_pays_destination','pay_ident'),array('pay_libelle as "epd_pays_arrivee"'))
                ->join(array('etudes_preinscription_destination','etudes_niveaux'),array('epd_niveau_etude','niv_ident'),array('niv_libelle as "epd_niveau_arrivee"'))
                ->join(array('etudes_preinscription_civilite','etudes_paiements'),array('epc_ident','epa_pk_ident'),array('epa_ident','epa_pk_ident','epa_montant','epa_reference','epa_approuve'))
                ->from('etudes_preinscription_civilite')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_demandes_visas (){
        $request = $this->db->select()
                ->join(array('voyages_visas','pays'),array('vov_pays','pay_ident'),array('pay_ident','pay_libelle'))
                ->from('voyages_visas')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function list_demandes_billets (){
        $request = $this->db->select()
                ->join(array('voyages_billets','pays'),array('vob_pays','pay_ident'),array('pay_ident','pay_libelle'))
                ->join(array('voyages_billets','voyages_compagnies'),array('vob_compagnie','voc_ident'),array('voc_ident','voc_libelle'))
                ->from('voyages_billets')->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    
    function update_contact_partenariat (\forms\PartenaireContactForm $form){
        $datas = array();
        $clause = $this->db->whereClause(array('cpa_ident','=',(int)$form->getIdent()));
        if(!is_null($form->getNom()) && !empty($form->getNom())){
            $datas['cpa_nom'] = $form->getNom();
        }
        if(!is_null($form->getSociete()) && !empty($form->getSociete())){
            $datas['cpa_societe'] = $form->getSociete();
        }
        if(!is_null($form->getSecteur()) && !empty($form->getSecteur())){
            $datas['cpa_secteur'] = $form->getSecteur();
        }
        if(!is_null($form->getMotif()) && !empty($form->getMotif())){
            $datas['cpa_motif'] = $form->getMotif();
        }
        if(!is_null($form->getTelephone()) && !empty($form->getTelephone())){
            $datas['cpa_telephone'] = $form->getTelephone();
        }
        if(!is_null($form->getEmail()) && !empty($form->getEmail())){
            $datas['cpa_email'] = $form->getEmail();
        }
        if(!is_null($form->getPoste()) && !empty($form->getPoste())){
            $datas['cpa_poste'] = $form->getPoste();
        }
        if(!is_null($form->getDatecontact()) && !empty($form->getDatecontact())){
            $datas['cpa_date'] = $form->getDatecontact();
        }
        if(!is_null($form->getMessage()) && !empty($form->getMessage())){
            $datas['cpa_message'] = addslashes($form->getMessage());
        }
        if((int)$form->getLu()==1){
            $datas['cpa_lu'] = $form->getLu();
        }
        if((int)$form->getRepondu()==1){
            $datas['cpa_repondu'] = $form->getRepondu();
        }
        
        return (sizeof($datas)>0 ? $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1) : 0);
    }
    
    function get_last_record ($form){
        $clause = null;
        $order = '';
        if ($form instanceof \forms\EtudesFormOrientation) {
            $clause = $this->db->whereClause(array('eto_email', '=', $form->getEmail()));
            $order='eto_ident';
        }
        if ($form instanceof \forms\EtudesFormVisa) {
            $clause = $this->db->whereClause(array('vov_email', '=', $form->getEmail()));
            $order='vov_ident';
        }
        if ($form instanceof \forms\EtudesFormBillet) {
            $clause = $this->db->whereClause(array('vob_email', '=', $form->getEmail()));
            $order='vob_ident';
        }
        if ($form instanceof \forms\EtudesFormBourse) {
            $clause = $this->db->whereClause(array('etb_email', '=', $form->getEmail()));
            $order='etb_ident';
        }
        if ($form instanceof \forms\EtudesFormLogement) {
            $clause = $this->db->whereClause(array('etl_email', '=', $form->getEmail()));
            $order='etl_ident';
        }
        if ($form instanceof \forms\EtudesFormPreinscription) {
            $clause = $this->db->whereClause(array('epc_email', '=', $form->getEmail()));
            $order='epc_ident';
        }
        if(!is_null($clause)) {
            if ($form instanceof \forms\EtudesFormPreinscription) {
                $rs = $this->db->select()
                        ->join(array($form->getTable(),'etudes_preinscription_niveau'),array('epc_ident','epn_civilite'),array('*'))
                        ->from($form->getTable())->where($clause)->orderBy($order, 'DESC')->limits(1)->results();
            }else {
                $rs = $this->db->select()->from($form->getTable())->where($clause)->orderBy($order, 'DESC')->limits(1)->results();
            }
            return $rs->count() > 0 ? $rs->all()->getArray() : array();
        } 
        return array();
    }
    
}

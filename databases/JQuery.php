<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace databases;

/**
 * Description of JQuery
 *
 * @author A621267
 */
class JQuery extends \databases\Application{
    //put your code here
    function __construct() {
        parent::__construct();
    }
    function get_type_immobiliers_actif($id = 0, $libelle = '', $actif = 1) {
        return parent::get_type_immobiliers_actif($id, $libelle, $actif);
    }
    function get_type_immobiliers_all(\forms\ImmobiliersTypeAnnonces $form) {
        return parent::get_type_immobiliers_all($form);
    }
    function insert_type_immobiliers(\forms\ImmobiliersTypeAnnonces $form) {
        return parent::insert_type_immobiliers($form);
    }
    function update_type_immobiliers(\forms\ImmobiliersTypeAnnonces $form) {
        return parent::update_type_immobiliers($form);
    }
    function get_member_by_id (\forms\MemberUserForm $form){
        return parent::get_member_by_id($form);
    }
    function get_record_by_id(\forms\AdminOperationsForm $form){
        $clause = $this->db->whereClause(array($form->getDatas('identField'),'=',(int)$form->getIdent()));
        $rs = $this->db->select()->from($form->getTable())->where($clause)->results();
        return ($rs->count() > 0 ? $rs->all()->getArray() : array());
    }
    function update_reord_statut ($datas = array()){
        $clause = $this->db->whereClause(array($datas['identField'],'=',(int)$datas['identValue']));
        return $this->db->update($datas['Table'])->set(array($datas['fieldName']=>$datas['fieldValue']))->where($clause)->execute(1);
    }
    function get_annees_academiques_by_id ($id = 0){
        $clause = $this->db->whereClause(array('eaa_ident','=',(int)$id));
        $request = $this->db->select()->from('etudes_annees_academiques')->where($clause)->results();
        return ($request->count()>0 ? $request->all()->getArray() : array());
    }
    function delete_record_from_table (\forms\AdminOperationsForm $form){
        $clause = $this->db->whereClause(array($form->getDatas('pk_col'),'=',$form->getIdent()));
        return $this->db->delete()->from($form->getTable())->where($clause)->execute(1);
    }
    function update_annees (\forms\AdminOperationsForm $form){
        $clause = $this->db->whereClause(array('eaa_ident','=',$form->getIdent()));
        return $this->db->update($form->getTable())->set(array('eaa_annee_prec'=>$form->getDatas('eaa_annee_prec'),'eaa_annee_suiv'=>$form->getDatas('eaa_annee_suiv')))->where($clause)->execute(1);
    }
    function update_pays (\forms\AdminOperationsForm $form){
        $clause = $this->db->whereClause(array('pay_ident','=',$form->getIdent()));
        return $this->db->update($form->getTable())->set(array('pay_libelle'=>$form->getDatas('pay_libelle')))->where($clause)->execute(1);
    }
    function update_regions (\forms\AdminOperationsForm $form){
        $clause = $this->db->whereClause(array('reg_ident','=',$form->getIdent()));
        return $this->db->update($form->getTable())->set(array('reg_libelle'=>$form->getDatas('reg_libelle')))->where($clause)->execute(1);
    }
    function update_villes (\forms\AdminOperationsForm $form){
        $clause = $this->db->whereClause(array('vil_ident','=',$form->getIdent()));
        return $this->db->update($form->getTable())->set(array('vil_libelle'=>$form->getDatas('vil_libelle')))->where($clause)->execute(1);
    }
    function update_cycles (\forms\AdminOperationsForm $form){
        $clause = $this->db->whereClause(array('etc_ident ','=',$form->getIdent()));
        return $this->db->update($form->getTable())->set(array('etc_libelle'=>$form->getDatas('etc_libelle')))->where($clause)->execute(1);
    }
    function update_niveaux (\forms\AdminOperationsForm $form){
        $clause = $this->db->whereClause(array('niv_ident ','=',$form->getIdent()));
        return $this->db->update($form->getTable())->set(array('niv_libelle'=>$form->getDatas('niv_libelle'),'niv_code'=>$form->getDatas('niv_code')))->where($clause)->execute(1);
    }
    function insert_pays (\forms\AdminOperationsForm $form){
        $data = array(
            $form->getIdent(),
            $form->getDatas('pay_libelle'),
            $form->getDatas('pay_drapeau'),
            $form->getDatas('pay_image'),
            (int)$form->getDatas('pay_siege'),
            $form->getDatas('pay_map'),
            (int)$form->getDatas('pay_garantie'),
            (int)$form->getDatas('pay_emplois'),
            (int)$form->getDatas('pay_immobiliers'),
            (int)$form->getDatas('pay_voyages'),
            (int)$form->getDatas('pay_etudes')
        );
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    function insert_regions (\forms\AdminOperationsForm $form){
        $data = array(
            $form->getIdent(),
            $form->getDatas('reg_libelle'),
            $form->getDatas('reg_latitude'),
            $form->getDatas('reg_longitude'),
            (int)$form->getDatas('reg_pays')
        );
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    function insert_villes (\forms\AdminOperationsForm $form){
        $data = array(
            $form->getIdent(),
            $form->getDatas('vil_libelle'),
            $form->getDatas('vil_latitude'),
            $form->getDatas('vil_longitude'),
            (int)$form->getDatas('vil_region')
        );
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    function insert_annees (\forms\AdminOperationsForm $form){
        $data = array(
            $form->getIdent(),
            (int)$form->getDatas('eaa_annee_prec'),
            (int)$form->getDatas('eaa_annee_suiv'),
            (int)$form->getDatas('eaa_annee_actif')
        );
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    function insert_cycles (\forms\AdminOperationsForm $form){
        $data = array(
            $form->getIdent(),
            $form->getDatas('etc_libelle'),
            (int)$form->getDatas('etc_actif')
        );
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    function insert_niveaux (\forms\AdminOperationsForm $form){
        $data = array(
            $form->getIdent(),
            (int)$form->getDatas('niv_cycle'),
            $form->getDatas('niv_libelle'),
            $form->getDatas('niv_code'),
            (int)$form->getDatas('niv_actif')
        );
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
}

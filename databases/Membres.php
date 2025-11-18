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
class Membres extends \databases\Application{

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
    
    function update_membre_orientation (\forms\EtudesFormOrientation $form, $initDatas){
        $clause = $this->db->whereClause(array('eto_ident','=',(int)$form->getIdent()));
        $datas = array();
        if (!is_null($form->getAnneebac()) && (int)$form->getAnneebac()>0 && (int)$form->getAnneebac() != (int)$initDatas->eto_annee_bac) {
            $datas['eto_annee_bac'] = $form->getAnneebac();
        }
        if (!is_null($form->getSeriebac()) && !empty($form->getSeriebac()) && $form->getSeriebac() != $initDatas->eto_serie_bac) {
            $datas['eto_serie_bac'] = $form->getSeriebac();
        }
        if (!is_null($form->getNombrebac()) && $form->getNombrebac()>0 && (int)$form->getNombrebac() != (int)$initDatas->eto_tentative_bac) {
            $datas['eto_tentative_bac'] = $form->getNombrebac();
        }
        if (!is_null($form->getDiplome()) && !empty($form->getDiplome()) && $form->getDiplome() != $initDatas->eto_diplome) {
            $datas['eto_diplome'] = $form->getDiplome();
        }
        if (!is_null($form->getSpecialite()) && !empty($form->getSpecialite()) && $form->getSpecialite() != $initDatas->eto_specialite) {
            $datas['eto_specialite'] = $form->getSpecialite();
        }
        if (!is_null($form->getNiveau()) && (int)$form->getNiveau()>0 && (int)$form->getNiveau() != (int)$initDatas->eto_niveau) {
            $datas['eto_niveau'] = (int)$form->getNiveau();
        }
        if (!is_null($form->getPays()) && (int)$form->getPays()>0 && (int)$form->getPays() != (int)$initDatas->eto_pays) {
            $datas['eto_pays'] = (int)$form->getPays();
        }
        if (!is_null($form->getTelephone()) && (int)$form->getTelephone()>0 && $form->getTelephone() != $initDatas->eto_telephone) {
            $datas['eto_telephone'] = (int)$form->getTelephone();
        }
        if (!is_null($form->getCanal()) && !empty($form->getCanal()) && $form->getCanal() != $initDatas->eto_canal) {
            $datas['eto_canal'] = $form->getCanal();
        }
        if(sizeof($datas)>0) {
            return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        }
        return 0;
    }
    function update_membre_visa (\forms\EtudesFormVisa $form, $initDatas){
        $clause = $this->db->whereClause(array('vov_ident','=',(int)$form->getIdent()));
        $datas = array();
        if (!is_null($form->getTelephone()) && !empty($form->getTelephone()) && $form->getTelephone() != $initDatas->vov_telephone) {
            $datas['vov_telephone'] = $form->getTelephone();
        }
        if (!is_null($form->getPays()) && (int)$form->getPays() != (int)$initDatas->vov_pays) {
            $datas['vov_pays'] = (int)$form->getPays();
        }
        if (!is_null($form->getVille()) && !empty($form->getVille()) && $form->getVille() != $initDatas->vov_ville) {
            $datas['vov_ville'] = $form->getVille();
        }
        if (!is_null($form->getUniversite()) && !empty($form->getUniversite()) && $form->getUniversite() != $initDatas->vov_telephone) {
            $datas['vov_universite'] = $form->getUniversite();
        }
        if (!is_null($form->getPriseencharge()) && (int)$form->getPriseencharge() != (int)$initDatas->vov_prise_encharge) {
            $datas['vov_prise_encharge'] = (int)$form->getPriseencharge();
        }
        if (!is_null($form->getLogement()) && (int)$form->getLogement() != (int)$initDatas->vov_logement) {
            $datas['vov_logement'] = (int)$form->getLogement();
        }
        if (!is_null($form->getPasseport()) && (int)$form->getPasseport() != (int)$initDatas->vov_passeport) {
            $datas['vov_passeport'] = (int)$form->getPasseport();
        }
        if (!is_null($form->getExpirationpasseport()) && !empty($form->getExpirationpasseport()) && $form->getExpirationpasseport() != $initDatas->vov_expiration_passeport) {
            $datas['vov_expiration_passeport'] = $form->getExpirationpasseport();
        }
        if(sizeof($datas)>0) {
            return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        }
        return 0;
    }
    function update_membre_logement (\forms\EtudesFormLogement $form, $initDatas){
        $clause = $this->db->whereClause(array('etl_ident','=',(int)$form->getIdent()));
        $datas = array();
        if (!is_null($form->getTelephone()) && !empty($form->getTelephone()) && $form->getTelephone() != $initDatas->etl_telephone) {
            $datas['etl_telephone'] = $form->getTelephone();
        }
        if (!is_null($form->getPays()) && (int)$form->getPays() != (int)$initDatas->etl_pays) {
            $datas['etl_pays'] = (int)$form->getPays();
        }
        if (!is_null($form->getVille()) && !empty($form->getVille()) && $form->getVille() != $initDatas->etl_ville) {
            $datas['etl_ville'] = $form->getVille();
        }
        if (!is_null($form->getUniversite()) && !empty($form->getUniversite()) && $form->getUniversite() != $initDatas->etl_universite) {
            $datas['etl_universite'] = $form->getUniversite();
        }
        if (!is_null($form->getNiveau()) && (int)$form->getNiveau()>0 && (int)$form->getNiveau() != (int)$initDatas->etl_niveau) {
            $datas['etl_niveau'] = (int)$form->getNiveau();
        }
        if(sizeof($datas)>0) {
            return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        }
        return 0;
    }
    function update_membre_billet (\forms\EtudesFormBillet $form, $initDatas){
        $clause = $this->db->whereClause(array('vob_ident','=',(int)$form->getIdent()));
        $datas = array();
        if (!is_null($form->getTelephone()) && !empty($form->getTelephone()) && $form->getTelephone() != $initDatas->vob_telephone) {
            $datas['vob_telephone'] = $form->getTelephone();
        }
        if (!is_null($form->getPays()) && (int)$form->getPays() != (int)$initDatas->vob_pays) {
            $datas['vob_pays'] = (int)$form->getPays();
        }
        if (!is_null($form->getVille()) && !empty($form->getVille()) && $form->getVille() != $initDatas->vob_ville) {
            $datas['vob_ville'] = $form->getVille();
        }
        if (!is_null($form->getDatevoyage()) && !empty($form->getDatevoyage()) && $form->getDatevoyage() != $initDatas->vob_date_voyage) {
            $datas['vob_date_voyage'] = $form->getDatevoyage();
        }
        if (!is_null($form->getDateretour()) && !empty($form->getDateretour()) && $form->getDateretour() != $initDatas->vob_date_retour) {
            $datas['vob_date_retour'] = (int)$form->getDateretour();
        }
        if (!is_null($form->getEscale()) && (int)$form->getEscale() != (int)$initDatas->vob_escale) {
            $datas['vob_escale'] = (int)$form->getEscale();
        }
        if (!is_null($form->getAccueil()) && (int)$form->getAccueil() != (int)$initDatas->vob_accueil) {
            $datas['vob_accueil'] = (int)$form->getAccueil();
        }
        if (!is_null($form->getCompagnies()) && (int)$form->getCompagnies() != (int)$initDatas->vob_type_voyage) {
            $datas['vob_compagnie'] = (int)$form->getCompagnies();
        }
        if (!is_null($form->getTypevoyage()) && !empty($form->getTypevoyage()) && $form->getTypevoyage() != $initDatas->vob_type_voyage) {
            $datas['vob_type_voyage'] = (int)$form->getTypevoyage();
        }
        if (!is_null($form->getAssurance()) && !empty($form->getAssurance()) && $form->getAssurance() != $initDatas->vob_assurance) {
            $datas['vob_assurance'] = (int)$form->getAssurance();
        }
        if (!is_null($form->getVisitemedicale()) && !empty($form->getVisitemedicale()) && $form->getVisitemedicale() != $initDatas->vob_visite_medicale) {
            $datas['vob_visite_medicale'] = (int)$form->getVisitemedicale();
        }
        if(sizeof($datas)>0) {
            return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        }
        return 0;
    }
    function update_membre_bourse (\forms\EtudesFormBourse $form, $initDatas){
        $clause = $this->db->whereClause(array('etb_ident','=',(int)$form->getIdent()));
        $datas = array();
        if (!is_null($form->getTelephone()) && !empty($form->getTelephone()) && $form->getTelephone() != $initDatas->etb_telephone) {
            $datas['etb_telephone'] = $form->getTelephone();
        }
        if (!is_null($form->getPays()) && (int)$form->getPays() != (int)$initDatas->etb_pays) {
            $datas['etb_pays'] = (int)$form->getPays();
        }
        if (!is_null($form->getVille()) && !empty($form->getVille()) && $form->getVille() != $initDatas->etb_ville) {
            $datas['etb_ville'] = $form->getVille();
        }
        if (!is_null($form->getUniversite()) && !empty($form->getUniversite()) && $form->getUniversite() != $initDatas->etb_universite) {
            $datas['etb_universite'] = $form->getUniversite();
        }
        if (!is_null($form->getNiveau()) && (int)$form->getNiveau()>0 && (int)$form->getNiveau() != (int)$initDatas->etb_niveau) {
            $datas['etb_niveau'] = (int)$form->getNiveau();
        }
        if (!is_null($form->getSpecialite()) && !empty($form->getSpecialite()) && $form->getSpecialite() != $initDatas->etb_specialite) {
            $datas['etb_specialite'] = $form->getSpecialite();
        }
        if (!is_null($form->getTypebourse()) && !empty($form->getTypebourse()) && $form->getTypebourse() != $initDatas->etb_type_bourse) {
            $datas['etb_type_bourse'] = $form->getTypebourse();
        }
        if(sizeof($datas)>0) {
            return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        }
        return 0;
    }
    function update_membre_preinscription_civilite (\forms\EtudesFormPreinscription $form, $initDatas){
        $clause = $this->db->whereClause(array('epc_ident','=',(int)$form->getIdent()));
        $datas = array();
        if (!is_null($form->getDatenaissance()) && !empty($form->getDatenaissance()) && $form->getDatenaissance() != $initDatas->epc_date_naissance) {
            $datas['epc_date_naissance'] = $form->getDatenaissance();
        }
        if (!is_null($form->getLieunaissance()) && !empty($form->getLieunaissance()) && $form->getLieunaissance() != $initDatas->epc_lieu_naissance) {
            $datas['epc_lieu_naissance'] = $form->getLieunaissance();
        }
        if (!is_null($form->getTelephone1()) && !empty($form->getTelephone1()) && $form->getTelephone1() != $initDatas->epc_telephone1) {
            $datas['epc_telephone1'] = $form->getTelephone1();
        }
        if (!is_null($form->getTypepapier()) && !empty($form->getTypepapier()) && $form->getTypepapier() != $initDatas->epc_type_papier) {
            $datas['epc_type_papier'] = $form->getTypepapier();
        }
        if (!is_null($form->getOrigine()) && (int)$form->getOrigine()>0 && (int)$form->getOrigine() != (int)$initDatas->epc_origine) {
            $datas['epc_origine'] = (int)$form->getOrigine();
        }
        if (!is_null($form->getNumero()) && !empty($form->getNumero()) && $form->getNumero() != $initDatas->epc_numero) {
            $datas['epc_numero'] = $form->getNumero();
        }
        if (!is_null($form->getDelivrepar()) && (int)$form->getDelivrepar()>0 && $form->getDelivrepar() != (int)$initDatas->epc_delivre_par) {
            $datas['epc_delivre_par'] = (int)$form->getDelivrepar();
        }
        if (!is_null($form->getDatedelivrance()) && !empty($form->getDatedelivrance()) && $form->getDatedelivrance() != $initDatas->epc_date_delivrance) {
            $datas['epc_date_delivrance'] = $form->getDatedelivrance();
        }
        if (!is_null($form->getDateexpiration()) && !empty($form->getDateexpiration()) && $form->getDateexpiration() != $initDatas->epc_date_expiration) {
            $datas['epc_date_expiration'] = $form->getDateexpiration();
        }
        if (!is_null($form->getPays()) && (int)$form->getPays()>0 && (int)$form->getPays() != (int)$initDatas->epc_pays) {
            $datas['epc_pays'] = $form->getPays();
        }
        if (!is_null($form->getVille()) && !empty($form->getVille()) && $form->getVille() != $initDatas->epc_ville) {
            $datas['epc_ville'] = $form->getVille();
        }
        if (!is_null($form->getAdresse()) && !empty($form->getAdresse()) && $form->getAdresse() != $initDatas->epc_adresse) {
            $datas['epc_adresse'] = $form->getAdresse();
        }
        if(sizeof($datas)>0) {
            return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        }
        return 0;
    }
    function update_membre_preinscription_niveau (\forms\EtudesFormPreinscription $form, $initDatas){
        $clause = $this->db->whereClause(array('epn_civilite','=',(int)$form->getIdent()));
        $datas = array();
        if (!is_null($form->getAnneebac()) && (int)$form->getAnneebac()>0 && (int)$form->getAnneebac() != (int)$initDatas->epn_annee_bac) {
            $datas['epn_annee_bac'] = $form->getAnneebac();
        }
        if (!is_null($form->getSeriebac()) && !empty($form->getSeriebac()) && $form->getSeriebac() != $initDatas->epn_serie_bac) {
            $datas['epn_serie_bac'] = $form->getSeriebac();
        }
        if (!is_null($form->getNombrebac()) && (int)$form->getNombrebac()>0 && (int)$form->getNombrebac() != (int)$initDatas->epn_nombre_bac) {
            $datas['epn_nombre_bac'] = $form->getNombrebac();
        }
        if (!is_null($form->getAnneedernierdiplome()) && (int)$form->getAnneedernierdiplome()>0 && (int)$form->getAnneedernierdiplome() != (int)$initDatas->epn_annee_dernier_diplome) {
            $datas['epn_annee_dernier_diplome'] = (int)$form->getAnneedernierdiplome();
        }
        if (!is_null($form->getPaysdiplome()) && (int)$form->getPaysdiplome()>0 && (int)$form->getPaysdiplome() != (int)$initDatas->epn_pays_diplome) {
            $datas['epn_pays_diplome'] = (int)$form->getPaysdiplome();
        }
        if (!is_null($form->getVillediplome()) && !empty($form->getVillediplome()) && $form->getVillediplome() != $initDatas->epn_ville_diplome) {
            $datas['epn_ville_diplome'] = $form->getVillediplome();
        }
        if (!is_null($form->getNomdiplome()) && !empty($form->getNomdiplome()) && $form->getNomdiplome() != (int)$initDatas->epn_nom_diplome) {
            $datas['epn_nom_diplome'] = $form->getNomdiplome();
        }
        if (!is_null($form->getSpecialitediplome()) && !empty($form->getSpecialitediplome()) && $form->getSpecialitediplome() != $initDatas->epn_specialite_diplome) {
            $datas['epn_specialite_diplome'] = $form->getSpecialitediplome();
        }
        if (!is_null($form->getEtablissementdiplome()) && !empty($form->getEtablissementdiplome()) && $form->getEtablissementdiplome() != $initDatas->epn_etablissement_diplome) {
            $datas['epn_etablissement_diplome'] = $form->getEtablissementdiplome();
        }
        if (!is_null($form->getNiveauactuel()) && (int)$form->getNiveauactuel()>0 && (int)$form->getNiveauactuel() != (int)$initDatas->epn_niveau_ctuel) {
            $datas['epn_niveau_actuel'] = (int)$form->getNiveauactuel();
        }
        if (!is_null($form->getDomainediplome()) && !empty($form->getDomainediplome()) && $form->getDomainediplome() != $initDatas->epn_domaine_diplome) {
            $datas['epn_domaine_diplome'] = $form->getDomainediplome();
        }
        if (!is_null($form->getActiviteactuelle()) && !empty($form->getActiviteactuelle()) && $form->getActiviteactuelle() != $initDatas->epn_activite_actuelle) {
            $datas['epn_activite_actuelle'] = $form->getActiviteactuelle();
        }
        if(sizeof($datas)>0) {
            return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        }
        return 0;
    }
    function update_membre_preinscription_destination (\forms\EtudesFormPreinscription $form, $initDatas){
        $clause = $this->db->whereClause(array('epd_civilite','=',(int)$form->getIdent()));
        $datas = array();
        if (!is_null($form->getPaysdestination()) && (int)$form->getPaysdestination()>0 && (int)$form->getPaysdestination() != (int)$initDatas->epd_pays_destination) {
            $datas['epd_pays_destination'] = (int)$form->getPaysdestination();
        }
        if (!is_null($form->getVilledestination()) && !empty($form->getVilledestination()) && $form->getVilledestination() != $initDatas->epd_ville_destination) {
            $datas['epd_ville_destination'] = $form->getVilledestination();
        }
        if (!is_null($form->getUniversitedestination()) && !empty($form->getUniversitedestination()) && $form->getUniversitedestination() != $initDatas->epd_universite_destination) {
            $datas['epd_universite_destination'] = $form->getUniversitedestination();
        }
        if (!is_null($form->getPaysdestination2()) && (int)$form->getPaysdestination2()>0 && (int)$form->getPaysdestination2() != (int)$initDatas->epd_pays_destination2) {
            $datas['epd_pays_destination2'] = (int)$form->getPaysdestination2();
        }
        if (!is_null($form->getVilledestination2()) && !empty($form->getVilledestination2()) && $form->getVilledestination2() != $initDatas->epd_ville_destination2) {
            $datas['epd_ville_destination2'] = $form->getVilledestination2();
        }
        if (!is_null($form->getUniversitedestination2()) && !empty($form->getUniversitedestination2()) && $form->getUniversitedestination2() != $initDatas->epd_universite_destination2) {
            $datas['epd_universite_destination2'] = $form->getUniversitedestination2();
        }
        if (!is_null($form->getNiveauetude()) && (int)$form->getNiveauetude()>0 && (int)$form->getNiveauetude() != (int)$initDatas->epd_niveau_etude) {
            $datas['epd_niveau_etude'] = (int)$form->getNiveauetude();
        }
        if (!is_null($form->getSpecialiteetude()) && !empty($form->getSpecialiteetude()) && $form->getSpecialiteetude() != $initDatas->epd_specialite_etude) {
            $datas['epd_specialite_etude'] = $form->getSpecialiteetude();
        }
        if (!is_null($form->getMultidepots()) && !empty($form->getMultidepots()) && $form->getMultidepots() != $initDatas->epd_multi_depots) {
            $datas['epd_multi_depots'] = $form->getMultidepots();
        }
        if (!is_null($form->getNbrmultidepots()) && (int)$form->getNbrmultidepots()>0 && (int)$form->getNbrmultidepots() != (int)$initDatas->epd_nbr_multi_depots) {
            $datas['epd_nbr_multi_depots'] = (int)$form->getNbrmultidepots();
        }
        if (!is_null($form->getConclusiondepots()) && !empty($form->getConclusiondepots()) && $form->getConclusiondepots() != $initDatas->epd_conclusion_depots) {
            $datas['epd_conclusion_depots'] = $form->getConclusiondepots();
        }
        
        if(sizeof($datas)>0) {
            return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        }
        return 0;
    }
    function update_membre_preinscription_complement (\forms\EtudesFormPreinscription $form, $initDatas){
        $clause = $this->db->whereClause(array('epc_civilite','=',(int)$form->getIdent()));
        $datas = array();
        if (!is_null($form->getGarant()) && !empty($form->getGarant()) && $form->getGarant() != $initDatas->epc_garant) {
            $datas['epc_garant'] = $form->getGarant();
        }
        if (!is_null($form->getEnquetebs()) && !empty($form->getEnquetebs()) && $form->getEnquetebs() != $initDatas->epc_enquete_bs) {
            $datas['epc_enquete_bs'] = $form->getEnquetebs();
        }
        if (!is_null($form->getConnugracea()) && !empty($form->getConnugracea()) && $form->getConnugracea() != $initDatas->epc_connu_grace_a) {
            $datas['epc_connu_grace_a'] = $form->getConnugracea();
        }
        if (!is_null($form->getDejasouscripteur()) && !empty($form->getDejasouscripteur()) && $form->getDejasouscripteur() != $initDatas->epc_deja_souscripteur) {
            $datas['epc_deja_souscripteur'] = $form->getDejasouscripteur();
        }
        if (!is_null($form->getSouscripteurannee()) && (int)$form->getSouscripteurannee()>0 && (int)$form->getSouscripteurannee() != (int)$initDatas->epc_souscripteur_annee) {
            $datas['epc_souscripteur_annee'] = (int)$form->getSouscripteurannee();
        }
        if (!is_null($form->getSouscripteurpays()) && (int)$form->getSouscripteurpays()>0 && (int)$form->getSouscripteurpays() != (int)$initDatas->epc_souscripteur_pays) {
            $datas['epc_souscripteur_pays'] = (int)$form->getSouscripteurpays();
        }
        if (!is_null($form->getBesoinorientation()) && !empty($form->getBesoinorientation()) && $form->getBesoinorientation() != $initDatas->epc_besoin_orientation) {
            $datas['epc_besoin_orientation'] = $form->getSpecialiteetude();
        }
        if (!is_null($form->getCanalprefere()) && !empty($form->getCanalprefere()) && $form->getCanalprefere() != $initDatas->epc_canal_prefere) {
            $datas['epc_canal_prefere'] = $form->getCanalprefere();
        }
        
        if(sizeof($datas)>0) {
            return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        }
        return 0;
    }
    function update_membre_preinscription_paiement (\forms\EtudesFormPreinscription $form, $initDatas){
        $clause = $this->db->whereClause(array('epa_pk_ident','=',(int)$form->getIdent()));
        $datas = array();
        if (!is_null($form->getParenttel()) && !empty($form->getParenttel()) && $form->getParenttel() != $initDatas->epa_parent_tel) {
            $datas['epa_parent_tel'] = $form->getParenttel();
        }
        if (!is_null($form->getRepresentantnom()) && !empty($form->getRepresentantnom()) && $form->getRepresentantnom() != $initDatas->epa_representant_nom) {
            $datas['epa_representant_nom'] = $form->getRepresentantnom();
        }
        if (!is_null($form->getRepresentanttel()) && !empty($form->getRepresentanttel()) && $form->getRepresentanttel() != $initDatas->epa_representant_tel) {
            $datas['epa_representant_tel'] = $form->getRepresentanttel();
        }
        if(sizeof($datas)>0) {
            return $this->db->update($form->getTable())->set($datas)->where($clause)->execute(1);
        }
        return 0;
    }
}

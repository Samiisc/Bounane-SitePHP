<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace databases;

/**
 * Description of ImmobiliersAnnoncer
 *
 * @author A621267
 */
class ImmobiliersAnnoncer extends \databases\Application{
    //put your code here
    function __construct() {
        parent::__construct();
    }
    
    //Permet d'enregistrer les inscription aux alertes
    function record_immobiliers_announce (\forms\ImmobiliersFormAnnonce &$form){
        $rs = array();
        $data = array(
            $form->getAnn_ident()
            ,(int)$form->getAnn_member()
            ,addslashes($form->getAnn_libelle())
            ,$form->getAnn_creation()
            ,$form->getAnn_publication()
            ,(int)$form->getAnn_nature()
            ,(int)$form->getAnn_type()
            ,(int)$form->getAnn_region()
            ,(int)$form->getAnn_ville()
            ,(int)$form->getAnn_quartier()
            ,(int)$form->getAnn_montant_min()
            ,(int)$form->getAnn_montant_max()
            ,$form->getAnn_image()
            ,(int)$form->getAnn_vues()
            ,(int)$form->getAnn_favoris()
            ,$form->getAnn_numero1()
            ,$form->getAnn_numero2()
            ,(int)$form->getAnn_actif()
        );
        $rs[] = $annonce = $this->db->insert($data)->into(array($form->getTable()))->execute();
        if($annonce>0){
            $form->setAnn_ident($annonce);
            $obj = $form->getAnn_objet_annonce();
            $expiration = $newDate = date('Y-m-d H:1:s', strtotime($form->getAnn_creation(). ' + 1 months'));
            if($obj instanceof \forms\ImmobiliersFormChambre){
                $obj->setCha_annonce($annonce);
                $obj->setCha_expiration($expiration);
                $data = array(
                    $obj->getCha_ident()
                    ,(int)$obj->getCha_disponibilite()      ,$obj->getCha_expiration()            
                    ,$obj->getCha_annonce()                 ,(int)$obj->getCha_longueur()         
                    ,(int)$obj->getCha_largeur()            ,(int)$obj->getCha_meuble()           
                    ,(int)$obj->getCha_niveau_etage()       ,(int)$obj->getCha_nombre_personnes() 
                    ,(int)$obj->getCha_douche_interne()     ,(int)$obj->getCha_toilette_interne() 
                    ,(int)$obj->getCha_balcon()             ,addslashes($obj->getCha_resume())                
                    ,addslashes($obj->getCha_description())
                );
                $rs[] = $this->db->insert($data)->into(array($obj->getTable()))->execute();
                return $rs;
            }
            if($obj instanceof \forms\ImmobiliersFormStudio){
                $obj->setStu_annonce($annonce);
                $obj->setStu_expiration($expiration);
                $data = array(
                    $obj->getStu_ident()                    ,(int)$obj->getStu_disponibilite()
                    ,$obj->getStu_expiration()              ,$obj->getStu_annonce()
                    ,(int)$obj->getStu_meuble()             ,(int)$obj->getStu_balcon()
                    ,(int)$obj->getStu_nombre_salons()      ,(int)$obj->getStu_niveau_etage()
                    ,(int)$obj->getStu_nombre_chambres()    ,(int)$obj->getStu_nombre_douches()
                    ,(int)$obj->getStu_nombre_toilettes()   ,(int)$obj->getStu_nombre_personnes()
                    ,(int)$obj->getStu_nombre_cuisines()    ,(int)$obj->getStu_cuisine_equipee()
                    ,addslashes($obj->getStu_resume())      ,addslashes($obj->getStu_description())
                );
                $rs[] = $this->db->insert($data)->into(array($obj->getTable()))->execute();
                return $rs;
            }
            if($obj instanceof \forms\ImmobiliersFormAppartement){
                $obj->setApp_annonce($annonce);
                $obj->setApp_expiration($expiration);
                $data = array(
                    $obj->getApp_ident()                    ,(int)$obj->getApp_disponibilite()
                    ,$obj->getApp_expiration()              ,$obj->getApp_annonce()
                    ,(int)$obj->getApp_meuble()             ,(int)$obj->getApp_balcon(), (int)$obj->getApp_salle_bain()
                    ,(int)$obj->getApp_nombre_chambres()    ,(int)$obj->getApp_nombre_cuisines()
                    ,(int)$obj->getApp_nombre_salons()      ,(int)$obj->getApp_nombre_toilettes()
                    ,(int)$obj->getApp_nombre_douches()     ,(int)$obj->getApp_nombre_personnes()
                    ,(int)$obj->getApp_cuisine_equipee()    ,(int)$obj->getApp_espace_familial()
                    ,(int)$obj->getApp_niveau_etage()       ,addslashes($obj->getApp_resume())
                    ,addslashes($obj->getApp_description())
                );
                $rs[] = $this->db->insert($data)->into(array($obj->getTable()))->execute();
                return $rs;
            }
            if($obj instanceof \forms\ImmobiliersFormBureau){
                $obj->setBur_annonce($annonce);
                $obj->setBur_expiration($expiration);
                $data = array(
                    $obj->getBur_ident()                    ,(int)$obj->getBur_disponibilite()
                    ,$obj->getBur_expiration()              ,(int)$obj->getBur_annonce()
                    ,(int)$obj->getBur_niveau_etage()       ,(int)$obj->getBur_nbr_pieces(),        (int)$obj->getBur_nombre_toilettes()
                    ,(int)$obj->getBur_nombre_cuisines()    ,(int)$obj->getBur_customisable()
                    ,(int)$obj->getBur_superficie()         ,(int)$obj->getBur_salles_reunion()
                    ,(int)$obj->getBur_salles_conference()  ,addslashes($obj->getBur_resume())              
                    ,addslashes($obj->getBur_description())
                );
                $rs[] = $this->db->insert($data)->into(array($obj->getTable()))->execute();
                return $rs;
            }
            if($obj instanceof \forms\ImmobiliersFormVillas){
                $obj->setVill_annonce($annonce);
                $obj->setVill_expiration($expiration);
                $data = array(
                    $obj->getVill_ident()                   ,(int)$obj->getVill_disponibilite()
                    ,$obj->getVill_expiration()             ,$obj->getVill_annonce(), $obj->getVill_nature()          
                    ,$obj->getVill_type()                   ,(int)$obj->getVill_nombre_chambres()   
                    ,(int)$obj->getVill_nombre_salles()     ,(int)$obj->getVill_nombre_toilettes()
                    ,(int)$obj->getVill_nombre_cuisines()   ,(int)$obj->getVill_dimensions_terrain()
                    ,(int)$obj->getVill_espaces_vert()      ,(int)$obj->getVill_nombre_garages()     
                    ,(int)$obj->getVill_nombre_magazins()   ,addslashes($obj->getVill_resume())              
                    ,addslashes($obj->getVill_description())
                );
                $rs[] = $this->db->insert($data)->into(array($obj->getTable()))->execute();
                return $rs;
            }
            if($obj instanceof \forms\ImmobiliersFormTerrains){
                $obj->setTer_annonce($annonce);
                $obj->setTer_expiration($expiration);
                $data = array(
                    $obj->getTer_ident()                    ,$obj->getTer_expiration()
                    ,$obj->getTer_annonce()                 ,$obj->getTer_nature()                   
                    ,(int)$obj->getTer_superficie()         ,(int)$obj->getTer_lottis()     
                    ,$obj->getTer_type_propriete()          ,$obj->getTer_valeurs()   
                    ,(string)$obj->getTer_route_proche()    ,(string)$obj->getTer_institution_proche()      
                    ,addslashes($obj->getTer_resume())      ,addslashes($obj->getTer_description())
                );
                $rs[] = $this->db->insert($data)->into(array($obj->getTable()))->execute();
                return $rs;
            }
            if($obj instanceof \forms\ImmobiliersFormClients){
                $obj->setCli_annonce($annonce);
                $obj->setCli_expiration($expiration);
                $data = array(
                    $obj->getCli_ident(),
                    $obj->getCli_annonce(),
                    $obj->getCli_expiration(),
                    addslashes($obj->getCli_resume()),      
                    addslashes($obj->getCli_description())
                );
                $rs[] = $this->db->insert($data)->into(array($obj->getTable()))->execute();
                return $rs;
            }
        }
        return $rs;
    }
    //¨Permet d'enregistre une nouvelle ville
    function record_immobiliers_ville (\forms\Ville $form){
        $data = array(
            $form->getVil_ident()
            ,$form->getVil_libelle()
            ,$form->getVil_latitude()
            ,$form->getVil_longitude()
            ,(int)$form->getVil_region());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //¨Permet d'enregistre un nouveau quartie
    function record_immobiliers_region (\forms\Quartiers $form){
        $data = array(
            $form->getQua_ident()
            ,$form->getQua_libelle()
            ,$form->getQua_latitude()
            ,$form->getQua_longitude()
            ,(int)$form->getQua_ville());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
    //¨Permet d'enregistre une nouvelle ville
    function record_immobiliers_type_annonce (\forms\ImmobiliersTypeAnnonces $form){
        $data = array(
            $form->getTyp_ident()
            ,$form->getTyp_libelle()
            ,$form->getTyp_image()
            ,$form->getTyp_table()
            ,$form->getTyp_commentaires()
            ,$form->getTyp_actif());
        return $this->db->insert($data)->into(array($form->getTable()))->execute();
    }
}

<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace screens;

/**
 * Description of ImmobiliersRecherche
 *
 * @author A621267
 */
class ImmobiliersDetails extends \screens\Application {
    
    private $pageTitle = 'immobiliers';

    /**
     * Constructeur
     * un template créé doit correspondre à une page web dans vues
     */
    function __construct($header, $squellette, $view) {
        parent::__construct($header, $squellette, $view);
    }
    
    /**
     * Fonction d'affichage des pages
     * @param mixed $app
     */
    function display (\app\App &$app) {
        parent::setTitle($this->pageTitle);
        $this->route = $app->getRoute();
        $this->pushVar('Application', $this->pageTitle);
        $this->pushVar('Filtre', array());
        $this->pushVar('Operations', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_liste_operations()));
        $this->pushVar('Immobiliers', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_type_immobiliers_actif()));
        $this->pushVar('Regions', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_liste_regions_by_pays()));
        $idsAnnCli = $this->route->db_get()->get_liste_ids_annonces_clients();
        $this->pushVar('IdsAnnCli', $idsAnnCli);
        /*$this->pushVar('Filtre', array());
        $this->pushVar('Operations', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_liste_operations()));
        $this->pushVar('Immobiliers', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_type_immobiliers_actif()));
        $this->pushVar('Regions', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_liste_regions_by_pays()));
        $annonces = $this->route->db_get()->get_liste_resultas_annonces($this->ImmobiliersSearchForm, $this->Filter);
        $this->pushVar('Resultats', $this->route->getFunction()->map_array_to_object($annonces));
        $this->pushVar('Counter', $this->route->getFunction()->countTypesOperations($annonces));
        $this->pushVar('Breadcrumb', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_breadcrumb_items($this->ImmobiliersSearchForm)));
        
        if(!empty($this->ImmobiliersSearchForm->getImmobilier())){
            foreach ($this->Immobiliers as $key=>$values){
                if($values->typ_ident==$this->ImmobiliersSearchForm->getImmobilier()){
                    $this->pushVar('Filtre', array($values->typ_libelle=>true));
                }
            }
        }
        */
        //echo '<pre/>';
        //var_dump($this->Resultats);die;
        //$this->pushVar('top', $this->route->getFunction()->get_temp_datas($app->InputConfigs()->get('directories')['tmp'], $this->route->getRouteName(), 'top_categories'));
        $this->pushVar('viewMsg', 'ffffff');
        parent::display($app);
    }
    
    
}


<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace screens;
/**
 * Description of accueil
 *
 * @author a621267
 */
class Immobiliers extends \screens\Application {
    
    private $pageTitle = 'Immobiliers';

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
        $this->pushVar('lastAnnonces', (is_null($this->__get('lastAnnonces')) ? array() : $this->route->getFunction()->map_array_to_object($this->lastAnnonces)));
        $this->pushVar('Operations', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_liste_operations()));
        $this->pushVar('Immobiliers', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_type_immobiliers_actif()));
        $this->pushVar('Regions', $this->route->getFunction()->map_array_to_object($this->route->db_get()->get_liste_regions_by_pays()));
        $listAnn = $this->route->db_get()->get_liste_resultas_annonces($this->ImmobiliersSearchForm);
        $listAnnToObj = $this->route->getFunction()->map_array_to_object($listAnn);
        $app->getRoute()->getViews()->pushVar('titreFragment', 'Nos dernières publiccations classées par type d\'annonce');
        $ann = $this->route->getFunction()->agregate('nat_libelle',$listAnnToObj);
        $this->pushVar('listeAnnonces', $ann);
        $this->pushVar('Annonces', $ann);
        $this->pushVar('top', $this->route->getFunction()->get_temp_datas($app->InputConfigs()->get('directories')['tmp'], ucfirst($this->route->getRouteName()), 'top_categories'));
        $this->pushVar('viewMsg', $app->getViewMessage());
        parent::display($app);
    }
}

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
class Favoris extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        $favoris = array();
        
        switch ($app->getRoute()->getRouteName()){
            case "immobiliers":
                $searchForm = new \forms\ImmobiliersSearchForm();
                $app->getRoute()->getViews()->pushVar('currentForm',$searchForm);
                $app->getRoute()->getViews()->pushVar('Operations', $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_liste_operations()));
                $app->getRoute()->getViews()->pushVar('Immobiliers', $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_type_immobiliers_actif()));
                $app->getRoute()->getViews()->pushVar('Regions', $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_liste_regions_by_pays()));
                if(!is_null($app->InputCookies()->get('bsrv-k-immo')) && !empty($app->InputCookies()->get('bsrv-k-immo'))){
                    $items = $app->InputCookies()->get('bsrv-k-immo');
                    $tabFavoris = explode('-', $items);
                    $favoris = $app->getRoute()->getFunction()->map_array_to_object($app->getRoute()->db_get()->get_annonces_favorites_by_ids($tabFavoris));
                }
                $Resultats = $app->getRoute()->db_get()->get_liste_resultas_annonces($searchForm);
                $rs = $app->getRoute()->getFunction()->map_array_to_object($Resultats);
                $app->getRoute()->getViews()->pushVar('listeAnnonces', $app->getRoute()->getFunction()->agregate('nat_libelle',$rs));
                $app->getRoute()->getViews()->pushVar('titreFragment', 'Publications les plus récentes');
                $app->getRoute()->getViews()->pushVar('Favoris', $favoris);
                
                break;
            case "emplois":
                break;
            case "etudes":
                break;
            case "voyages":
                break;
            default :
                break;
        }
    }
}

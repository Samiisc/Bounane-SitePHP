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
class Home extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__); 
        //Témoignage
        $temoignages = $app->getRoute()->db_get()->get_temoignages_by_domaine();
        if(sizeof($temoignages)>0){
            $temoignages = $app->getRoute()->getFunction()->map_array_to_object($temoignages);
        }
        $app->getRoute()->getViews()->pushVar('temoignages', $temoignages);
    }    
}

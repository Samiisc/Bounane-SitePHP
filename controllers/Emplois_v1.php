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
class Emplois extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) { 
        parent::control($app);

        
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__); 
          
        // Gestion de la suppression d'une offre
        if(!is_null($this->inputPost->get('delete_job'))) {
            $job_id = (int)$this->inputPost->get['job_id'];
            $job = $app->getRoute()->db_get()->getRecordById('jobs', 'employer_id', $app->getRoute()->getService()->getSessionMemberId());
            if(sizeof($job)>0) {
                // Supprimer les candidatures associées
                $rs = $app->getRoute()->db_get()->deleteRecordById('applications', 'job_id', $job_id);
                
                if($rs>0) {
                    //Supprimer le paiement associé (s'il existe)
                    $rs2 = $app->getRoute()->db_get()->deleteRecordById('payments', 'job_id', $job_id);

                    if($rs2>0) {
                        // Supprimer l'offre
                        $rs3 = $app->getRoute()->db_get()->deleteRecordById('jobs', 'id', $job_id);
                        $app->setAppMessage('success', 'Offre supprimée avec succès.');
                    } else {
                        $app->setAppMessage('warning', 'La requête partiellement executee');
                    }

                } else {
                    $app->setAppMessage('danger', 'Offre introuvable ou non autorisée.');
                }

                
            }

        }
    }
        //$sql = "SELECT id FROM jobs WHERE id = :id AND employer_id = :employer_id";

}

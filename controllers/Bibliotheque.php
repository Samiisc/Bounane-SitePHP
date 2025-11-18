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
class Bibliotheque extends \controllers\Application{
    
    /**
     * Fonction de traitement des données POST
     * @author Adede Tama KEITA
     * @param mixed $app
     */
    public function control(\app\App &$app) {
        parent::control($app);
        $app->addLogs('Lancement du controleur applicatif', \constantes\Constantes::LOG_INFO, __FILE__);
        $app->getRoute()->getViews()->pushVar('Application',$app->InputGets()->get('application'));
        if(!is_null($this->validatedForm)) {
            if(isset($_FILES["fileToUpload"]) && isset($_FILES["fileToUpload"]["name"]) && sizeof($_FILES["fileToUpload"]["name"])>0){
                $ok=$ko=array();
                $key = "fileToUpload";
                for ($i=0; $i<sizeof($_FILES["fileToUpload"]["name"]); $i++){
                    $uploadOk = $app->getRoute()->getFunction()->uploadMultiFiles($app, $this->validatedForm, $i, $key, $app->InputConfigs()->get('directories')['uploads'], 'MEM'.$app->InputSessions()->get('ident'));
                    if($uploadOk){
                        array_push($ok, $i);
                    }
                    else {
                        array_push($ko, $i);
                    }
                }
                if(sizeof($ok)==0 && sizeof($ko)==0){
                    $app->setAppMessage('danger', 'Vous devez choisir au moins un fichier');
                }
                if(sizeof($ok)>0 && sizeof($ko)==0){
                    $app->setAppMessage('success', 'Tous les fichiers on été téléchargés dans votre bibliothéque');
                }
                if(sizeof($ko)>0 && sizeof($ok)==0){
                    $app->setAppMessage('danger', 'Echec, aucun fichier n\'a pus ête téléchargé');
                }
                if(sizeof($ko)>0 && sizeof($ok)>0){
                    $app->setAppMessage('warning', 'Certains fichiers ont été téléchargé mais d\'autres ont échoués');
                }
            }
        }
        if($app->getRoute()->isViewNameEquals('ma-bibliotheque')){
            //Liste des images de la bibliotheque
            //$app->getRoute()->getViews()->pushVar('fichiersList', $app->getRoute()->getFunction()->loadImagesBibliotheque($app->InputConfigs()->get('directories')['uploads'],(int)$app->InputSessions()->get('ident')));
        
        }
    }
}

<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace controllers;

/**
 * Description of controller
 *
 * @author a621267
 */
class Application extends \controllers\Controllers {
    
    protected $inputPost = null;
    protected $inputGet = null;
    protected $validatedForm = null;
    protected $formName = null;
    protected $domaine=null;
    protected $map='';
    
    function __construct() {
        parent::__construct();
    }
    /**
     * Fonction de traitement des données transmises par GET
     * @param type $app
     */
    function control (\app\App &$app){
        $this->inputPost = $app->InputPosts();
        $this->inputGet = $app->InputGets();
        
        $this->formName = $this->inputPost->get('formName');
        if(is_null($this->formName)) {
            $this->formName = $this->inputGet->get('formName');
        }
        if(!is_null($this->formName)){
            if($app->getRoute()->getRouteName()=='ajax'){
                eval('$this->validatedForm = $app->getRoute()->getViews()->attributes[\''.$this->formName.'\'];');
            }
            else {
                eval('$this->validatedForm = $app->getRoute()->getViews()->'.$this->formName.';');
            }
        }
        
        //Injection des headers et contacts
        if($app->getRoute()->getRouteName()!='ajax'){
            
            // Avant d'acceder à certaines pages, on verifie que le user est connecté, sinon, redirection vers public
            $Fheaders = $app->InputConfigs()->get('factory_headers');
            $Fcontacts = $app->InputConfigs()->get('factory_contacts');

            if(!is_null($app->getRoute()->db_get())){
                $Fheaders = $app->getRoute()->db_get()->get_factory_headers();
            }

            if(!is_null($app->getRoute()->db_get())){
                $Fcontacts = $app->getRoute()->db_get()->get_factory_contacts();
            }

            //Domaines (font style and bgcolor)
            $default_domaine = 'application';
            if(in_array($this->inputGet->get('application'), array('immobiliers','emplois','etudes','voyages'))){
                $default_domaine = $this->inputGet->get('application');
            }
            if(in_array($app->getRoute()->getRouteName(), array('immobiliers','emplois','etudes','voyages'))){
                $default_domaine = $app->getRoute()->getRouteName();
            }
            /*if($app->getRoute()->getViewName()=='espace-membre'){
                if(in_array($this->inputGet->get('application'), array('immobiliers','emplois','etudes','voyages'))){
                    $default_domaine = $this->inputGet->get('application');
                }
            }*/
            $this->domaine = $app->getRoute()->db_get()->get_domaines_by_route($default_domaine);

            //Partenaires
            if($app->getRoute()->getRouteName()=='home'){
                $partenaires = $app->getRoute()->db_get()->get_partenaires_by_domaine();
            } else {
                $partenaires = $app->getRoute()->db_get()->get_partenaires_by_domaine($app->getRoute()->getRouteName());
            }
            if(sizeof($partenaires)>0){
                $partenaires = $app->getRoute()->getFunction()->map_array_to_object($partenaires);
            }

            if(isset($Fheaders['Map']) && empty($this->map)){
                $this->map = $Fheaders['Map'];
            }

            if(!is_null($Fheaders) && isset($Fheaders['Icon'])){
                $Fheaders['Icon'] = $app->InputConfigs()->get('directories')['public'].$app->InputConfigs()->get('directories')['icons'].$Fheaders['Icon'];
            }
            $app->getRoute()->getViews()->pushVar('fichiersList', $app->getRoute()->getFunction()->loadFilesBibliotheque($app->InputConfigs()->get('directories')['uploads'],(int)$app->InputSessions()->get('ident')));
            $app->getRoute()->getViews()->pushVar('Headers',(object)$Fheaders);
            $app->getRoute()->getViews()->pushVar('FContacts', $Fcontacts);
            $app->getRoute()->getViews()->pushVar('domaine', $this->domaine);
            $app->getRoute()->getViews()->pushVar('partenaires', $partenaires);
            $app->getRoute()->getViews()->pushVar('Map', $this->map);
        }
    }    
    static function name(){
        return self::class;
    }
}

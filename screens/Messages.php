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
class Messages extends \screens\Application {
    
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
        
        if(sizeof($app->getViewMessage())==0 && $this->route->isViewNameEquals('envoyer-message-mail')){
            $message = 'Pour contacter l\'annonceur, vous devez renseigner votre numéro de téléphone et indiquer votre date de préférence pour la visite, nous vous contacterons dès que votre demande sera recue .';
            $app->setViewMessage('info', $message);
        }
        if(sizeof($app->getViewMessage())==0 && $this->route->isViewNameEquals('envoyer-message-whatsapp')){
            $message = 'Cet interface vous permet d\'échanger via le site avec un de nos conseillés. le rafraichissement se fait toutes '
                    . 'les 30 secondes. si vous préférez échanger via whatsapp en dehors du site, utilisez le bouton <b>whatsapp direct</b>';
            $app->setViewMessage('info', $message);
        }
        $this->pushVar('viewMsg', $app->getViewMessage());
        parent::display($app);
    }
}

<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app;
/**
 * Description of App
 * @author a621267
 */
class App {
    /**
    * Objet permettant de stocker les entrées POST du client
    * @var mixed  $InputPosts
    */
    private $InputPosts ;
    /**
    * Objet permettant de stocker les entrées GET du client
    * @var mixed  $InputGets
    */
    private $InputGets ;
    /**
    * Objet permettant de manipuler les cookies
    * @var mixed $InputCookies
    */
    private $InputCookies ;
    /**
    * Objet permettant de stocker les informations serveur
    * @var mixed $InputServers
    */
    private $InputServers ;
    /**
    * Objet permettant de manipuler les fichiers en téléchargement
    * @var mixed $InputFiles
    */
    private $InputFiles ;
    /**
    * Objet permettant de manipuler les sessions
    * @var mixed $InputSessions
    */
    private $InputSessions ;
    /**
    * Objet permettant de manipuler les information de configuration
    * @var mixed $InputConfigs
    */
    private $InputConfigs ;
    /**
    * Objet permettant de manipuler les information de configuration
    * @var mixed $InputConfigs
    */
    public $InputErrors ;
    /**
    * Objet permettant de manipuler les informations de réponse HTTP
    * @var mixed $InputResponses
    */
    private $InputResponses ;
    // active la redirection
    protected $redirectStatus = false;
    // url de redirection
    protected $redirectUri = null;
    // parametres de l'url de redirection
    protected $redirectParams = array();
    // gestionnaire des route
    protected $route = null;
    //indicateur de connectivité membre
    protected bool $memberAccess = false;
    //indicateur de connectivité admin
    protected bool $adminAccess = false;
    // gestionnaire des logs
    protected $logs = null;
    // File d'ariane
    private $ariane = array('Home');
    //Service de l'application
    private \services\Services $service;
    //Message vue
    public $viewMessage = array();
    //Message app
    public $appMessage = array();
    //start execution time
    public $begin=0.0;
    //end execution time
    public $end=0.0;
    public $pathLevel = '../';
    private \routes\Route $currentRoute;
            
    function __construct (\logs\Logs $logger = null) {
        //Calcul du temps de réponse
        $this->begin = $this->getmicrotime();
        $this->logs = $logger;
        $this->logs->setPage(__FILE__);
        $this->logs->addMessage('init time : '.$this->begin);
        $this->InputConfigs = new \http\Config($this->logs);
        $this->InputCookies = new \http\Cookie();
        $this->InputPosts = new \http\Post();
        $this->InputGets = new \http\Get();
        $this->InputServers = new \http\Server();
        $this->InputSessions = new \http\Session();
        //$this->logs->addMessage('Initializing errors messages');
        $this->InputErrors = new \http\Errors();
        //$this->logs->addMessage('Initializing response variables');
        $this->InputResponses = new \http\Response(array($this->InputConfigs->get('Languages')));
        //$this->service = new \services\main();
        //$this->service->initService($this, $this->logs);
        //$this->logs->writeLogs(\constantes\Constantes::DEFAULT_LOG_FILE);
    }
    
    /**
     * Fonction attachement des configurations des route
     * @param mixed $route
     */
    /*function setRoute ($route) {
        $this->route = $route;
    }*/
    
    protected function _process_request () {
        $this->postParams();
        $this->getParams();
        $this->cookieParams();
        $this->serverParams();
        $this->sessionParams();
    }
    private function postParams () {
        $this->addLogs ('Checking post request', \constantes\Constantes::LOG_INFO, __FILE__);
        $post_vars = filter_input_array(INPUT_POST);
        if ($post_vars !== NULL) {
            foreach ($post_vars as $key=>$value) {
                if(isset($_FILES[$key])) {
                    $this->InputFiles = new \http\Files($key);
                    $this->InputPosts->setUploadFile($key, $this->InputFiles);
                }
                else {
                    $this->InputPosts->set($key, $value);
                }
            }
        }
    }
    private function getParams () {
        $this->addLogs ('Checking get request', \constantes\Constantes::LOG_INFO, __FILE__);
        $get_vars = filter_input_array(INPUT_GET);
        if ($get_vars !== NULL) {
            foreach ($get_vars as $key=>$value) {
                $this->InputGets->set($key, $value);
            }
        }
    }
    private function cookieParams () {
        $this->addLogs ('Initializing cookies values', \constantes\Constantes::LOG_INFO, __FILE__);
        $cookie_vars = filter_input_array(INPUT_COOKIE);
        if ($cookie_vars !== NULL) {
            foreach ($cookie_vars as $key=>$value) {
                $this->InputCookies->set($key, $value);
            }
        }
    }
    private function serverParams () {
        $this->addLogs ('checking server properties', \constantes\Constantes::LOG_INFO, __FILE__);
        $server_vars = filter_input_array(INPUT_SERVER);
        if ($server_vars !== NULL) {
            foreach ($server_vars as $key=>$value) {
                $this->InputServers->set($key, $value);
            }
            if(is_null($this->InputServers->get('REQUEST_URI'))){
                $this->InputServers->set('REQUEST_URI', $_SERVER['REQUEST_URI']);
            }
        }
    }
    private function sessionParams () {
       
        $this->addLogs ('Loading session values', \constantes\Constantes::LOG_INFO, __FILE__);
        session_start();
        if (isset($_SESSION['Member'])) {
            if(session_id() == $_SESSION['Member']['id']){
                foreach ($_SESSION['Member'] as $key=>$value) {
                    $this->InputSessions->set($key, $value);
                }
                //on rafraichie la date pour controler la durée de vie de la session
                $this->InputSessions->set('aliveDate', new \DateTime(date('Y-m-d H:i:s')));
            }
        }
    }
    /**
     * Recuperation du gestionnaire des entrées fichiers
     * @return InputFiles
     */
    function InputFiles ($name){
        return $this->InputPosts->getUploadFile($name);
    }
    /**
     * Recuperation du gestionnaire des entrées server
     * @return InputServers
     */
    function InputServers (){
        return $this->InputServers;
    }
    /**
     * Recuperation du gestionnaire des entrées cookies
     * @return InputSessions
     */
    function InputCookies (){
        return $this->InputCookies;
    }
    /**
     * Recuperation du gestionnaire des entrées de session
     * @return InputSessions
     */
    function InputSessions (){
        return $this->InputSessions;
    }
    /**
     * Recuperation du gestionnaire des entrées post
     * @return InputPosts
     */
    function InputPosts (){
        return $this->InputPosts;
    }
    /**
     * Recuperation du gestionnaire des entrées get
     * @return InputGets
     */
    function InputGets (){
        return $this->InputGets;
    }
    /**
     * Recuperation du gestionnaire des entrées du fichier de configuration
     * @return InputConfigs
     */
    function InputConfigs (){
        return $this->InputConfigs;
    }
    /**
     * Recuperation du gestionnaire des entrées du fichier de configuration
     * @return InputConfigs
     */
    function InputResponses (){
        return $this->InputResponses;
    }
    
    // Redirect ou non
    function setRedirectStatus ($value) {
        $this->redirectStatus = $value;
    }
    function getRedirectStatus () {
        return $this->redirectStatus;
    }
    
    // URL de redirection
    function setRedirectUri ($uri) {
        $this->redirectUri = $uri;
    }
    function getRedirectUri () {
        return $this->redirectUri;
    }
    
    // Paramettres de redirection
    function setRedirectParams ($params) {
        $this->redirectParams = $params;
    }
    function getRedirectParams () {
        return $this->redirectParams;
    }
    function redirect () {
        $uri = $this->base();
        if ($this->getRedirectStatus()) {
            $this->addLogs ('attempting for redirection...', \constantes\Constantes::LOG_INFO, __FILE__);
            $uri = $this->getRedirectUri() . (count($this->getRedirectParams())>0 ? '?' . http_build_query($this->getRedirectParams()) : '');
        }
        return $uri;
    }
    
    function addLogs ($message, $level= \constantes\Constantes::LOG_INFO, $fichier=__FILE__) {
        $this->logs->setPage($fichier);
        $this->logs->addMessage($message, $level);
    }
    function writeLogs () {
        $this->logs->writeLogs(\constantes\Constantes::DEFAULT_LOG_FILE);
    }
    function setAriane ($page) {
        array_push($this->ariane, $page);
    }
    function getAriane () {
        return $this->ariane;
    }
    
    /**
     * Fonction de recupération d'une route
     * @param string $name
     * @return mixed
     */
    function setRoute (\routes\Route $route) {
        $this->currentRoute = $route;
    }
    /**
     * Fonction de recupération d'une route
     * @param string $name
     * @return mixed
     */
    function getRoute () {
        return $this->currentRoute ;
    }
    
    /**
     * retourne l'uri de base de l'appication
     * @return string
     */
    function base () {
        return $this->InputConfigs->get('factory_headers')['Base'];
    }
    function includeFile ($fileName, $ext='.php') {
        if(!file_exists($this->InputConfigs->get('directories')['includes'].$fileName.$ext)){
            $this->addLogs('Le fichier '.$fileName.$ext.' n\'existe pas', \constantes\Constantes::LOG_ERROR, __FILE__);
            $this->writeLogs();
        }
        return ($this->InputConfigs->get('directories')['includes'].$fileName.$ext);
    }
    
    // Récupère la liste des erreur du formulaire validé
    function getInputErrors ($form){
        return $this->InputErrors->get($form);
    }    
   
    function getUri($route, $views='', $params=array()) {
        $view = ($route==$views) ? '' : $views;
        $uriParams = sizeof($params)>0 ? implode('/', $params) : '';
        $stringUri = '/'.$this->InputConfigs->get('general')['siteDns'].'/'.(empty($view) ? $route.(empty($uriParams) ? $this->InputConfigs->get('general')['viewExt'] : '/') : $route.'/').(!empty($uriParams) ? $uriParams.'/' : '').(!empty($view) ? $view.$this->InputConfigs->get('general')['viewExt'] : '');
        return $stringUri;
    }
    
    function setUriParams ($uri, $uriParam=array()) {
        $params='';
        foreach ($uriParam as $key=>$value) {
            $params .= $key.'='.$value.'&';
        }
        if(!empty($params)) {
            $uri .= '?'.substr($params,0, strlen($params)-1);
        }
        return $uri;
    }
    //Permet de stocker les messages system à transmettre à la vue
    public function setAppMessage ($level, $message) {
        $this->appMessage['message'] = $message;
        $this->appMessage['level'] = $level;
    }
    //Permet renvoyer les messages system existants
    public function getAppMessage () {
        return $this->appMessage;
    }
    //Permet de stocker les messages system à transmettre à la vue
    public function setViewMessage ($level, $message) {
        $this->viewMessage['message'] = $message;
        $this->viewMessage['level'] = $level;
    }
    //Permet renvoyer les messages system existants
    public function getViewMessage () {
        return $this->viewMessage;
    }
    
    //Gestion des liens
    function getLink($route, $view='home', $feedParam=array()){
        $link='/#';
        if(isset($this->getRoute()->getRouteList()[$route][$view])){
            eval('$link=modules\\links\\Link'.md5($route.$view).'::getLink();');
        }
            
        $data = explode('?', $link);
        
        if(isset($feedParam['PParam'])) {
            foreach ($feedParam['PParam'] as $k=>$v){
                if(is_null($v) || empty($v)){
                    $data[0] = substr_replace($data[0], '-',strpos($data[0], '#'),1);
                } else {
                    $data[0] = substr_replace($data[0], $v,strpos($data[0], '#'),1);
                }
            }
        }

        if(isset($data[1]) && isset($feedParam['RParam'])) {
            foreach ($feedParam['RParam'] as $k=>$v){
                if(gettype($k) =='string' && strpos($data[1], $k.'=')!==false){
                    $data[1] = str_replace($k.'=', $k.'='.$v, $data[1]);
                }else {
                    $data[1] = substr_replace($data[1],$v,strpos($data[1], '#'),1);
                }
            }
        }
        
        if(!isset($feedParam['RParam']) && isset($data[1])){
            unset($data[1]);
        }

        $link = implode('?', $data);
        $link = str_replace('#/', '', $link);
        $link = str_replace('#', '', $link);
        
        return $this->base(). $link;
    }
    
    function getmicrotime(){
        list($usec, $sec) = explode(" ",microtime());
        return ((float)$usec + (float)$sec);
    }
    
    public function memberAccess(): bool {
        return $this->memberAccess;
    }
    public function adminAccess(): bool {
        return $this->adminAccess;
    }

    public function setMemberAccess(bool $connected): void {
        $this->memberAccess = $connected;
    }
    public function setAdminAccess(bool $connected): void {
        $this->adminAccess = $connected;
    }
    public function getImage($image): string {
        $defaultIMG = 'no_image.png';
        if(is_file($this->InputConfigs()->get('directories')['public'].$this->InputConfigs()->get('directories')['images'].$image) && !is_null($image)) {
            return $this->pathLevel . $this->InputConfigs()->get('directories')['public'].$this->InputConfigs()->get('directories')['images'].$image;
        }
        return $this->pathLevel . $this->InputConfigs()->get('directories')['public'].$this->InputConfigs()->get('directories')['images'].$defaultIMG;
    }
    public function getIcon(string $image): string {
        return $this->pathLevel . $this->InputConfigs()->get('directories')['public'].$this->InputConfigs()->get('directories')['icons'].$image;
    }
    //Fonctions permettant de remonter automatiquement les repertoires
    public function getPathLevel() {
        return $this->pathLevel;
    }
    public function setPathLevel(): void {
        foreach ($this->getRoute()->getPathParams() as $k=>$v){
            $this->pathLevel .='../';
        }
    }


}

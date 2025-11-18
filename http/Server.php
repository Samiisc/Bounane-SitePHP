<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace http;

/**
 * Description of Server
 *
 * @author a621267
 */
class Server  extends \http\Http {
    
    function __construct() {
        parent::__construct();
    }
    // context de l'application (voir getContextPrefix)
    function getRedirectBase () { return ($this->content['REDIRECT_BASE']);  }
    /**
     * Modifie le context de l'application
     * @param string $base
     */
    function setRedirectBase ($base) { $this->content['REDIRECT_BASE'] = $base;  }
    // url de redirection aprés éxécution
    function getRedirectUri () { return ($this->content['REDIRECT_URL']);  }
    /**
     * Modifie l'url de redirection de la page
     * @param string $uri
     */
    function setRedirectUri ($uri) { $this->content['REDIRECT_URL'] = $uri;  }
    // Type de réponse du serveur
    function getRedirectStatus () { return ($this->content['REDIRECT_STATUS']);  }
    /**
     * Modifie le type de réponse du serveur
     * @param int $status
     */
    function setRedirectStatus ($status) { $this->content['REDIRECT_STATUS'] = $status;  }
    // Machine d'execution du script
    function getHttpHost () { return ($this->content['HTTP_HOST']);  }
    // Navigateur utilisé par le lient
    function getHttpUserAgent () { return ($this->content['HTTP_USER_AGENT']);  }
    // Language accepté par le client
    function getHttpAcceptLanguage () { return ($this->content['HTTP_ACCEPT_LANGUAGE']);  }
    // Adresse (IP) du client
    function getRemoteAddress () { return ($this->content['REMOTE_ADDR']);  }
    // Port du client
    function getRemotePort () { return ($this->content['REMOTE_PORT']);  }
    // context de l'application (voir getRedirectBase)
    function getContextPrefix () { return ($this->content['CONTEXT_PREFIX']);  }
    // Protocol du client
    function getRequestSheme () { return ($this->content['REQUEST_SCHEME']);  }
    // Methode de request du client
    function getRequestMethod () { return ($this->content['REQUEST_METHOD']);  }
    // Temps d'éxécution de la méthode
    function getRequestTime () { return ($this->content['REQUEST_TIME_FLOAT']);  }
    // url de depart de la request avec ses parametres éventuels
    function getRequestUri () { return ($this->content['REQUEST_URI']);  }
    // liste des parametres transmis dans l'url
    function getQueryString () { return ($this->content['QUERY_STRING']);  }
    // fichier d'execution courante
    function getScriptName () { return ($this->content['SCRIPT_NAME']);  }
    // protocol serveur
    function getServerProtocol () { return isset($this->content['SERVER_PROTOCOL']) ? $this->content['SERVER_PROTOCOL'] : 'HTTP/1.0'; }
}

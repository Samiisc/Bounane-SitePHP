<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace http;
/**
 * Description of Response
 *
 * @author a621267
 */
class Response extends \http\Http {
    
    private $contentType = '';
    private $language = '';
    
    function __construct($param) {
        parent::__construct();
        $this->language = $param[0];
    }
    
    // Modification du status de la reponse http
    function getCode ($code) {
        $text = '';
        switch ($code) {
            case 100: $text = $code. ' Continue'; break;
            case 101: $text = $code. ' Switching Protocols'; break;
            case 200: $text = $code. ' OK'; break;
            case 201: $text = $code. ' Created'; break;
            case 202: $text = $code. ' Accepted'; break;
            case 203: $text = $code. ' Non-Authoritative Information'; break;
            case 204: $text = $code. ' No Content'; break;
            case 205: $text = $code. ' Reset Content'; break;
            case 206: $text = $code. ' Partial Content'; break;
            case 300: $text = $code. ' Multiple Choices'; break;
            case 301: $text = $code. ' Moved Permanently'; break;
            case 302: $text = $code. ' Moved Temporarily'; break;
            case 303: $text = $code. ' See Other'; break;
            case 304: $text = $code. ' Not Modified'; break;
            case 305: $text = $code. ' Use Proxy'; break;
            case 400: $text = $code. ' Bad Request'; break;
            case 401: $text = $code. ' Unauthorized'; break;
            case 402: $text = $code. ' Payment Required'; break;
            case 403: $text = $code. ' Forbidden'; break;
            case 404: $text = $code. ' Not Found'; break;
            case 405: $text = $code. ' Method Not Allowed'; break;
            case 406: $text = $code. ' Not Acceptable'; break;
            case 407: $text = $code. ' Proxy Authentication Required'; break;
            case 408: $text = $code. ' Request Time-out'; break;
            case 409: $text = $code. ' Conflict'; break;
            case 410: $text = $code. ' Gone'; break;
            case 411: $text = $code. ' Length Required'; break;
            case 412: $text = $code. ' Precondition Failed'; break;
            case 413: $text = $code. ' Request Entity Too Large'; break;
            case 414: $text = $code. ' Request-URI Too Large'; break;
            case 415: $text = $code. ' Unsupported Media Type'; break;
            case 500: $text = $code. ' Internal Server Error'; break;
            case 501: $text = $code. ' Not Implemented'; break;
            case 502: $text = $code. ' Bad Gateway'; break;
            case 503: $text = $code. ' Service Unavailable'; break;
            case 504: $text = $code. ' Gateway Time-out'; break;
            case 505: $text = $code. ' HTTP Version not supported'; break;
            default:
                exit('Unknown http status code "' . htmlentities($code) . '"');
            break;
        }
        return $text;
    }
    
    // Redirect to a new location:
    function redirectTo ($uri) { 
        header('location:'.$uri);
        //echo '<script>window.location="'.$uri.'";</script>';
    }
    // <meta http-equiv="refresh" content="10;http://www.example.org/ />
    function redirectTimeOut ($time, $uri) { 
        header('Refresh: ' . $time . '; url=' . $uri); 
        print 'You will be redirected in '. $time .' seconds';
    }
    // override X-Powered-By value
    function setPoweredByValue ($value) {
        header('X-Powered-By: ' . $value); //PHP/4.4.0
    }
    // content language (en = English)
    function setLanguage ($lg = 'fr') {
        $this->language = $lg;
    }
 
    // last modified (good for caching)
    // $time = time() - 60; // or filemtime($fn), etc
    function setLastModified ($time) {
        header('Last-Modified: '.gmdate('D, d M Y H:i:s', $time).' GMT');
    }
    
    // set content length (good for caching):
    function setContentLength ($length) {
        header('Content-Length: ' . $length);
    }
    
    // Headers for an download:
    function downloadBinary ($file_name) {
        try {
            header($this->contentType);
            header('Content-Disposition: attachment; filename="'.\constantes\Constantes::DOWNLOAD_PATH . \constantes\Constantes::SEP . $file_name.'"'); 
            header('Content-Transfer-Encoding: binary');
            header('Content-language:  ' . $this->language); //en
            readfile(\constantes\Constantes::DOWNLOAD_PATH . \constantes\Constantes::SEP . $file_name);
        }
        catch (\Exception $ex) {
            echo $ex->getMessage();
        }
    }
    // Headers for dysplaying a binary:
    function displayBinary ($file_name, $params) {
        try {
            header($this->contentType);
            $data=file_get_contents($params['uploadFilesPath'] . $params['separator'] . $file_name);
            header('Content-Length: '.strlen($data));
            header('Content-Transfer-Encoding: binary');
            header('Content-language:  ' . $this->language); //en
        } 
        catch (\Exception $ex) {
            echo $ex->getMessage();
        }
    }
    
    // Disable caching of the current document:
    function disableCache () {
        header($this->contentType);
        header('Content-language:  ' . $this->language); //en
        header('Cache-Control: no-cache, no-store, max-age=0, must-revalidate');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Pragma: no-cache');
    }
    
    // show sign in box
    function showHttpLogin () {
        header($this->contentType);
        header('Content-language:  ' . $this->language); //en
        header('HTTP/1.0 401 Unauthorized');
        header('WWW-Authenticate: Basic realm="Veuillez vous identifier pour accéder à cet espace"');
        print 'Vous essayez d\'accéder à un espace protégé, veuillez vous identifier';
    }
    
    function setContentType ($content_type) {
        $this->contentType = 'Content-Type: ' . $content_type;
    }
    function setStatus ($protocol, $status) {
        header($protocol . ' ' . $status);
    }
    function contentType () {
        header('Content-language:  ' . $this->language); //en
        header($this->contentType);
    }
}

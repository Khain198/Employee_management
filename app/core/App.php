<?php

class App {
    protected $controller = 'AccountController';
    protected $method = 'login';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // Kiểm tra file Controller có tồn tại không
        if(isset($url[0])) {
            if (file_exists('../app/controllers/'.$url[0].'Controller.php')) {
                $this->controller = $url[0].'Controller';
                unset($url[0]);
            }
        }
        require_once '../app/controllers/'.$this->controller.'.php';
        $this->controller = new $this->controller;

        // $this->method = $url[1] ?? 'index'; // DAT GIA TRI MAT DINH CHO METHOD
        
        // Kiểm tra phương thức có tồn tại không
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    //
    public function parseUrl() {
        return isset($_GET['url']) ? explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL)) : [];
    }
}

<?php

class App {

    protected $controller = 'Dashboard'; // default controller
    protected $method = 'index';         // default method
    protected $params = [];              // default params

    public function __construct()
    {
        $url = $this->parseURL();

        // cek apakah $url ada dan file controllernya ada
        if ($url && file_exists('../app/controllers/' . $url[0] . '.php')) {
            $this->controller = $url[0];
            unset($url[0]);
        }

        // load controller
        require_once '../app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // cek method di controller
        if ($url && isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // sisanya jadi parameter
        $this->params = $url ? array_values($url) : [];

        // jalankan controller, method, dan params
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseURL()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/'); // ← ini harus slash `/` bukan koma `,`
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return []; // kalau nggak ada url, return array kosong biar nggak null
    }
}

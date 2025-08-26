<?php

class Logout extends Controller {
    public function index() {
        session_start();
        session_unset();  
        session_destroy(); 
        header('Location: ' . base_url . '/login'); 
        exit;
    }
}

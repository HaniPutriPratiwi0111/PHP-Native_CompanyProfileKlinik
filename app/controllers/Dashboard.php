<?php

class Dashboard extends Controller {
    // public function __construct()
    // {
    //     if ($_SESSION['session_login'] !='sudah_login') {
    //         Flasher::setMessage('login', 'Tidak ditemukan.', 'danger');
    //         header('location: ' . base_url .'/login');
    //         exit;
    //     }
                          
    //     if ($_SESSION['role'] == 'Direktur') {
    //         Flasher::setMessage('Akses ditolak', 'Anda tidak memiliki izin untuk mengakses halaman ini', 'danger');
    //         header('location: ' . base_url . '/user');
    //         exit;
    //     }
    // }
    
    public function index() {
        $data['title'] = 'Halaman Dashboard';
    
        $data['event'] = count($this->model('EventModel')->getAllEvent());
        $data['edukasi'] = count($this->model('EdukasiModel')->getAllEdukasi());
        $data['tim_medis'] = count($this->model('TimMedisModel')->getAllTimMedis());
        $data['fasilitas_layanan'] = count($this->model('FasilitasLayananModel')->getAllFasilitasLayanan());
    
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('dashboard/index', $data);
        $this->view('templates/footer', $data);
    }
    
}


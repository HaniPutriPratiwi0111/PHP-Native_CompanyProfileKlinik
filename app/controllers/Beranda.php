<?php

class Beranda extends Controller {
    // public function __construct()
    // {
    //     if ($_SESSION['session_login'] != 'sudah_login') {
    //         Flasher::setMessage('Login', 'Tidak ditemukan.', 'danger');
    //         header('location: ' . base_url . '/login');
    //         exit;
    //     }
        
    //     if ($_SESSION['role'] == 'Direktur') {
    //         Flasher::setMessage('Akses ditolak', 'Anda tidak memiliki izin untuk mengakses halaman ini', 'danger');
    //         header('location: ' . base_url . '/user');
    //         exit;
    //     }
    // }

    public function index() {
        $data['title'] = 'Informasi Beranda';

        $data['beranda'] = $this->model('BerandaModel')->getAllBeranda();
    
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('beranda/index', $data); 
        $this->view('templates/footer');
    }

    public function updateBeranda()
    {

        $dataCount = $this->model('BerandaModel')->countData();

        if ($dataCount > 0) {
            // Update jika data sudah ada
            if ($this->model('BerandaModel')->updateDataBeranda($_POST) > 0) {
                flasher::setMessage('Berhasil', 'diupdate', 'success');
                header('Location: ' . base_url . '/beranda');
                exit;
            } else {
                flasher::setMessage('Gagal', 'diupdate', 'danger');
                header('Location: ' . base_url . '/beranda');
                exit;
            }
        } else {
            // Tambah data jika belum ada
            if ($this->model('BerandaModel')->insertDataBeranda($_POST) > 0) {
                flasher::setMessage('Berhasil', 'ditambah', 'success');
                header('Location: ' . base_url . '/beranda');
                exit;
            } else {
                flasher::setMessage('Gagal', 'ditambah', 'danger');
                header('Location: ' . base_url . '/beranda');
                exit;
            }
        }
    }
}
    
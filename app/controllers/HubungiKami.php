<?php

class HubungiKami extends Controller {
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
        $data['title'] = 'Informasi Hubungi Kami';

        // Cek data TentangKami sudah ada
        $hubungiKamiData = $this->model('HubungiKamiModel')->getSingleHubungiKami();
        if (!$hubungiKamiData) {
            // Jika data tidak ada, data default
            $this->model('HubungiKamiModel')->createDefaultHubungiKami();
            $hubungiKamiData = $this->model('HubungiKamiModel')->getSingleHubungiKami(); // Ambil data default
        }

        // Berikan data ke view
        $data['hubungi_kami'] = $hubungiKamiData;

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('hubungiKami/index', $data);
        $this->view('templates/footer');
    }

    public function updateHubungiKami() {
        // Cek data Hubungi Kami sudah ada
        $existingData = $this->model('HubungiKamiModel')->getAllHubungiKami();
    
        // Jika data belum ada, data default
        if (!$existingData) {
            // Insert data default dalam database
            if ($this->createDefaultHubungiKami() > 0) {
                Flasher::setMessage('Data default', 'berhasil ditambahkan', 'success');
                header('location: ' . base_url . '/hubungiKami');
                exit;
            } else {
                Flasher::setMessage('Gagal', 'menambahkan data default', 'danger');
                header('location: ' . base_url . '/hubungiKami');
                exit;
            }
        } else {
            // Kalau data sudah ada, lakukan update
            if ($this->model('HubungiKamiModel')->updateDataHubungiKami($_POST) > 0) {
                Flasher::setMessage('Berhasil', 'diupdate', 'success');
                header('location: ' . base_url . '/hubungiKami');
                exit;
            } else {
                Flasher::setMessage('Gagal', 'diupdate', 'danger');
                header('location: ' . base_url . '/hubungiKami');
                exit;
            }
        }
    }
}

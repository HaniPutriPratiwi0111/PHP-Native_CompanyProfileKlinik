<?php

class TimMedis extends Controller {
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
        $data['title'] = 'Data Informasi Tim Medis';
        $data['tim_medis'] = $this->model('TimMedisModel')->getAllTimMedis();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('timMedis/index', $data);
        $this->view('templates/footer');
    }

    public function cari() {
        $data['title'] = 'Cari Tim Medis';
        $data['tim_medis'] = $this->model('TimMedisModel')->cariTimMedis($_POST['key']);
        $data['key'] = $_POST['key'];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('timMedis/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        $data['title'] = 'Tambah Informasi';

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('timMedis/create', $data);
        $this->view('templates/footer');
    }

    public function simpanTimMedis() {
        if ($this->model('TimMedisModel')->tambahTimMedis($_POST) > 0) {
            flasher::setMessage('Berhasil', 'ditambahkan', 'success');
            header('location:' . base_url . '/timMedis');
            exit;
        } else {
            flasher::setMessage('Gagal', 'ditambahkan', 'danger');
            header('location:' . base_url . '/timMedis');
            exit;
        }
    }

    public function edit($id) {
        $data['title'] = 'Edit Informasi Tentang Kami';
        $data['tim_medis'] = $this->model('TimMedisModel')->getTimMedisById($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('timMedis/edit', $data);
        $this->view('templates/footer');
    }

    public function updateTimMedis() {
        if ($this->model('TimMedisModel')->updateDataTimMedis($_POST) > 0) {
            flasher::setMessage('Berhasil', 'diupdate', 'success');
            header('location:' . base_url . '/timMedis');
            exit;
        } else {
            flasher::setMessage('Gagal', 'diupdate', 'danger');
            header('location:' . base_url . '/timMedis');
            exit;
        }
    }

    public function hapus($id) {
        if ($this->model('TimMedisModel')->deleteTimMedis($id) > 0) {
            flasher::setMessage('Berhasil', 'dihapus', 'success');
            header('location:' . base_url . '/timMedis');
            exit;
        } else {
            flasher::setMessage('Gagal', 'dihapus', 'danger');
            header('location:' . base_url . '/timMedis');
            exit;
        }
    }
}
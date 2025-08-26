<?php

class Edukasi extends Controller {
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
        $data['title'] = 'Informasi Edukasi';
        $data['edukasi'] = $this->model('EdukasiModel')->getAllEdukasi();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('edukasi/index', $data);
        $this->view('templates/footer');
    }

    public function cari() {
        $data['title'] = 'Cari Edukasi';
        $data['edukasi'] = $this->model('EdukasiModel')->cariEdukasi($_POST['key']);
        $data['key'] = $_POST['key'];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('edukasi/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        $data['title'] = 'Tambah Informasi Edukasi';

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('edukasi/create', $data);
        $this->view('templates/footer');
    }

    public function simpanEdukasi() {
        if ($this->model('EdukasiModel')->tambahEdukasi($_POST) > 0) {
            flasher::setMessage('Berhasil', 'ditambahkan', 'success');
            header('location:' . base_url . '/edukasi');
            exit;
        } else {
            flasher::setMessage('Gagal', 'ditambahkan', 'danger');
            header('location:' . base_url . '/edukasi');
            exit;
        }
    }

    public function edit($id) {
        $data['title'] = 'Edit Informasi Edukasi';
        $data['edukasi'] = $this->model('EdukasiModel')->getEdukasiById($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('edukasi/edit', $data);
        $this->view('templates/footer');
    }

    public function updateEdukasi() {
        if ($this->model('EdukasiModel')->updateDataEdukasi($_POST) > 0) {
            flasher::setMessage('Berhasil', 'diupdate', 'success');
            header('location:' . base_url . '/edukasi');
            exit;
        } else {
            flasher::setMessage('Gagal', 'diupdate', 'danger');
            header('location:' . base_url . '/edukasi');
            exit;
        }
    }

    public function hapus($id) {
        if ($this->model('EdukasiModel')->deleteEdukasi($id) > 0) {
            flasher::setMessage('Berhasil', 'dihapus', 'success');
            header('location:' . base_url . '/edukasi');
            exit;
        } else {
            flasher::setMessage('Gagal', 'dihapus', 'danger');
            header('location:' . base_url . '/edukasi');
            exit;
        }
    }

    public function detail($id) {
        $data['title'] = 'detail Informasi Edukasi';
        $data['edukasi'] = $this->model('EdukasiModel')->getEdukasiById($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('edukasi/detail', $data);
        $this->view('templates/footer');
    }
}
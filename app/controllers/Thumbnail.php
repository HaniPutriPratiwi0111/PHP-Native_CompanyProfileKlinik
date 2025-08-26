<?php

class Thumbnail extends Controller {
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
        $data['title'] = 'Informasi thumbnail beranda';
        $data['thumbnail'] = $this->model('ThumbnailModel')->getAllThumbnail();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('thumbnail/index', $data);
        $this->view('templates/footer');
    }
    public function tambah() {
        $data['title'] = 'Tambah Gambar';

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('thumbnail/create', $data);
        $this->view('templates/footer');
    }

    public function simpanThumbnail() {
        if ($this->model('ThumbnailModel')->tambahThumbnail($_POST) > 0) {
            flasher::setMessage('Berhasil', 'ditambahkan', 'success');
            header('location:' . base_url . '/thumbnail');
            exit;
        } else {
            flasher::setMessage('Gagal', 'ditambahkan', 'danger');
            header('location:' . base_url . '/thumbnail');
            exit;
        }
    }
    
    public function edit($id) {
        $data['title'] = 'Edit Informasi thumbnail';
        $data['thumbnail'] = $this->model('ThumbnailModel')->getThumbnailById($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('thumbnail/edit', $data);
        $this->view('templates/footer');
    }

    public function updateThumbnail() {
        if ($this->model('ThumbnailModel')->updateDataThumbnail($_POST) > 0) {
            flasher::setMessage('Berhasil', 'diupdate', 'success');
            header('location:' . base_url . '/thumbnail');
            exit;
        } else {
            flasher::setMessage('Gagal', 'diupdate', 'danger');
            header('location:' . base_url . '/thumbnail');
            exit;
        }
    }

    public function hapus($id) {
        if ($this->model('ThumbnailModel')->deleteThumbnail($id) > 0) {
            flasher::setMessage('Berhasil', 'dihapus', 'success');
            header('location:' . base_url . '/thumbnail');
            exit;
        } else {
            flasher::setMessage('Gagal', 'dihapus', 'danger');
            header('location:' . base_url . '/thumbnail');
            exit;
        }
    }
}
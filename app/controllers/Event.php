<?php

class Event extends Controller {
    // public function __construct()
    // {
    //     if ($_SESSION['session_login'] != 'sudah_login') {
    //         Flasher::setMessage('login', 'Tidak ditemukan.', 'danger');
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
        $data['title'] = 'Data Informasi Event';
        $data['event'] = $this->model('EventModel')->getAllEvent();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('event/index', $data);
        $this->view('templates/footer');
    }

    public function cari() {
        $data['title'] = 'Cari Event';
        $data['event'] = $this->model('EventModel')->cariEvent($_POST['key']);
        $data['key'] = $_POST['key'];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('event/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        $data['title'] = 'Tambah Informasi Event';

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('event/create', $data);
        $this->view('templates/footer');
    }

    public function simpanEvent() {
        if ($this->model('EventModel')->tambahEvent($_POST) > 0) {
            Flasher::setMessage('Berhasil', 'ditambahkan', 'success');
            header('location:' . base_url . '/event');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'ditambahkan', 'danger');
            header('location:' . base_url . '/event');
            exit;
        }
    }

    public function edit($id) {
        $data['title'] = 'Edit Informasi Event';
        $data['event'] = $this->model('EventModel')->getEventById($id);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('event/edit', $data);
        $this->view('templates/footer');
    }

    public function updateEvent() {
        if ($this->model('EventModel')->updateDataEvent($_POST) > 0) {
            Flasher::setMessage('Berhasil', 'diupdate', 'success');
            header('location:' . base_url . '/event');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'diupdate', 'danger');
            header('location:' . base_url . '/event');
            exit;
        }
    }

    public function hapus($id) {
        if ($this->model('EventModel')->deleteEvent($id) > 0) {
            Flasher::setMessage('Berhasil', 'dihapus', 'success');
            header('location:' . base_url . '/event');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'dihapus', 'danger');
            header('location:' . base_url . '/event');
            exit;
        }
    }

}

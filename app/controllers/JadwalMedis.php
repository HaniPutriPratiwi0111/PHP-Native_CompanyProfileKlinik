<?php

class JadwalMedis extends Controller {
    // public function __construct()
    // {
    //     if ($_SESSION['session_login'] != 'sudah_login') {
    //         Flasher::setMessage('Login', 'Tidak ditemukan.', 'danger');
    //         header('Location: ' . base_url . '/login');
    //         exit;
    //     }

    //     if ($_SESSION['role'] == 'Direktur') {
    //         Flasher::setMessage('Akses Ditolak', 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'danger');
    //         header('Location: ' . base_url . '/user');
    //         exit;
    //     }
    // }

    public function index() {
        $data['title'] = 'Data Informasi Jadwal Medis';
        $data['jadwal_medis'] = $this->model('JadwalMedisModel')->getAllJadwalMedis();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('jadwal/index', $data);
        $this->view('templates/footer');
    }

    public function cari() {
        $data['title'] = 'Cari Jadwal Medis';
        $data['jadwal_medis'] = $this->model('JadwalMedisModel')->cariJadwalMedis($_POST['key']);
        $data['key'] = $_POST['key'];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('jadwal/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        $data['title'] = 'Tambah Jadwal Medis';
        $data['tim_medis'] = $this->model('TimMedisModel')->getAllTimMedis();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('jadwal/create', $data);
        $this->view('templates/footer');
    }

    public function simpanJadwal() {
        if ($this->model('JadwalMedisModel')->tambahJadwal($_POST) > 0) {
            Flasher::setMessage('Berhasil', 'ditambahkan', 'success');
            header('location:' . base_url . '/jadwalMedis');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'ditambahkan', 'danger');
            header('location:' . base_url . '/jadwalMedis');
            exit;
        }
    }

    public function edit($id) {
        $data['title'] = 'Edit Informasi Jadwal Medis';
        $data['jadwal_medis'] = $this->model('JadwalMedisModel')->getJadwalMedisById($id);
        $data['tim_medis'] = $this->model('TimMedisModel')->getAllTimMedis();

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('jadwal/edit', $data);
        $this->view('templates/footer');
    }

    public function updateJadwal() {
        if ($this->model('JadwalMedisModel')->updateJadwal($_POST) > 0) {
            Flasher::setMessage('Berhasil', 'diupdate', 'success');
            header('location:' . base_url . '/jadwalMedis');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'diupdate', 'danger');
            header('location:' . base_url . '/jadwalMedis');
            exit;
        }
    }

    public function hapus($id) {
        if ($this->model('JadwalMedisModel')->deleteJadwal($id) > 0) {
            Flasher::setMessage('Berhasil', 'dihapus', 'success');
            header('location:' . base_url . '/jadwalMedis');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'dihapus', 'danger');
            header('location:' . base_url . '/jadwalMedis');
            exit;
        }
    }
}

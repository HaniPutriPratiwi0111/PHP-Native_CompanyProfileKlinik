<?php

class FasilitasLayanan extends Controller
{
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

    public function index()
    {
        $data['title'] = 'Data Fasilitas Layanan';
        $data['fasilitas_layanan'] = $this->model('FasilitasLayananModel')->getAllFasilitasLayanan();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('fasilitasLayanan/index', $data);
        $this->view('templates/footer');
    }

    public function cari()
    {
        $data['title'] = 'Cari Fasilitas Layanan';
        $data['fasilitas_layanan'] = $this->model('FasilitasLayananModel')->cariFasilitasLayanan();
        $data['key'] = $_POST['key'];
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('fasilitasLayanan/index', $data);
        $this->view('templates/footer');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Fasilitas Layanan';
        $data['fasilitas_layanan'] = $this->model('FasilitasLayananModel')->getFasilitasLayananById($id);
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('fasilitasLayanan/edit', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Fasilitas Layanan';
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('fasilitasLayanan/create', $data);
        $this->view('templates/footer');
    }

    public function simpanFasilitasLayanan()
    {
        if ($this->model('FasilitasLayananModel')->tambahFasilitasLayanan($_POST) > 0) {
            Flasher::setMessage('Berhasil', 'ditambahkan', 'success');
            header('location: ' . base_url . '/fasilitasLayanan');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'ditambahkan', 'danger');
            header('location: ' . base_url . '/fasilitasLayanan');
            exit;
        }
    }

    public function updateFasilitasLayanan()
{
           if ($this->model('FasilitasLayananModel')->updateFasilitasLayanan($_POST) > 0) {
            Flasher::setMessage('Berhasil', 'diubah', 'success');
            header('location: ' . base_url . '/fasilitasLayanan');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'diubah', 'danger');
            header('location: ' . base_url . '/fasilitasLayanan');
            exit;
        }
}

    public function hapus($id)
    {
        if ($this->model('FasilitasLayananModel')->deleteFasilitasLayanan($id) > 0) {
            Flasher::setMessage('Berhasil', 'dihapus', 'success');
            header('location: ' . base_url . '/fasilitasLayanan');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'dihapus', 'danger');
            header('location: ' . base_url . '/fasilitasLayanan');
            exit;
        }
    }
}

<?php

class User extends Controller
{
    // public function __construct()
    // {
    //     if ($_SESSION['session_login'] != 'sudah_login') {
    //         Flasher::setMessage('Login', 'Tidak ditemukan.', 'danger');
    //         header('location: ' . base_url . '/login');
    //         exit;
    //     }

    //     if ($_SESSION['role'] == 'Admin') {
    //         Flasher::setMessage('Akses ditolak', 'Anda tidak memiliki izin untuk mengakses halaman ini', 'danger');
    //         header('location: ' . base_url . '/dashboard');
    //         exit;
    //     }
    // }

    public function index()
    {
        $data['title'] = 'Data User';
        $data['user'] = $this->model('UserModel')->getAllUser();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('user/index', $data);
        $this->view('templates/footer');
    }

    public function cari()
    {
        $data['title'] = 'Data User';
        $data['user'] = $this->model('UserModel')->cariUser();
        $data['key'] = $_POST['key'];
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('user/index', $data);
        $this->view('templates/footer');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit User';
        $data['user'] = $this->model('UserModel')->getUserById($id);
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('user/edit', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah User';
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('user/create', $data);
        $this->view('templates/footer');
    }

    public function simpanUser()
    {
        $data = [
            'nama' => $_POST['nama'],
            'username' => $_POST['username'],
            'password' => $_POST['password'],
            'role' => $_POST['role'] 
        ];

        $userModel = $this->model('UserModel');
        if ($userModel->tambahUser($data)) {
            Flasher::setMessage('Berhasil', 'Akun berhasil dibuat.', 'success');
            header('Location: ' . base_url . '/user');
        } else {
            Flasher::setMessage('Gagal', 'Terjadi kesalahan saat mendaftar.', 'danger');
            header('Location: ' . base_url . '/user/create');
        }
    }


    public function updateUser()
    {
        if ($this->model('UserModel')->updateDataUser($_POST) > 0) {
            Flasher::setMessage('Berhasil', 'diupdate', 'success');
            header('location: ' . base_url . '/user');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'diupdate', 'danger');
            header('location: ' . base_url . '/user');
            exit;
        }
    }

    public function hapus($id)
    {
        if ($this->model('UserModel')->deleteUser($id) > 0) {
            Flasher::setMessage('Berhasil', 'dihapus', 'success');
            header('location: ' . base_url . '/user');
            exit;
        } else {
            Flasher::setMessage('Gagal', 'dihapus', 'danger');
            header('location: ' . base_url . '/user');
            exit;
        }
    }
}

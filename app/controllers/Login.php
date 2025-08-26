<?php

class Login extends Controller {

    // Menampilkan halaman login
    public function index() {
        // Jika sudah login, langsung diarahkan sesuai role
        if (isset($_SESSION['session_login']) && $_SESSION['session_login'] == 'sudah_login') {
            if ($_SESSION['role'] == 'Admin') {
                header('location: ' . base_url . '/dashboard');
                exit;
            } elseif ($_SESSION['role'] == 'Direktur') {
                header('location: ' . base_url . '/user');
                exit;
            }
        }

        // Jika belum login, tampilkan halaman login
        $data['title'] = 'Halaman Login';
        $this->view('login/login', $data);
    }

    // Proses login dengan pengecekan role
    public function prosesLogin() {
        $row = $this->model('LoginModel')->checkLogin($_POST);
    
        if ($row) { 
            // Set session setelah login sukses
            $_SESSION['username'] = $row['username'];
            $_SESSION['foto'] = $row['foto'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['session_login'] = 'sudah_login';
    
            // Redirect sesuai dengan role
            if ($row['role'] == 'Admin') {
                header('location: ' . base_url . '/dashboard');
            } elseif ($row['role'] == 'Direktur') {
                header('location: ' . base_url . '/user');
            } else {
                header('location: ' . base_url . '/home');
            }
            exit;
        } else {
            // Jika login gagal
            Flasher::setMessage('Username/Password salah', 'danger');
            header('location:' . base_url . '/login');
            exit;
        }
    }

    // Proses logout dan menghapus session
    public function logout() {
        session_start();
        session_destroy();
        header('location: ' . base_url . '/login');
        exit;
    }
}
?>

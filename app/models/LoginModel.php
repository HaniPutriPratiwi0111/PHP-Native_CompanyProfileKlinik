<?php

class LoginModel {
    private $table = 'user';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function checkLogin($data) {
        // Validasi input kosong
        if (empty($data['username']) || empty($data['password'])) {
            return false;
        }

        // Query untuk mencari user berdasarkan username
        $query = "SELECT * FROM user WHERE username = :username";
        $this->db->query($query);
        $this->db->bind('username', $data['username']);
        $user = $this->db->single();

        // Verifikasi password jika user ditemukan
        if ($user && md5($data['password']) === $user['password']) {
                        // Simpan data user ke session
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['nama'] = $user['nama'];
                        $_SESSION['foto'] = $user['foto'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['session_login'] = 'sudah login';
                        return $user;
        }

        return false; // Kalau user tidak ditemukan atau password salah
    }
}

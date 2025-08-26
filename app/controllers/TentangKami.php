<?php

class TentangKami extends Controller {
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

    public function index() {
        $data['title'] = 'Informasi Tentang Kami';

        $tentangKamiData = $this->model('TentangKamiModel')->getSingleTentangKami();
        if (!$tentangKamiData) {
            $this->model('TentangKamiModel')->createDefaultTentangKami();
            $tentangKamiData = $this->model('TentangKamiModel')->getSingleTentangKami(); // Ambil data default
        }

        $data['tentang_kami'] = $tentangKamiData;

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('tentangKami/index', $data);
        $this->view('templates/footer');
    }

    public function updateTentangKami()
    {
        // Proses upload gambar dari CKEditor (jika ada)
        if (!empty($_FILES['upload']['name'])) {
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            $file_name = $_FILES['upload']['name'];
            $file_tmp = $_FILES['upload']['tmp_name'];
            $file_size = $_FILES['upload']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
            // Validasi file
            if (!in_array($file_ext, $allowed_extensions) || $file_size > 2 * 1024 * 1024) {
                $response = [
                    "uploaded" => false,
                    "error" => [
                        "message" => "File harus berupa gambar (jpg, jpeg, png, gif) dan tidak lebih dari 2MB."
                    ]
                ];
                echo json_encode($response);
                return;
            }
    
            // Pindahkan file
            $upload_dir = 'uploads/deskripsi_lengkap/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $file_path = $upload_dir . uniqid() . '.' . $file_ext;
            if (move_uploaded_file($file_tmp, $file_path)) {
                $response = [
                    "uploaded" => true,
                    "url" => base_url . '/' . $file_path
                ];
            } else {
                $response = [
                    "uploaded" => false,
                    "error" => [
                        "message" => "Gagal mengunggah file."
                    ]
                ];
            }
            echo json_encode($response);
            return;
        }
    
        $existingData = $this->model('TentangKamiModel')->getAllTentangKami();
    
        if (!$existingData) {
            if ($this->createDefaultTentangKami() > 0) {
                Flasher::setMessage('Data default', 'berhasil ditambahkan', 'success');
                header('location: ' . base_url . '/tentangKami');
                exit;
            } else {
                Flasher::setMessage('Gagal', 'menambahkan data default', 'danger');
                header('location: ' . base_url . '/tentangKami');
                exit;
            }
        } else {
            if ($this->model('TentangKamiModel')->updateDataTentangKami($_POST) > 0) {
                Flasher::setMessage('Berhasil', 'diupdate', 'success');
                header('location: ' . base_url . '/tentangKami');
                exit;
            } else {
                Flasher::setMessage('Gagal', 'diupdate', 'danger');
                header('location: ' . base_url . '/tentangKami');
                exit;
            }
        }
    }
    
    
}

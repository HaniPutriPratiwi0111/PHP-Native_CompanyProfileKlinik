<?php

class TentangKamiModel
{
    private $table = 'tentang_kami';  
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }
    
    public function getAllTentangKami()
    {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function getSingleTentangKami()
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' LIMIT 1');
        return $this->db->single();
    }

    public function createDefaultTentangKami()
    {
        $query = "INSERT INTO tentang_kami (deskripsi_singkat, deskripsi_lengkap, thumbnail, nama_direktur, title_direktur, desk_direktur) VALUES (:deskripsi_singkat, :deskripsi_lengkap, :thumbnail, :nama_direktur, :title_direktur, :desk_direktur)";
        $this->db->query($query);
        $this->db->bind('deskripsi_singkat', 'Klinik Prima Jaya merupakan pilihan utama masyarakat dalam layanan kesehatan berkualitas. Dengan mengutamakan kenyamanan dan pelayanan yang ramah, kami berkomitmen memberikan perawatan yang efisien dan profesional. Dilengkapi dengan teknologi modern dan lingkungan yang mendukung proses penyembuhan, kami memastikan setiap pasien mendapatkan pengalaman medis terbaik.'); // Data default
        $this->db->bind('deskripsi_lengkap', ''); 
        $this->db->bind('thumbnail', ''); 
        $this->db->bind('nama_direktur', 'dr. Goodman P. Sinurat'); 
        $this->db->bind('title_direktur', 'Lulusan IT Medika Indonesia'); 
        $this->db->bind('desk_direktur', '  "Sebagai direktur Klinik Prima Jaya, saya berkomitmen untuk memastikan setiap pasien mendapatkan perawatan yang terbaik dengan sentuhan profesionalisme dan empati. Kami ada di sini untuk mendukung kesehatan Anda dan keluarga."'); // Thumbnail kosong
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function updateDataTentangKami($data)
    {
        if (!empty($_FILES['thumbnail']['name'])) {
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $file_name = $_FILES['thumbnail']['name'];
            $file_tmp = $_FILES['thumbnail']['tmp_name'];
            $file_size = $_FILES['thumbnail']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
            if (!in_array($file_ext, $allowed_extensions) || $file_size > 2 * 1024 * 1024) {
                Flasher::setMessage('Gagal', 'Gagal memvalidasi file.', 'danger');
                header('location: ' . base_url . '/tentangKami');
                exit;
            }
    
            $upload_dir = 'uploads/tentangkami/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $file_path = $upload_dir . uniqid() . '.' . $file_ext;
            if (!move_uploaded_file($file_tmp, $file_path)) {
                Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
                header('location: ' . base_url . '/tentangKami');
                exit;
            }
        } else {
            $file_path = $data['current_thumbnail'];
        }
    
        $query = "UPDATE tentang_kami SET deskripsi_singkat=:deskripsi_singkat, deskripsi_lengkap=:deskripsi_lengkap, thumbnail=:thumbnail, nama_direktur=:nama_direktur, title_direktur=:title_direktur, desk_direktur=:desk_direktur WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('deskripsi_singkat', $data['deskripsi_singkat']);
        $this->db->bind('deskripsi_lengkap', $data['deskripsi_lengkap']);
        $this->db->bind('thumbnail', $file_path); 
        $this->db->bind('nama_direktur', $data['nama_direktur']);
        $this->db->bind('title_direktur', $data['title_direktur']);
        $this->db->bind('desk_direktur', $data['desk_direktur']);
    
        $this->db->execute();
    
        return $this->db->rowCount();
    }
    
}

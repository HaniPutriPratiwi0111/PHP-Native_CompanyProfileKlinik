<?php

class EdukasiModel
{
    private $table = 'edukasi';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllEdukasi()
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY tanggal_publish DESC');
        return $this->db->resultSet();
    }

    public function getEdukasiById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahEdukasi($data)
    {
        // Validasi ekstensi file
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $file_name = $_FILES['thumbnail']['name'];
        $file_tmp = $_FILES['thumbnail']['tmp_name'];
        $file_size = $_FILES['thumbnail']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
            header('location: ' . base_url . '/edukasi/tambah');
            exit;
        }

        // Cek apakah ukuran file melebihi 2MB
        if ($file_size > 2 * 1024 * 1024) { // 2MB
            Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
            header('location: ' . base_url . '/edukasi/tambah');
            exit;
        }

        // lokasi folder upload
        $upload_dir = 'uploads/edukasi/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_path = $upload_dir . uniqid() . '.' . $file_ext;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $query = "INSERT INTO edukasi (title, deskripsi_singkat, deskripsi_lengkap, thumbnail, tanggal_publish) 
                      VALUES(:title, :deskripsi_singkat, :deskripsi_lengkap, :thumbnail, :tanggal_publish)";
            $this->db->query($query);
            $this->db->bind('title', $data['title']);
            $this->db->bind('deskripsi_singkat', $data['deskripsi_singkat']);
            $this->db->bind('deskripsi_lengkap', $data['deskripsi_lengkap']);
            $this->db->bind('thumbnail', $file_path);
            $this->db->bind('tanggal_publish', $data['tanggal_publish']);
            $this->db->execute();

            return $this->db->rowCount();
        } else {
            Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
            header('location: ' . base_url . '/edukasi/tambah');
            exit;
        }
    }

    public function updateDataEdukasi($data)
    {
        // Validasi ekstensi file jika ada file gambar baru
        if (!empty($_FILES['thumbnail']['name'])) {
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $file_name = $_FILES['thumbnail']['name'];
            $file_tmp = $_FILES['thumbnail']['tmp_name'];
            $file_size = $_FILES['thumbnail']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($file_ext, $allowed_extensions)) {
                Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
                header('location: ' . base_url . '/edukasi/edit/' . $data['id']);
                exit;
            }

            // Cek apakah ukuran file melebihi 2MB
            if ($file_size > 2 * 1024 * 1024) { // 2MB
                Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
                header('location: ' . base_url . '/edukasi/edit/' . $data['id']);
                exit;
            }

            //lokasi folder upload
            $upload_dir = 'uploads/edukasi/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_path = $upload_dir . uniqid() . '.' . $file_ext;

            if (!move_uploaded_file($file_tmp, $file_path)) {
                Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
                header('location: ' . base_url . '/edukasi/edit/' . $data['id']);
                exit;
            }
        } else {
            // Kalau tidak ada file baru, gunakan thumbnail yang lama
            $file_path = $data['current_thumbnail'];
        }

        $query = "UPDATE edukasi SET title=:title, deskripsi_singkat=:deskripsi_singkat, deskripsi_lengkap=:deskripsi_lengkap, 
                  thumbnail=:thumbnail, tanggal_publish=:tanggal_publish WHERE id=:id";

        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('deskripsi_singkat', $data['deskripsi_singkat']);
        $this->db->bind('deskripsi_lengkap', $data['deskripsi_lengkap']);
        $this->db->bind('thumbnail', $file_path);
        $this->db->bind('tanggal_publish', $data['tanggal_publish']);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function deleteEdukasi($id)
    {
        // Ambil data edukasi berdasarkan ID untuk mdapat thumbnail yang terkait
        $edukasi = $this->getEdukasiById($id);

        // Cek apakah thumbnail ada dan file dapat dihapus
        if ($edukasi && file_exists($edukasi['thumbnail'])) {
            unlink($edukasi['thumbnail']);
        }

        $query = "DELETE FROM edukasi WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function cariEdukasi($key)
    {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE title LIKE :key OR title LIKE :key");
        $this->db->bind('key', '%' . $key . '%');
        return $this->db->resultSet();
    }
}
?>

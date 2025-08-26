<?php

class TimMedisModel
{
    private $table = 'tim_medis';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllTimMedis()
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY FIELD(ahli_bidang, "Dokter Umum", "Bidan", "Perawat") ASC');
        return $this->db->resultSet();
    }

    public function getTimMedisById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahTimMedis($data)
    {
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $file_name = $_FILES['thumbnail']['name'];
        $file_tmp = $_FILES['thumbnail']['tmp_name'];
        $file_size = $_FILES['thumbnail']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
            header('location: ' . base_url . '/timMedis/tambah');
            exit;
        }

        if ($file_size > 2 * 1024 * 1024) { // 2MB
            Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
            header('location: ' . base_url . '/timMedis/tambah');
            exit;
        }

        $upload_dir = 'uploads/tim-medis/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_path = $upload_dir . uniqid() . '.' . $file_ext;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $query = "INSERT INTO tim_medis (nama, lulusan, ahli_bidang, tahun_pengalaman, thumbnail) 
                      VALUES(:nama, :lulusan, :ahli_bidang, :tahun_pengalaman, :thumbnail)";
            $this->db->query($query);
            $this->db->bind('nama', $data['nama']);
            $this->db->bind('lulusan', $data['lulusan']);
            $this->db->bind('ahli_bidang', $data['ahli_bidang']);
            $this->db->bind('tahun_pengalaman', $data['tahun_pengalaman']);
            $this->db->bind('thumbnail', $file_path);
            $this->db->execute();

            return $this->db->rowCount();
        } else {
            Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
            header('location: ' . base_url . '/timMedis/tambah');
            exit;
        }
    }

    public function updateDataTimMedis($data)
    {
        if (!empty($_FILES['thumbnail']['name'])) {
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $file_name = $_FILES['thumbnail']['name'];
            $file_tmp = $_FILES['thumbnail']['tmp_name'];
            $file_size = $_FILES['thumbnail']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($file_ext, $allowed_extensions)) {
                Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
                header('location: ' . base_url . '/timMedis/edit/' . $data['id']);
                exit;
            }

            if ($file_size > 2 * 1024 * 1024) { // 2MB
                Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
                header('location: ' . base_url . '/timMedis/edit/' . $data['id']);
                exit;
            }

            $upload_dir = 'uploads/tim-medis/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_path = $upload_dir . uniqid() . '.' . $file_ext;

            if (!move_uploaded_file($file_tmp, $file_path)) {
                Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
                header('location: ' . base_url . '/timMedis/edit/' . $data['id']);
                exit;
            }
        } else {
            $file_path = $data['current_thumbnail'];
        }

        $query = "UPDATE tim_medis SET nama=:nama, lulusan=:lulusan, ahli_bidang=:ahli_bidang, 
                  tahun_pengalaman=:tahun_pengalaman, thumbnail=:thumbnail WHERE id=:id";

        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('lulusan', $data['lulusan']);
        $this->db->bind('ahli_bidang', $data['ahli_bidang']);
        $this->db->bind('tahun_pengalaman', $data['tahun_pengalaman']);
        $this->db->bind('thumbnail', $file_path);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function deleteTimMedis($id)
    {
        $tim_medis = $this->getTimMedisById($id);

        if ($tim_medis && file_exists($tim_medis['thumbnail'])) {
            unlink($tim_medis['thumbnail']);
        }

        $query = "DELETE FROM tim_medis WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function cariTimMedis($key)
    {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE nama LIKE :key OR ahli_bidang LIKE :key");
        $this->db->bind('key', "%$key%");
        return $this->db->resultSet();
    }
}

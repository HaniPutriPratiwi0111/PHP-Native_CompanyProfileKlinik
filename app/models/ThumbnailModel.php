<?php

class ThumbnailModel
{
    private $table = 'thumbnail';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Get all tim medis
    public function getAllThumbnail()
    {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function getThumbnailById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahThumbnail($data)
    {
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $file_name = $_FILES['gambar']['name'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_size = $_FILES['gambar']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
            header('location: ' . base_url . '/thumbnail/tambah');
            exit;
        }

        if ($file_size > 2 * 1024 * 1024) { // 2MB
            Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
            header('location: ' . base_url . '/thumbnail/tambah');
            exit;
        }

        $upload_dir = 'uploads/thumbnail/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_path = $upload_dir . uniqid() . '.' . $file_ext;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $query = "INSERT INTO thumbnail (gambar) 
                      VALUES(:gambar)";
            $this->db->query($query);
            $this->db->bind('gambar', $file_path);
            $this->db->execute();

            return $this->db->rowCount();
        } else {
            Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
            header('location: ' . base_url . '/thumbnail/tambah');
            exit;
        }
    }

    public function updateDataThumbnail($data)
    {
        if (!empty($_FILES['gambar']['name'])) {
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $file_name = $_FILES['gambar']['name'];
            $file_tmp = $_FILES['gambar']['tmp_name'];
            $file_size = $_FILES['gambar']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($file_ext, $allowed_extensions)) {
                Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
                header('location: ' . base_url . '/thumbnail/edit/' . $data['id']);
                exit;
            }

            if ($file_size > 2 * 1024 * 1024) { // 2MB
                Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
                header('location: ' . base_url . '/thumbnail/edit/' . $data['id']);
                exit;
            }

            $upload_dir = 'uploads/thumbnail/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_path = $upload_dir . uniqid() . '.' . $file_ext;

            if (!move_uploaded_file($file_tmp, $file_path)) {
                Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
                header('location: ' . base_url . '/thumbnail/edit/' . $data['id']);
                exit;
            }
        } else {
            $file_path = $data['current_gambar'];
        }

        $query = "UPDATE thumbnail SET 
                  gambar=:gambar WHERE id=:id";

        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('gambar', $file_path);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function deleteThumbnail($id)
    {
        $thumbnail = $this->getThumbnailById($id);

        if ($thumbnail && file_exists($thumbnail['gambar'])) {
            unlink($thumbnail['gambar']);
        }

        $query = "DELETE FROM thumbnail WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

}

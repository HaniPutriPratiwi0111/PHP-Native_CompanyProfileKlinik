<?php
class FasilitasLayananModel
{
    private $table = 'fasilitas_layanan';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllFasilitasLayanan()
    {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function getFasilitasLayananById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahFasilitasLayanan($data)
    {
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $file_name = $_FILES['thumbnail']['name'];
        $file_tmp = $_FILES['thumbnail']['tmp_name'];
        $file_size = $_FILES['thumbnail']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
        if (!in_array($file_ext, $allowed_extensions)) {
            Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
            header('location: ' . base_url . '/fasilitasLayanan/tambah');
            exit;
        }
    
        if ($file_size > 2 * 1024 * 1024) {  // 2MB
            Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
            header('location: ' . base_url . '/fasilitasLayanan/tambah');
            exit;
        }
    
        $upload_dir = 'uploads/fasilitas/';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
    
        $file_path = $upload_dir . uniqid() . '.' . $file_ext;
    
        if (move_uploaded_file($file_tmp, $file_path)) {
            $query = "INSERT INTO fasilitas_layanan (nama, deskripsi, thumbnail) VALUES(:nama, :deskripsi, :thumbnail)";
            $this->db->query($query);
            $this->db->bind('nama', $data['nama']);
            $this->db->bind('deskripsi', $data['deskripsi']);
            $this->db->bind('thumbnail', $file_path);
            $this->db->execute();
    
            return $this->db->rowCount();
        } else {
            Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
            header('location: ' . base_url . '/fasilitasLayanan/tambah');
            exit;
        }
    }
    
    public function updateFasilitasLayanan($data)
    {
        if (!empty($_FILES['thumbnail']['name'])) {
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $file_name = $_FILES['thumbnail']['name'];
            $file_tmp = $_FILES['thumbnail']['tmp_name'];
            $file_size = $_FILES['thumbnail']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
            if (!in_array($file_ext, $allowed_extensions)) {
                Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
                header('location: ' . base_url . '/fasilitasLayanan/edit/' . $data['id']);
                exit;
            }
        
            if ($file_size > 2 * 1024 * 1024) {  // 2MB
                Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
                header('location: ' . base_url . '/fasilitasLayanan/edit/' . $data['id']);
                exit;
            }
        
            $upload_dir = 'uploads/fasilitas/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
        
            $file_path = $upload_dir . uniqid() . '.' . $file_ext;
        
            if (!move_uploaded_file($file_tmp, $file_path)) {
                Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
                header('location: ' . base_url . '/fasilitasLayanan/edit/' . $data['id']);
                exit;
            }
        } else {
            $file_path = $data['current_thumbnail'];
        }
    
        $query = "UPDATE fasilitas_layanan SET nama=:nama, deskripsi=:deskripsi, thumbnail=:thumbnail WHERE id=:id";
        
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('deskripsi', $data['deskripsi']);
        $this->db->bind('thumbnail', $file_path);
        
        $this->db->execute();
        
        return $this->db->rowCount();
    }
    
    public function deleteFasilitasLayanan($id)
    {
        $fasilitas = $this->getFasilitasLayananById($id);
        
        if ($fasilitas && file_exists($fasilitas->thumbnail)) {
            unlink($fasilitas->thumbnail);  
        }

        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);

        $this->db->execute();

        return $this->db->rowCount();
    }
    
    public function cariFasilitasLayanan()
    {
        $key = $_POST['key'];
        $this->db->query("SELECT * FROM " . $this->table . " WHERE nama LIKE :key");
        $this->db->bind('key', "%$key%");
        return $this->db->resultSet();
    }
}
?>

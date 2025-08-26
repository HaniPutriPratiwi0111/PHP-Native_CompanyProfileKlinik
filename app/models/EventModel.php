<?php

class EventModel
{
    private $table = 'event';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // nambah status otomatis
    private function updateEventStatus($id)
    {
        $event = $this->getEventById($id);
        
        // Dapatkan tanggal mulai dan selesai
        $tanggal_mulai = strtotime($event['tanggal_mulai']);
        $tanggal_selesai = strtotime($event['tanggal_selesai']);
        $tanggal_sekarang = strtotime(date('Y-m-d')); // Tanggal hari ini

        // Tentukan status berdasarkan tanggal
        if ($tanggal_sekarang < $tanggal_mulai) {
            $status = 'Belum Dimulai'; // Acara belum dimulai
        } elseif ($tanggal_sekarang > $tanggal_selesai) {
            $status = 'Selesai'; // Acara sudah selesai
        } else {
            $status = 'Berlangsung'; // Acara sedang berlangsung
        }

        $this->db->query("UPDATE event SET status = :status WHERE id = :id");
        $this->db->bind('status', $status);
        $this->db->bind('id', $id);
        $this->db->execute();
    }

    public function getAllEvent()
{
    // Mendapatkan tanggal saat ini
    $current_date = date('Y-m-d');

    // Query untuk mendapatkan data event
    $query = 'SELECT *, 
              CASE 
                  WHEN tanggal_mulai > "' . $current_date . '" THEN "Belum Dimulai" 
                  WHEN tanggal_selesai < "' . $current_date . '" THEN "Selesai" 
                  ELSE "Berlangsung" 
              END AS status 
              FROM ' . $this->table . ' 
              ORDER BY FIELD(status, "Berlangsung", "Belum Dimulai", "Selesai")';

    $this->db->query($query);
    return $this->db->resultSet();
}
    public function getEventById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahEvent($data)
    {
        // Validasi ekstensi file
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $file_name = $_FILES['thumbnail']['name'];
        $file_tmp = $_FILES['thumbnail']['tmp_name'];
        $file_size = $_FILES['thumbnail']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
            header('location: ' . base_url . '/event/tambah');
            exit;
        }

        if ($file_size > 2 * 1024 * 1024) {  // 2MB
            Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
            header('location: ' . base_url . '/event/tambah');
            exit;
        }

        $upload_dir = 'uploads/event/';
        
        // Buat folder jika belum ada
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_path = $upload_dir . uniqid() . '.' . $file_ext;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $query = "INSERT INTO event (title, tanggal_mulai, tanggal_selesai, tempat, waktu, status, thumbnail) VALUES(:title, :tanggal_mulai, :tanggal_selesai, :tempat, :waktu, :status, :thumbnail)";
            $this->db->query($query);
            $this->db->bind('title', $data['title']);
            $this->db->bind('tanggal_mulai', $data['tanggal_mulai']);
            $this->db->bind('tanggal_selesai', $data['tanggal_selesai']);
            $this->db->bind('tempat', $data['tempat']);
            $this->db->bind('waktu', $data['waktu']);
            $this->db->bind('status', $data['status']); 
            $this->db->bind('thumbnail', $file_path);
            $this->db->execute();

            $id = $this->db->lastInsertId();

            $this->updateEventStatus($id);

            return $this->db->rowCount();
        } else {
            Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
            header('location: ' . base_url . '/event/tambah');
            exit;
        }
    }

    public function updateDataEvent($data)
    {
        if (!empty($_FILES['thumbnail']['name'])) {
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $file_name = $_FILES['thumbnail']['name'];
            $file_tmp = $_FILES['thumbnail']['tmp_name'];
            $file_size = $_FILES['thumbnail']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
            if (!in_array($file_ext, $allowed_extensions)) {
                Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
                header('location: ' . base_url . '/event/edit/' . $data['id']);
                exit;
            }
        
            if ($file_size > 2 * 1024 * 1024) {  // 2MB
                Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
                header('location: ' . base_url . '/event/edit/' . $data['id']);
                exit;
            }
        
            $upload_dir = 'uploads/event/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
        
            $file_path = $upload_dir . uniqid() . '.' . $file_ext;
        
            if (!move_uploaded_file($file_tmp, $file_path)) {
                Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
                header('location: ' . base_url . '/event/edit/' . $data['id']);
                exit;
            }
        } else {
            $file_path = $data['current_thumbnail'];
        }

        $query = "UPDATE event SET title=:title, tanggal_mulai=:tanggal_mulai, tanggal_selesai=:tanggal_selesai, tempat=:tempat, waktu=:waktu, status=:status, thumbnail=:thumbnail WHERE id=:id";
        
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('tanggal_mulai', $data['tanggal_mulai']);
        $this->db->bind('tanggal_selesai', $data['tanggal_selesai']);
        $this->db->bind('tempat', $data['tempat']);
        $this->db->bind('waktu', $data['waktu']);
        $this->db->bind('status', $data['status']);
        $this->db->bind('thumbnail', $file_path);
        
        $this->db->execute();
        
        $this->updateEventStatus($data['id']);
        
        return $this->db->rowCount();
    }

    public function deleteEvent($id)
    {
        $event = $this->getEventById($id);
        
        if ($event && file_exists($event['thumbnail'])) {
            unlink($event['thumbnail']);
        }
        
        $query = "DELETE FROM event WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        
        $this->db->execute();
        
        return $this->db->rowCount();
    }

    public function cariEvent($key)
    {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE title LIKE :key");
        $this->db->bind('key', "%$key%");
        return $this->db->resultSet();
    }
}

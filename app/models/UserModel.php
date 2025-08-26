<?php
class UserModel
{
    private $table = 'user';
    private $db;
    public function __construct()
    {
        $this->db = new Database;
    }
    public function getAllUser()
    {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }
    public function getUserById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }
    public function tambahUser($data)
    {
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $file_name = $_FILES['foto']['name'];
        $file_tmp = $_FILES['foto']['tmp_name'];
        $file_size = $_FILES['foto']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            Flasher::setMessage('Gagal', 'Format file harus jpg, jpeg, atau png.', 'danger');
            header('location: ' . base_url . '/user/tambah');
            exit;
        }

        if ($file_size > 2 * 1024 * 1024) { // 2MB
            Flasher::setMessage('Gagal', 'Ukuran file maksimal 2MB.', 'danger');
            header('location: ' . base_url . '/user/tambah');
            exit;
        }

        $upload_dir = 'uploads/profiles/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_path = $upload_dir . uniqid() . '.' . $file_ext;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $query = "INSERT INTO user (nama, username, password, role, foto) 
              VALUES(:nama, :username, :password, :role, :foto)";
        $this->db->query($query);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('username', $data['username']);
        $this->db->bind('password', md5($data['password']));
        $this->db->bind('role', $data['role']); // Menambahkan role pada query
        $this->db->bind('foto', $file_path);
        $this->db->execute();
        return $this->db->rowCount();
        } else {
            Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
            header('location: ' . base_url . '/user/tambah');
            exit;
        }
    }

    public function cekUsername()
    {
        $username = $_POST['username'];
        $this->db->query("SELECT * FROM user WHERE username = :username");
        $this->db->bind('username', $username);
        return $this->db->single();
    }
    
    public function updateDataUser($data)
{
    if (!isset($data['id']) || empty($data['id'])) {
        Flasher::setMessage('Gagal', 'ID tidak valid.', 'danger');
        header('location: ' . base_url . '/user');
        exit;
    }

    // Proses upload foto
    if (!empty($_FILES['foto']['name'])) {
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $file_name = $_FILES['foto']['name'];
        $file_tmp = $_FILES['foto']['tmp_name'];
        $file_size = $_FILES['foto']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions) || $file_size > 2 * 1024 * 1024) {
            Flasher::setMessage('Gagal', 'Format atau ukuran file tidak sesuai.', 'danger');
            header('location: ' . base_url . '/user/edit/' . $_SESSION['id']);
            exit;
        }

        $upload_dir = 'uploads/profiles/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_path = $upload_dir . uniqid() . '.' . $file_ext;

        if (!move_uploaded_file($file_tmp, $file_path)) {
            Flasher::setMessage('Gagal', 'Gagal mengupload file.', 'danger');
            header('location: ' . base_url . '/user/edit/' . $_SESSION['id']);
            exit;
        }

        // **Perbarui foto di session**
        $_SESSION['foto'] = $file_path;
    } else {
        $file_path = $data['current_foto'];
    }

    // Query update dengan atau tanpa password
    $query = empty($data['password']) ?
        "UPDATE user SET nama=:nama, username=:username, role=:role, foto=:foto WHERE id=:id" :
        "UPDATE user SET nama=:nama, username=:username, password=:password, role=:role, foto=:foto WHERE id=:id";

    $this->db->query($query);
    $this->db->bind('id', $data['id']);
    $this->db->bind('nama', $data['nama']);
    $this->db->bind('username', $data['username']);
    $this->db->bind('role', $data['role']);
    $this->db->bind('foto', $file_path);

    if (!empty($data['password'])) {
        $this->db->bind('password', md5($data['password']));
    }

    $this->db->execute();
    return $this->db->rowCount();
}

    public function deleteUser($id)
    {
        $user = $this->getUserById($id);

        if ($user && file_exists($user['foto'])) {
            unlink($user['foto']);
        }

        $query = "DELETE FROM user WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function cariUser()
    {
        $key = $_POST['key'];
        $this->db->query("SELECT * FROM " . $this->table . " WHERE nama LIKE :key");
        $this->db->bind('key', "%$key%");
        return $this->db->resultSet();
    }
}


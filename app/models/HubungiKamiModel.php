<?php
class HubungiKamiModel
{
    private $table = 'hubungi_kami';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllHubungiKami()
    {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function getSingleHubungiKami()
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' LIMIT 1');
        return $this->db->single();
    }

    public function createDefaultHubungiKami()
    {
        $query = "INSERT INTO hubungi_kami (nomor_kontak, link_wa, email, alamat, facebook, instagram) VALUES (:nomor_kontak, :link_wa, :email, :alamat, , :facebook, :instagram)";
        $this->db->query($query);
        $this->db->bind('nomor_kontak', ''); // Data default
        $this->db->bind('link_wa', ''); 
        $this->db->bind('email', ''); 
        $this->db->bind('alamat', '');
        $this->db->bind('facebook', ''); 
        $this->db->bind('instagram', '');  
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function updateDataHubungiKami($data)
    {
        $query = "UPDATE hubungi_kami SET nomor_kontak = :nomor_kontak, link_wa = :link_wa, email = :email, alamat = :alamat, facebook = :facebook, instagram = :instagram WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('nomor_kontak', $data['nomor_kontak']);
        $this->db->bind('link_wa', $data['link_wa']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('alamat', $data['alamat']);
        $this->db->bind('facebook', $data['facebook']);
        $this->db->bind('instagram', $data['instagram']);
    
        $this->db->execute();

        return $this->db->rowCount();
    }
}
?>

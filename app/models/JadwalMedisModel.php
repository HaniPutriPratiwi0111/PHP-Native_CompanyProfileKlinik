<?php

class JadwalMedisModel
{
    private $table = 'jadwal_medis';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllJadwalMedis()
    {
        $this->db->query('SELECT jadwal_medis.*, tim_medis.nama 
                          FROM ' . $this->table . ' 
                          JOIN tim_medis 
                          ON jadwal_medis.id_tim_medis = tim_medis.id');
        return $this->db->resultSet();
    }

    public function getJadwalById($id)
    {
        $this->db->query('SELECT jadwal_medis.*, tim_medis.nama 
                          FROM jadwal_medis 
                          JOIN tim_medis 
                          ON jadwal_medis.id_tim_medis = tim_medis.id
                          WHERE tim_medis.id = :id');
        $this->db->bind('id', $id);
        return $this->db->single(); // Mengambil satu data sesuai ID
    }

    
    public function getJadwalMedisById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahJadwal($data)
    {
        $query = "INSERT INTO jadwal_medis (id_tim_medis, senin, selasa, rabu, kamis, jumat, sabtu, minggu) 
                      VALUES(:id_tim_medis, :senin, :selasa, :rabu, :kamis, :jumat, :sabtu, :minggu)";
        $this->db->query($query);
        $this->db->bind('id_tim_medis', $data['id_tim_medis']);
        $this->db->bind('senin', $data['senin']);
        $this->db->bind('selasa', $data['selasa']);
        $this->db->bind('rabu', $data['rabu']);
        $this->db->bind('kamis', $data['kamis']);
        $this->db->bind('jumat', $data['jumat']);
        $this->db->bind('sabtu', $data['sabtu']);
        $this->db->bind('minggu', $data['minggu']);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function updateJadwal($data)
    {
        $query = "UPDATE jadwal_medis SET id_tim_medis=:id_tim_medis, senin=:senin, selasa=:selasa, rabu=:rabu, kamis=:kamis, jumat=:jumat, sabtu=:sabtu, minggu=:minggu WHERE id=:id";

        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('id_tim_medis', $data['id_tim_medis']);
        $this->db->bind('senin', $data['senin']);
        $this->db->bind('selasa', $data['selasa']);
        $this->db->bind('rabu', $data['rabu']);
        $this->db->bind('kamis', $data['kamis']);
        $this->db->bind('jumat', $data['jumat']);
        $this->db->bind('sabtu', $data['sabtu']);
        $this->db->bind('minggu', $data['minggu']);
        $this->db->execute();

        return $this->db->rowCount();
}

    public function deleteJadwal($id)
    {
        $this->db->query("DELETE FROM $this->table WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function cariJadwalMedis($key)
    {
        $this->db->query("SELECT jadwal_medis.*, tim_medis.nama 
                        FROM jadwal_medis 
                        JOIN tim_medis 
                        ON jadwal_medis.id_tim_medis = tim_medis.id
                        WHERE tim_medis.nama LIKE :key");
        $this->db->bind('key', "%$key%");
        return $this->db->resultSet();
    }
}

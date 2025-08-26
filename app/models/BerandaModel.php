<?php

class BerandaModel
{
    private $table = 'beranda';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getSingleBeranda()
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' LIMIT 1');
        return $this->db->single();
    }
    
    public function getAllBeranda()
    {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function countData()
    {
        $this->db->query("SELECT COUNT(*) AS total FROM " . $this->table);
        return $this->db->single()['total'];
    }

    public function insertDataBeranda($data)
    {
        $query = "INSERT INTO beranda (title, subtitle) 
                  VALUES (:title, :subtitle)";
        $this->db->query($query);
        $this->db->bind('title', $data['title']);
        $this->db->bind('subtitle', $data['subtitle']);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function UpdateDataBeranda($data)
    {
        $query = "UPDATE beranda SET title=:title, subtitle=:subtitle WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('subtitle', $data['subtitle']);
        $this->db->execute();

        return $this->db->rowCount();
    }
}

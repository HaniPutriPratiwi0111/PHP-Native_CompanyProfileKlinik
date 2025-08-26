<?php

class VisitorModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Fungsi mencatat pengunjung dengan IP Address
    public function recordVisitor()
    {
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $this->db->query("INSERT INTO visitors (ip_address) VALUES (:ip_address)");
        $this->db->bind(':ip_address', $ip_address);
        $this->db->execute();
    }

    // Mengambil total pengunjung
    public function getTotalVisitors()
    {
        $this->db->query("SELECT COUNT(*) AS total FROM visitors");
        return $this->db->single()['total'];
    }
}
